<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AvailabilityBlock;
use App\Models\AvailabilityRule;
use Carbon\Carbon;

class AvailabilityService
{
    /**
     * @return array<int, array{0: Carbon, 1: Carbon}>
     */
    public function getDailyWindows(Carbon $date): array
    {
        $weekday = (int) $date->dayOfWeek;

        $rules = AvailabilityRule::query()
            ->where('weekday', $weekday)
            ->orderBy('start_time')
            ->get();

        if ($rules->isEmpty()) {
            if (! AvailabilityRule::query()->exists()) {
                $defaultStart = config('booking.day_start');
                $defaultEnd = config('booking.day_end');

                return [[
                    Carbon::createFromFormat('Y-m-d H:i', $date->toDateString().' '.$defaultStart, config('app.timezone')),
                    Carbon::createFromFormat('Y-m-d H:i', $date->toDateString().' '.$defaultEnd, config('app.timezone')),
                ]];
            }

            return [];
        }

        return $rules->map(function (AvailabilityRule $rule) use ($date) {
            $start = $this->normalizeTime($rule->start_time);
            $end = $this->normalizeTime($rule->end_time);

            return [
                Carbon::createFromFormat('Y-m-d H:i', $date->toDateString().' '.$start, config('app.timezone')),
                Carbon::createFromFormat('Y-m-d H:i', $date->toDateString().' '.$end, config('app.timezone')),
            ];
        })->filter(function (array $range) {
            return $range[1]->gt($range[0]);
        })->values()->all();
    }

    /**
     * @return array<int, array{0: Carbon, 1: Carbon}>
     */
    public function getDailyBlocks(Carbon $date): array
    {
        return AvailabilityBlock::query()
            ->whereDate('date', $date->toDateString())
            ->orderBy('start_time')
            ->get()
            ->map(function (AvailabilityBlock $block) use ($date) {
                $start = $this->normalizeTime($block->start_time);
                $end = $this->normalizeTime($block->end_time);

                return [
                    Carbon::createFromFormat('Y-m-d H:i', $date->toDateString().' '.$start, config('app.timezone')),
                    Carbon::createFromFormat('Y-m-d H:i', $date->toDateString().' '.$end, config('app.timezone')),
                ];
            })->filter(function (array $range) {
                return $range[1]->gt($range[0]);
            })->values()->all();
    }

    public function isSlotAvailable(Carbon $startsAt, Carbon $endsAt, ?int $ignoreAppointmentId = null): bool
    {
        $date = $startsAt->copy()->startOfDay();
        $windows = $this->getDailyWindows($date);

        if (empty($windows)) {
            return false;
        }

        $insideWindow = false;
        foreach ($windows as [$windowStart, $windowEnd]) {
            if ($startsAt->gte($windowStart) && $endsAt->lte($windowEnd)) {
                $insideWindow = true;
                break;
            }
        }

        if (! $insideWindow) {
            return false;
        }

        $blocks = $this->getDailyBlocks($date);
        if ($this->overlapsAny($startsAt, $endsAt, $blocks)) {
            return false;
        }

        $overlap = Appointment::query()
            ->where('status', 'scheduled')
            ->whereDate('starts_at', $date->toDateString())
            ->when($ignoreAppointmentId, function ($query, $ignoreAppointmentId) {
                $query->where('id', '!=', $ignoreAppointmentId);
            })
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();

        return ! $overlap;
    }

    /**
     * @return array<int, string>
     */
    public function buildAvailableTimes(Carbon $date, int $slotMinutes): array
    {
        $windows = $this->getDailyWindows($date);
        if (empty($windows)) {
            return [];
        }

        $blocks = $this->getDailyBlocks($date);

        $appointments = Appointment::query()
            ->where('status', 'scheduled')
            ->whereDate('starts_at', $date->toDateString())
            ->get(['starts_at', 'ends_at']);

        $appointmentRanges = $appointments->map(function (Appointment $appointment) {
            return [$appointment->starts_at->copy(), $appointment->ends_at->copy()];
        })->all();

        $times = [];

        foreach ($windows as [$windowStart, $windowEnd]) {
            $cursor = $windowStart->copy();

            while ($cursor->lt($windowEnd)) {
                $slotEnd = $cursor->copy()->addMinutes($slotMinutes);
                if ($slotEnd->gt($windowEnd)) {
                    break;
                }

                if ($cursor->isPast()) {
                    $cursor->addMinutes($slotMinutes);
                    continue;
                }

                if (! $this->overlapsAny($cursor, $slotEnd, $blocks)
                    && ! $this->overlapsAny($cursor, $slotEnd, $appointmentRanges)) {
                    $times[] = $cursor->format('H:i');
                }

                $cursor->addMinutes($slotMinutes);
            }
        }

        return $times;
    }

    /**
     * @param  array<int, array{0: Carbon, 1: Carbon}>  $ranges
     */
    private function overlapsAny(Carbon $startsAt, Carbon $endsAt, array $ranges): bool
    {
        foreach ($ranges as [$rangeStart, $rangeEnd]) {
            if ($startsAt->lt($rangeEnd) && $endsAt->gt($rangeStart)) {
                return true;
            }
        }

        return false;
    }

    private function normalizeTime(string $time): string
    {
        return strlen($time) > 5 ? substr($time, 0, 5) : $time;
    }
}

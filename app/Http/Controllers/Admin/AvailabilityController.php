<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityBlock;
use App\Models\AvailabilityRule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AvailabilityController extends Controller
{
    public function index()
    {
        $rules = AvailabilityRule::query()
            ->orderBy('weekday')
            ->orderBy('start_time')
            ->get()
            ->groupBy('weekday')
            ->map(fn ($group) => $group->first());

        $blocks = AvailabilityBlock::query()
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $weekdays = [
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miercoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sabado',
            0 => 'Domingo',
        ];

        return view('admin.availability.index', [
            'weekdays' => $weekdays,
            'rulesByDay' => $rules,
            'blocks' => $blocks,
            'defaultStart' => config('booking.day_start'),
            'defaultEnd' => config('booking.day_end'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'availability' => ['required', 'array'],
            'availability.*.enabled' => ['nullable', 'boolean'],
            'availability.*.start' => ['nullable', 'date_format:H:i'],
            'availability.*.end' => ['nullable', 'date_format:H:i'],
        ]);

        $availability = $data['availability'];

        $enabledCount = collect($availability)
            ->filter(fn ($values) => ! empty($values['enabled']))
            ->count();

        if ($enabledCount === 0) {
            throw ValidationException::withMessages([
                'availability' => 'Selecciona al menos un dia disponible.',
            ]);
        }

        foreach ($availability as $weekday => $values) {
            $enabled = ! empty($values['enabled']);

            if (! $enabled) {
                continue;
            }

            $start = $values['start'] ?? config('booking.day_start');
            $end = $values['end'] ?? config('booking.day_end');

            if (! $this->isValidTimeRange($start, $end)) {
                throw ValidationException::withMessages([
                    "availability.$weekday.start" => 'El horario debe tener una hora de inicio menor que la de fin.',
                ]);
            }
        }

        AvailabilityRule::query()->delete();

        foreach ($availability as $weekday => $values) {
            if (empty($values['enabled'])) {
                continue;
            }

            $start = $values['start'] ?? config('booking.day_start');
            $end = $values['end'] ?? config('booking.day_end');

            AvailabilityRule::create([
                'weekday' => (int) $weekday,
                'start_time' => $start,
                'end_time' => $end,
            ]);
        }

        return back()->with('status', 'Horario actualizado correctamente.');
    }

    public function storeBlock(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'note' => ['nullable', 'string', 'max:120'],
        ]);

        if (! $this->isValidTimeRange($data['start_time'], $data['end_time'])) {
            throw ValidationException::withMessages([
                'start_time' => 'El horario debe tener una hora de inicio menor que la de fin.',
            ]);
        }

        AvailabilityBlock::create([
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'note' => $data['note'] ?? null,
        ]);

        return back()->with('status', 'Bloqueo agregado correctamente.');
    }

    public function destroyBlock(AvailabilityBlock $block)
    {
        $block->delete();

        return back()->with('status', 'Bloqueo eliminado.');
    }

    private function isValidTimeRange(string $start, string $end): bool
    {
        $startTime = Carbon::createFromFormat('H:i', $start, config('app.timezone'));
        $endTime = Carbon::createFromFormat('H:i', $end, config('app.timezone'));

        return $endTime->gt($startTime);
    }
}

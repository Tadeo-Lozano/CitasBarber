<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index()
    {
        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('booking.index', [
            'services' => $services,
            'slotMinutes' => config('booking.slot_minutes'),
            'dayStart' => config('booking.day_start'),
            'dayEnd' => config('booking.day_end'),
        ]);
    }

    public function availableTimes(\Illuminate\Http\Request $request, AvailabilityService $availability)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'service_id' => ['nullable', 'exists:services,id'],
        ]);

        $date = Carbon::createFromFormat('Y-m-d', $data['date'], config('app.timezone'))
            ->startOfDay();

        $duration = (int) config('booking.slot_minutes');
        if (! empty($data['service_id'])) {
            $service = Service::query()->find($data['service_id']);
            if ($service) {
                $duration = (int) ($service->duration_minutes ?: $duration);
            }
        }

        $times = $availability->buildAvailableTimes($date, $duration);

        return response()->json([
            'date' => $date->toDateString(),
            'times' => $times,
        ]);
    }

    public function store(\Illuminate\Http\Request $request, AvailabilityService $availability)
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'client_name' => ['required', 'string', 'max:120'],
            'client_email' => ['required', 'email', 'max:150'],
            'client_phone' => ['required', 'string', 'max:30'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
        ]);

        $date = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['time'], config('app.timezone'));

        if ($date->isPast()) {
            throw ValidationException::withMessages([
                'time' => 'La hora seleccionada ya pasó.',
            ]);
        }

        $service = Service::query()->findOrFail($data['service_id']);
        $duration = (int) ($service->duration_minutes ?: config('booking.slot_minutes'));
        $startsAt = $date->copy();
        $endsAt = $date->copy()->addMinutes($duration);

        if (! $availability->isSlotAvailable($startsAt, $endsAt)) {
            throw ValidationException::withMessages([
                'time' => 'La hora seleccionada no está disponible.',
            ]);
        }

        \App\Models\Appointment::create([
            'service_id' => $data['service_id'],
            'client_name' => $data['client_name'],
            'client_email' => $data['client_email'],
            'client_phone' => $data['client_phone'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => 'scheduled',
        ]);

        $calendarUrl = 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => 'Cita - '.$service->name,
            'details' => 'Cita reservada en '.config('app.name')."\n"
                .'Cliente: '.$data['client_name']."\n"
                .'Telefono: '.$data['client_phone']."\n"
                .'Correo: '.$data['client_email'],
            'dates' => $startsAt->format('Ymd\THis').'/'.$endsAt->format('Ymd\THis'),
            'ctz' => config('app.timezone'),
        ], '', '&', PHP_QUERY_RFC3986);

        return redirect()
            ->route('booking.index')
            ->with('status', 'Tu cita fue registrada correctamente.')
            ->with('calendar_url', $calendarUrl);
    }

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function upcoming()
    {
        $appointments = $this->baseQuery()
            ->where('starts_at', '>', now())
            ->where('status', 'scheduled')
            ->orderBy('starts_at')
            ->get();

        return view('admin.appointments.index', [
            'appointments' => $appointments,
            'title' => 'Próximas',
            'showCalendarButton' => true,
        ]);
    }

    public function current()
    {
        $appointments = $this->baseQuery()
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('starts_at')
            ->get();

        return view('admin.appointments.index', [
            'appointments' => $appointments,
            'title' => 'Actuales',
            'showCalendarButton' => false,
        ]);
    }

    public function past()
    {
        $appointments = $this->baseQuery()
            ->where(function ($query) {
                $query->where('status', '!=', 'scheduled')
                    ->orWhere('ends_at', '<', now());
            })
            ->orderByDesc('starts_at')
            ->get();

        return view('admin.appointments.index', [
            'appointments' => $appointments,
            'title' => 'Pasadas',
            'showCalendarButton' => false,
        ]);
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return back()->with('status', 'Cita cancelada.');
    }

    public function complete(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'completed',
        ]);

        return back()->with('status', 'Cita marcada como completada.');
    }

    public function reschedule(Request $request, Appointment $appointment, AvailabilityService $availability)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
        ]);

        $startsAt = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['time'], config('app.timezone'));
        $duration = (int) (optional($appointment->service)->duration_minutes ?: config('booking.slot_minutes'));
        $endsAt = $startsAt->copy()->addMinutes($duration);

        if ($startsAt->isPast()) {
            throw ValidationException::withMessages([
                'time' => 'La hora seleccionada ya pasó.',
            ]);
        }

        if (! $availability->isSlotAvailable($startsAt, $endsAt, $appointment->id)) {
            throw ValidationException::withMessages([
                'time' => 'La hora seleccionada no está disponible.',
            ]);
        }

        $appointment->update([
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => 'scheduled',
        ]);

        return back()->with('status', 'Cita reprogramada.');
    }

    private function baseQuery()
    {
        return Appointment::query()->with('service');
    }

}

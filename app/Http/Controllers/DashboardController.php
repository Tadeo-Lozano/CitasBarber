<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $timezone = config('app.timezone');
        $monthParam = $request->input('month');

        $monthDate = Carbon::now($timezone)->startOfMonth();
        if ($monthParam) {
            try {
                $monthDate = Carbon::createFromFormat('Y-m', $monthParam, $timezone)->startOfMonth();
            } catch (\Exception $exception) {
                $monthDate = Carbon::now($timezone)->startOfMonth();
            }
        }

        $startOfMonth = $monthDate->copy()->startOfMonth();
        $endOfMonth = $monthDate->copy()->endOfMonth();

        $appointmentsByDate = Appointment::query()
            ->with('service')
            ->whereBetween('starts_at', [
                $startOfMonth->copy()->startOfDay(),
                $endOfMonth->copy()->endOfDay(),
            ])
            ->where('status', '!=', 'cancelled')
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn (Appointment $appointment) => $appointment->starts_at->toDateString());

        $calendarStart = $monthDate->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $monthDate->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $days = [];
        $cursor = $calendarStart->copy();
        while ($cursor->lte($calendarEnd)) {
            $days[] = $cursor->copy();
            $cursor->addDay();
        }

        return view('dashboard', [
            'monthDate' => $monthDate,
            'weeks' => array_chunk($days, 7),
            'appointmentsByDate' => $appointmentsByDate,
            'prevMonth' => $monthDate->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $monthDate->copy()->addMonth()->format('Y-m'),
            'weekdayLabels' => ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'],
        ]);
    }
}

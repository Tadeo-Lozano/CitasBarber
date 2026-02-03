<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Panel del dueño
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('admin.appointments.upcoming') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <p class="text-xs uppercase tracking-widest text-slate-400">Citas</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">Proximas</p>
                    <p class="mt-1 text-sm text-slate-500">Ver agenda futura.</p>
                </a>
                <a href="{{ route('admin.appointments.current') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <p class="text-xs uppercase tracking-widest text-slate-400">Ahora</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">Actuales</p>
                    <p class="mt-1 text-sm text-slate-500">Turnos en curso.</p>
                </a>
                <a href="{{ route('admin.appointments.past') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <p class="text-xs uppercase tracking-widest text-slate-400">Historial</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">Pasadas</p>
                    <p class="mt-1 text-sm text-slate-500">Citas finalizadas.</p>
                </a>
                <a href="{{ route('admin.availability.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <p class="text-xs uppercase tracking-widest text-slate-400">Horario</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">Disponibilidad</p>
                    <p class="mt-1 text-sm text-slate-500">Definir dias y bloques.</p>
                </a>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" x-data>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Calendario de citas</h3>
                        <p class="text-sm text-slate-500">{{ $monthDate->translatedFormat('F Y') }}</p>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <a href="{{ route('dashboard', ['month' => $prevMonth]) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Mes anterior
                        </a>
                        <a href="{{ route('dashboard', ['month' => $nextMonth]) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Mes siguiente
                        </a>
                    </div>
                </div>

                <div class="mt-6 hidden grid-cols-7 gap-2 text-xs font-semibold uppercase tracking-widest text-slate-400 sm:grid" style="grid-template-columns:repeat(7,minmax(0,1fr));">
                    @foreach ($weekdayLabels as $label)
                        <div class="text-center">{{ $label }}</div>
                    @endforeach
                </div>

                <div class="mt-2 hidden grid-cols-7 gap-2 sm:grid" style="grid-template-columns:repeat(7,minmax(0,1fr));">
                    @foreach ($weeks as $week)
                        @foreach ($week as $day)
                            @php
                                $inMonth = $day->month === $monthDate->month;
                                $appointments = $appointmentsByDate->get($day->toDateString(), collect());
                                $hasAppointments = $appointments->count() > 0;
                                $modalName = 'day-'.$day->toDateString();
                            @endphp
                            @if ($hasAppointments)
                                <button
                                    type="button"
                                    class="min-h-[120px] w-full rounded-xl border border-slate-200 p-2 text-left text-xs transition hover:border-slate-300 hover:bg-slate-50 {{ $inMonth ? 'bg-white' : 'bg-slate-50 text-slate-400' }}"
                                    x-on:click="$dispatch('open-modal', '{{ $modalName }}')"
                                    x-on:keydown.enter.prevent="$dispatch('open-modal', '{{ $modalName }}')"
                                    x-on:keydown.space.prevent="$dispatch('open-modal', '{{ $modalName }}')"
                                    aria-haspopup="dialog"
                                    aria-label="Ver citas del {{ $day->format('d/m/Y') }}"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold {{ $inMonth ? 'text-slate-900' : 'text-slate-400' }}">
                                            {{ $day->day }}
                                        </span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                                            {{ $appointments->count() }} citas
                                        </span>
                                        @if ($day->isToday())
                                            <span class="rounded-full bg-slate-900 px-2 py-0.5 text-[10px] font-semibold text-white">Hoy</span>
                                        @endif
                                    </div>

                                    <div class="mt-2 space-y-1">
                                        @foreach ($appointments->take(3) as $appointment)
                                            <div class="rounded-md bg-slate-900/5 px-2 py-1 text-[11px] text-slate-700">
                                                {{ $appointment->starts_at->format('H:i') }} {{ $appointment->client_name }}
                                            </div>
                                        @endforeach
                                        @if ($appointments->count() > 3)
                                            <div class="text-[11px] text-slate-500">+{{ $appointments->count() - 3 }} mas</div>
                                        @endif
                                        <div class="text-[11px] font-semibold text-slate-600">Ver todas</div>
                                    </div>
                                </button>
                            @else
                                <div class="min-h-[120px] rounded-xl border border-slate-200 p-2 text-xs {{ $inMonth ? 'bg-white' : 'bg-slate-50 text-slate-400' }}">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold {{ $inMonth ? 'text-slate-900' : 'text-slate-400' }}">
                                            {{ $day->day }}
                                        </span>
                                        @if ($day->isToday())
                                            <span class="rounded-full bg-slate-900 px-2 py-0.5 text-[10px] font-semibold text-white">Hoy</span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>

                <div class="mt-4 space-y-3 sm:hidden">
                    @php
                        $mobileDays = $appointmentsByDate->sortKeys();
                    @endphp

                    @if ($mobileDays->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-200 p-4 text-sm text-slate-500">
                            No hay citas registradas para este mes.
                        </div>
                    @endif

                    @foreach ($mobileDays as $date => $appointments)
                        @php
                            $dayLabel = \Carbon\Carbon::parse($date)->format('d/m/Y');
                            $modalName = 'day-'.$date;
                        @endphp
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div class="text-sm font-semibold text-slate-900">{{ $dayLabel }}</div>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    {{ $appointments->count() }} citas
                                </span>
                            </div>
                            <div class="mt-3 space-y-2">
                                @foreach ($appointments->take(4) as $appointment)
                                    <div class="rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                        <div class="font-semibold text-slate-900">
                                            {{ $appointment->starts_at->format('H:i') }} - {{ $appointment->ends_at->format('H:i') }}
                                        </div>
                                        <div class="text-slate-700">
                                            {{ $appointment->client_name }} · {{ $appointment->client_phone }}
                                        </div>
                                        <div class="text-slate-500">
                                            {{ $appointment->service?->name ?? 'Servicio' }}
                                        </div>
                                    </div>
                                @endforeach
                                @if ($appointments->count() > 4)
                                    <button
                                        type="button"
                                        class="text-xs font-semibold text-slate-700 underline"
                                        x-on:click="$dispatch('open-modal', '{{ $modalName }}')"
                                    >
                                        Ver todas las citas
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @foreach ($weeks as $week)
                    @foreach ($week as $day)
                        @php
                            $appointments = $appointmentsByDate->get($day->toDateString(), collect());
                            $modalName = 'day-'.$day->toDateString();
                        @endphp
                        @if ($appointments->count() > 0)
                            <x-modal name="{{ $modalName }}" maxWidth="xl" focusable>
                                <div class="p-6">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-lg font-semibold text-slate-900">Citas del {{ $day->format('d/m/Y') }}</h4>
                                            <p class="text-sm text-slate-500">{{ $appointments->count() }} citas</p>
                                        </div>
                                        <button
                                            type="button"
                                            class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                            x-on:click="$dispatch('close')"
                                        >
                                            Cerrar
                                        </button>
                                    </div>

                                    <div class="mt-4 space-y-3">
                                        @foreach ($appointments as $appointment)
                                            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="text-sm font-semibold text-slate-900">
                                                        {{ $appointment->starts_at->format('H:i') }} - {{ $appointment->ends_at->format('H:i') }}
                                                    </div>
                                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                                        {{ $appointment->status }}
                                                    </span>
                                                </div>
                                                <div class="mt-2 text-sm text-slate-700">
                                                    {{ $appointment->client_name }} · {{ $appointment->client_phone }}
                                                </div>
                                                <div class="text-xs text-slate-500">
                                                    {{ $appointment->service?->name ?? 'Servicio' }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </x-modal>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

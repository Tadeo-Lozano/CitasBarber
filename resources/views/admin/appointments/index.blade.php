<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Citas {{ $title }}</h1>
                <p class="text-sm text-slate-500">Gestiona tu agenda en tiempo real.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.appointments.upcoming') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Próximas</a>
                <a href="{{ route('admin.appointments.current') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Actuales</a>
                <a href="{{ route('admin.appointments.past') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Pasadas</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-4">
                @forelse ($appointments as $appointment)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-white">
                                        {{ $appointment->starts_at->format('d/m/Y') }}
                                    </span>
                                    <span class="text-sm text-slate-500">{{ $appointment->starts_at->format('H:i') }} - {{ $appointment->ends_at->format('H:i') }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $appointment->status }}</span>
                                </div>
                                <div>
                                    <p class="text-lg font-semibold text-slate-900">{{ $appointment->client_name }}</p>
                                    <p class="text-sm text-slate-500">{{ $appointment->client_phone }} · {{ $appointment->client_email }}</p>
                                </div>
                                <div class="text-sm text-slate-700">
                                    Servicio: <span class="font-semibold">{{ $appointment->service?->name ?? 'Servicio' }}</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-3 sm:min-w-[220px]">
                                @if ($appointment->status === 'scheduled')
                                    @if (!empty($showCalendarButton))
                                        <a href="{{ $appointment->calendarUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Agregar a Google Calendar
                                        </a>
                                    @endif
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.appointments.cancel', $appointment) }}" onsubmit="return confirm('Confirmar cancelacion de la cita?');">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-full border border-rose-200 px-3 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">Cancelar</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.appointments.complete', $appointment) }}" onsubmit="return confirm('Confirmar que la cita fue completada?');">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-full border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-600 hover:bg-emerald-50">Completar</button>
                                        </form>
                                    </div>
                                    <form method="POST" action="{{ route('admin.appointments.reschedule', $appointment) }}" class="grid gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                            <div>
                                                <label class="text-xs text-slate-500">Fecha</label>
                                                <input type="date" name="date" value="{{ $appointment->starts_at->format('Y-m-d') }}" class="mt-1 w-full rounded-xl border-slate-300 px-2 py-2 text-sm" required>
                                            </div>
                                            <div>
                                                <label class="text-xs text-slate-500">Hora</label>
                                                <input type="time" name="time" value="{{ $appointment->starts_at->format('H:i') }}" class="mt-1 w-full rounded-xl border-slate-300 px-2 py-2 text-sm" required>
                                            </div>
                                        </div>
                                        <button class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">Reprogramar</button>
                                    </form>
                                @else
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-500">
                                        Esta cita ya fue finalizada.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                        No hay citas en esta lista.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

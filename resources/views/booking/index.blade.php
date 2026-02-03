@php
    $today = now()->toDateString();
@endphp

<x-guest-layout>
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white/95 p-6 sm:p-8 shadow-xl shadow-black/5 border border-white/80">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Barbería</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Reserva tu cita</h1>
                    <p class="text-sm text-slate-500">Horario {{ $dayStart }} a {{ $dayEnd }} · Duración base {{ $slotMinutes }} min</p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    Iniciar sesión
                </a>
            </div>

                @if (session('status'))
                    <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('calendar_url'))
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ session('calendar_url') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Agregar a Google Calendar
                        </a>
                    </div>
                @endif

            <form method="POST" action="{{ route('booking.store') }}" class="mt-6 grid gap-5">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Servicio</label>
                            <select id="service-input" name="service_id" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-slate-300">
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }} · ${{ number_format($service->price, 0) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Fecha</label>
                            <input id="date-input" name="date" type="date" min="{{ $today }}" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-slate-300" value="{{ old('date', $today) }}" required>
                            @error('date')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Nombre</label>
                            <input name="client_name" type="text" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-slate-300" value="{{ old('client_name') }}" required>
                            @error('client_name')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Celular</label>
                            <input name="client_phone" type="text" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-slate-300" value="{{ old('client_phone') }}" required>
                            @error('client_phone')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Correo</label>
                        <input name="client_email" type="email" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:ring-slate-300" value="{{ old('client_email') }}" required>
                        @error('client_email')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-[1fr_0.6fr]">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Horario disponible</label>
                            <div id="time-slots" class="mt-2 flex flex-wrap gap-2 rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-3">
                                <span class="text-sm text-slate-500">Selecciona una fecha para ver horarios.</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Hora elegida</label>
                            <input id="time-input" name="time" type="text" readonly class="mt-1 w-full rounded-xl border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-900 shadow-sm" placeholder="Selecciona" value="{{ old('time') }}" required>
                            @error('time')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                <button type="submit" class="mt-2 inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Confirmar cita
                </button>
            </form>
        </div>
    </div>

    <script>
        const dateInput = document.getElementById('date-input');
        const timeInput = document.getElementById('time-input');
        const serviceInput = document.getElementById('service-input');
        const slots = document.getElementById('time-slots');

        function renderSlots(times) {
            slots.innerHTML = '';
            if (!times.length) {
                const empty = document.createElement('span');
                empty.className = 'text-sm text-slate-500';
                empty.textContent = 'No hay horarios disponibles para esta fecha.';
                slots.appendChild(empty);
                return;
            }

            times.forEach(time => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = time;
                button.className = 'rounded-full border border-slate-300 bg-white px-3 py-1 text-sm text-slate-700 hover:bg-slate-900 hover:text-white transition';
                button.addEventListener('click', () => {
                    timeInput.value = time;
                    [...slots.children].forEach(child => child.classList.remove('bg-slate-900', 'text-white'));
                    button.classList.add('bg-slate-900', 'text-white');
                });
                slots.appendChild(button);
            });
        }

        async function fetchTimes() {
            const date = dateInput.value;
            if (!date) return;

            slots.innerHTML = '<span class="text-sm text-slate-500">Cargando horarios...</span>';
            timeInput.value = '';

            const response = await fetch(`{{ route('booking.times') }}?date=${date}&service_id=${serviceInput.value}`);
            const data = await response.json();
            renderSlots(data.times || []);
        }

        dateInput.addEventListener('change', fetchTimes);
        serviceInput.addEventListener('change', fetchTimes);
        fetchTimes();
    </script>
</x-guest-layout>

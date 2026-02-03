<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-semibold text-slate-800">Disponibilidad</h2>
            <p class="text-sm text-slate-500">Define dias y horarios de atencion, y bloqueos puntuales.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Horario semanal</h3>
                        <p class="text-sm text-slate-500">Selecciona los dias disponibles y su horario base.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.availability.update') }}" class="mt-4 space-y-3">
                        @csrf

                        @foreach ($weekdays as $index => $label)
                            @php
                                $rule = $rulesByDay->get($index);
                            @endphp
                            <div class="flex flex-col gap-3 rounded-xl border border-slate-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-center gap-3">
                                    <input
                                        type="checkbox"
                                        name="availability[{{ $index }}][enabled]"
                                        value="1"
                                        class="rounded border-slate-300 text-slate-900 focus:ring-slate-400"
                                        @if ($rule)
                                            checked
                                        @endif
                                    >
                                    <span class="min-w-[90px] text-sm font-semibold text-slate-800">{{ $label }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input
                                        type="time"
                                        name="availability[{{ $index }}][start]"
                                        value="{{ $rule? substr($rule->start_time, 0, 5) : $defaultStart }}"
                                        class="w-28 rounded-lg border-slate-300 text-sm"
                                    >
                                    <span class="text-slate-500">a</span>
                                    <input
                                        type="time"
                                        name="availability[{{ $index }}][end]"
                                        value="{{ $rule? substr($rule->end_time, 0, 5) : $defaultEnd }}"
                                        class="w-28 rounded-lg border-slate-300 text-sm"
                                    >
                                </div>
                            </div>
                        @endforeach

                        <x-primary-button>
                            Guardar horario
                        </x-primary-button>
                    </form>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Bloquear horarios</h3>
                        <p class="text-sm text-slate-500">Marca fechas u horarios donde no atiendes.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.availability.blocks.store') }}" class="mt-4 grid gap-4">
                        @csrf
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Fecha</label>
                                <input type="date" name="date" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Inicio</label>
                                <input type="time" name="start_time" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Fin</label>
                                <input type="time" name="end_time" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Nota (opcional)</label>
                            <input type="text" name="note" maxlength="120" class="mt-1 w-full rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm">
                        </div>
                        <x-secondary-button type="submit">
                            Agregar bloqueo
                        </x-secondary-button>
                    </form>

                    <div class="mt-6">
                        <h4 class="text-sm font-semibold text-slate-700">Bloqueos registrados</h4>
                        <div class="mt-2 space-y-2">
                            @forelse ($blocks as $block)
                                <div class="flex flex-col gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <div class="font-semibold text-slate-900">
                                            {{ $block->date->format('d/m/Y') }} - {{ $block->start_label }} a {{ $block->end_label }}
                                        </div>
                                        @if ($block->note)
                                            <div class="text-slate-500">{{ $block->note }}</div>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('admin.availability.blocks.destroy', $block) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs font-semibold text-rose-600 hover:underline">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="rounded-xl border border-dashed border-slate-200 p-4 text-sm text-slate-500">
                                    No hay bloqueos registrados.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

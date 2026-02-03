<x-guest-layout>
    <div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white/95 p-8 shadow-xl shadow-black/5 border border-white/80">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Barbería</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Sistema de Citas</h1>
                    <p class="mt-2 text-sm text-slate-500">Reserva tu cita en línea y evita filas.</p>
                </div>
                <a href="{{ route('booking.index') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Reservar ahora
                </a>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Agenda clara</p>
                    <p class="text-sm text-slate-500">Horarios disponibles en tiempo real.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Datos rápidos</p>
                    <p class="text-sm text-slate-500">Nombre, correo y celular.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
                    <p class="text-sm font-semibold text-slate-900">Gestión simple</p>
                    <p class="text-sm text-slate-500">Reprograma o cancela desde el panel.</p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>

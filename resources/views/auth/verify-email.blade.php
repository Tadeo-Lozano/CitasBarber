<x-guest-layout>
    <div class="space-y-2 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Verifica tu correo</h1>
        <p class="text-sm text-slate-500">Te enviamos un enlace para confirmar tu cuenta.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-xl bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
            Se envió un nuevo enlace de verificación.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">
                Reenviar verificación
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-secondary-button class="w-full">
                Cerrar sesión
            </x-secondary-button>
        </form>
    </div>
</x-guest-layout>

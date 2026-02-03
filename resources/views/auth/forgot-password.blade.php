<x-guest-layout>
    <div class="space-y-2 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Recuperar contraseña</h1>
        <p class="text-sm text-slate-500">Te enviaremos un enlace para restablecerla.</p>
    </div>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Correo" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            Enviar enlace
        </x-primary-button>
    </form>
</x-guest-layout>

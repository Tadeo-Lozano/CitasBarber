<x-guest-layout>
    <div class="space-y-2 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Confirmar acceso</h1>
        <p class="text-sm text-slate-500">Por seguridad, confirma tu contraseña.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            Confirmar
        </x-primary-button>
    </form>
</x-guest-layout>

<x-guest-layout>
    <div class="space-y-2 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Iniciar sesion</h1>
        <p class="text-sm text-slate-500">Accede al panel de administracion.</p>
    </div>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Correo" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Contrasena" />
            <x-text-input id="password" class="mt-1"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400" name="remember">
                <span class="ms-2 text-sm text-slate-600">Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-slate-600 hover:text-slate-900" href="{{ route('password.request') }}">
                    Olvidaste tu contrasena?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">
            Iniciar sesion
        </x-primary-button>
    </form>
</x-guest-layout>

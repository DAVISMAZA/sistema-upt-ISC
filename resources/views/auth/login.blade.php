<x-guest-layout>
    <div class="flex flex-col items-center mt-8 mb-6">
        <img src="{{ asset('images/uptex.png') }}" 
             alt="Logo UPTex" 
             class="w-52 h-auto mb-4 antialiased object-contain"
             style="image-rendering: -webkit-optimize-contrast;">
        
        <h1 class="text-3xl font-extrabold text-green-700 tracking-tight text-center">
            Universidad Politécnica de Texcoco
        </h1>
        <p class="text-sm text-gray-500 font-medium italic mt-1">Sistemas Web - David Alejandro Velez</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Correo Electrónico" />
            <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mr-4" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <x-primary-button class="ms-3 bg-green-700 hover:bg-green-800">
                Iniciar Sesión
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
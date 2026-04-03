<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-800 leading-tight">
            {{ __('Panel de Control - UPTex') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-600">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold mb-2 text-gray-800">
                                ¡Bienvenido, {{ Auth::user()->name }}!
                            </h3>
                            <p class="text-gray-600">
                                Correo: <span class="font-mono text-green-700">{{ Auth::user()->email }}</span>
                            </p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                            <span class="text-xs font-bold text-green-600 uppercase">Mis Favoritos</span>
                            <div class="text-2xl font-black text-green-700">
                                @livewire('contador-favoritos')
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-6">

                    <div class="flex items-center">
                        <a href="{{ route('usuarios.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-green-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-800 transition ease-in-out duration-150 shadow-lg">
                            Gestionar Tabla de Usuarios
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg border-t-4 border-blue-500">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Buscador en Tiempo Real</h3>
                    @livewire('buscador-productos')
                </div>

                <div class="bg-white p-6 shadow-sm sm:rounded-lg border-t-4 border-orange-500">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Formulario de Contacto</h3>
                    @livewire('formulario-contacto')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
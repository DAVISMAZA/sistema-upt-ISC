<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-800 leading-tight">
            {{ __('Registrar Nuevo Usuario - UPTex') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-600">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Formulario de Registro</h3>

                    <form action="{{ route('usuarios.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <x-input-label for="nombre" value="Nombre Completo" />
                            <x-text-input id="nombre" name="nombre" type="text" class="block mt-1 w-full" required autofocus />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="email" value="Correo Electrónico" />
                            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" required />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('usuarios.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-green-700 hover:bg-green-800">
                                Guardar Usuario
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
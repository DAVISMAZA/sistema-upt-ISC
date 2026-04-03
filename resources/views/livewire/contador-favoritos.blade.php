<div class="p-4 bg-gray-50 border rounded-lg shadow-sm">
    <div class="flex items-center gap-4">
        {{-- Contador visual --}}
        <div class="bg-green-700 text-white w-12 h-12 rounded-full flex items-center justify-center text-xl font-bold">
            {{ $total }}
        </div>

        <div>
            <p class="text-sm font-bold text-gray-600 uppercase">Mis Favoritos</p>
            
            {{-- Botón con prevent para evitar que el navegador haga otra cosa --}}
            <button 
                type="button"
                wire:click.prevent="toggleFavorito(1)" 
                class="mt-2 bg-blue-600 hover:bg-blue-800 text-white text-xs font-bold py-2 px-4 rounded transition duration-200"
            >
                + AGREGAR/QUITAR ID: 1
            </button>
        </div>
    </div>
</div>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Carrito de Compras') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 text-green-600 font-bold">{{ session('success') }}</div>
                @endif

                @php 
                    $total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito)); 
                @endphp

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-3">Producto</th>
                            <th class="p-3">Precio</th>
                            <th class="p-3">Cantidad</th>
                            <th class="p-3">Subtotal</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($carrito as $id => $item)
                            <tr class="border-b">
                                <td class="p-3 font-bold">{{ $item['nombre'] }}</td>
                                <td class="p-3">${{ number_format($item['precio'], 2) }}</td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('carrito.actualizar', $id) }}" style="display: inline-flex; align-items: center;">
                                        @csrf @method('PATCH')
                                        <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="w-16 border rounded px-1">
                                        <button class="text-blue-500 ml-2 font-bold text-xs uppercase">Actualizar</button>
                                    </form>
                                </td>
                                <td class="p-3 font-bold">${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('carrito.eliminar', $id) }}">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 font-bold text-xs uppercase underline">Quitar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">El carrito está vacío actualmente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-8 flex justify-between items-center border-t pt-4">
                    <h3 class="text-2xl font-bold text-gray-900">Total a pagar: ${{ number_format($total, 2) }}</h3>
                    
                    @if(count($carrito) > 0)
                        <form method="POST" action="{{ route('carrito.vaciar') }}">
                            @csrf @method('DELETE')
                            <button class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-bold transition">
                                Vaciar Carrito
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Inventario - Práctica 18') }}
            </h2>
            <a href="{{ route('carrito.index') }}" style="background-color: #f59e0b; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; border: 2px solid #d97706;">
                IR AL CARRITO
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div style="background-color: #dcfce7; color: #15803d; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table style="width: 100%; border-collapse: collapse; font-family: sans-serif;">
                    <thead>
                        <tr style="background-color: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                            <th style="padding: 15px; text-align: left;">ID</th>
                            <th style="padding: 15px; text-align: left;">PRODUCTO</th>
                            <th style="padding: 15px; text-align: left;">PRECIO</th>
                            <th style="padding: 15px; text-align: center; color: #059669;">COMPRA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                        <tr style="border-bottom: 1px solid #eeeeee;">
                            <td style="padding: 15px;">{{ $producto->id }}</td>
                            <td style="padding: 15px;">
                                <strong>{{ $producto->nombre }}</strong><br>
                                <small style="color: #666;">{{ $producto->categoria->nombre ?? 'General' }}</small>
                            </td>
                            <td style="padding: 15px; font-weight: bold; color: #2563eb;">
                                ${{ number_format($producto->precio, 2) }}
                            </td>
                            
                            <td style="padding: 15px; text-align: center;">
                                <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="background-color: #10b981; color: white; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        + AGREGAR AL CARRITO
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($productos->isEmpty())
                    <p style="text-align: center; padding: 20px; color: #999;">No hay productos. Registra uno primero.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
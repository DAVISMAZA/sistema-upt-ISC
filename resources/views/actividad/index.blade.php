<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Historial de Actividad') }}
            </h2>
            <a href="{{ route('productos.index') }}" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                Ir a Productos
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Acción</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Usuario</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($logs as $log)
                        <tr>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                {{ $log->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if(strtolower($log->accion) == 'creado')
                                    <span style="background-color: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                        {{ $log->accion }}
                                    </span>
                                @elseif(strtolower($log->accion) == 'actualizado')
                                    <span style="background-color: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                        {{ $log->accion }}
                                    </span>
                                @else
                                    <span style="background-color: #f3f4f6; color: #374151; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                        {{ $log->accion }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $log->descripcion }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $log->user->name ?? 'Sistema' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                No hay actividad registrada.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
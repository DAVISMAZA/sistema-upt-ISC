<div style="padding: 20px; background-color: white; border-radius: 8px; shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <input 
        wire:model.live="busqueda" 
        type="text" 
        placeholder="Escribe para buscar productos..." 
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 15px;"
    />

    <div style="display: flex; flex-direction: column; gap: 10px;">
        @foreach($productos as $p)
            <div style="padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between;">
                <span style="font-weight: bold;">{{ $p->nombre }}</span>
                <span style="color: #2563eb;">${{ number_format($p->precio, 2) }}</span>
            </div>
        @endforeach

        @if(!$productos->count() && $busqueda)
            <p style="color: #dc2626; font-weight: bold; text-align: center;">
                No se encontraron productos para: "{{ $busqueda }}"
            </p>
        @endif
    </div>
</div>
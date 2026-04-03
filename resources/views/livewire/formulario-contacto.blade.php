<div>
    {{-- Mensaje de éxito al enviar --}}
    @if($enviado)
        <div style="margin-bottom: 15px; padding: 10px; background-color: #dcfce7; color: #166534; border-radius: 5px; border: 1px solid #bbf7d0; font-weight: bold;">
            ¡Mensaje enviado correctamente!
        </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: 15px;">
        <div>
            <input type="text" wire:model.live="nombre" placeholder="Tu nombre..." 
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('nombre') <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div>
            <input type="email" wire:model.live="email" placeholder="tu@correo.com" 
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('email') <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div>
            <textarea wire:model.live="mensaje" placeholder="Escribe tu mensaje aquí..." 
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; height: 80px;"></textarea>
            @error('mensaje') <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <button wire:click="enviar" 
            style="background-color: #16a34a; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            Enviar Mensaje
        </button>
    </div>
</div>
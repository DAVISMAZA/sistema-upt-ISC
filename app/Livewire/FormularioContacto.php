<?php

namespace App\Livewire;

use Livewire\Component;

class FormularioContacto extends Component
{
    public $nombre = '';
    public $email = '';
    public $mensaje = '';
    public $enviado = false;

    protected $rules = [
        'nombre' => 'required|min:3',
        'email' => 'required|email',
        'mensaje' => 'required|min:10',
    ];

    // Valida en tiempo real mientras el usuario escribe
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function enviar()
    {
        $this->validate();

        // Aquí se procesaría el envío (log, email, etc.)
        $this->enviado = true;

        // Limpia los campos después de enviar
        $this->reset(['nombre', 'email', 'mensaje']);
    }

    public function render()
    {
        return view('livewire.formulario-contacto');
    }
}
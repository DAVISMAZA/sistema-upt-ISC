<?php

namespace App\Jobs;

use App\Models\Producto;
use App\Models\User;
use App\Mail\ReporteListo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class GenerarReporteCsv implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public User $usuario,
        public string $filtro = '',
    ) {}

    public function handle(): void
    {
        // 1. Consultar productos
        $productos = Producto::with('categoria')->get();

        // 2. Generar contenido CSV
        $csv = "ID,Nombre,Precio,Stock\n";
        foreach ($productos as $p) {
            $csv .= "{$p->id},{$p->nombre},{$p->precio},{$p->stock}\n";
        }

        // 3. Crear carpeta si no existe y guardar el archivo
        $nombreArchivo = 'reportes/productos_' . now()->format('Ymd_His') . '.csv';
        
        // Aseguramos que el disco public esté listo
        Storage::disk('public')->put($nombreArchivo, $csv);

        // 4. Enviar un ÚNICO correo (Quitamos el duplicado que tenías)
       // Mail::to($this->usuario)->send(new ReporteListo($nombreArchivo));
    }
}
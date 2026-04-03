<?php

namespace App\Providers;

use App\Events\ProductoGuardado;
use App\Listeners\RegistrarActividad;
use Illuminate\Support\Facades\Event; // Importante
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Registramos manualmente la relación para la Práctica 15 [cite: 35, 37]
        Event::listen(
            ProductoGuardado::class,
            RegistrarActividad::class,
        );
    }
}
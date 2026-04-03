<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();
            // CONEXIÓN CON USUARIOS: Si se borra el usuario, se borra su favorito
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // CONEXIÓN CON PRODUCTOS: Si se borra el producto, se quita de favoritos
            $table->foreignId('producto_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};

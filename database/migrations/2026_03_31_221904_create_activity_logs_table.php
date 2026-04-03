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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            
            // Campos requeridos para la Práctica 15
            $table->string('accion');          // 'creado', 'actualizado', 'eliminado'
            $table->string('modelo');          // 'Producto'
            $table->unsignedBigInteger('modelo_id');
            $table->string('descripcion');
            
            // Relación con el usuario (David o Administrador)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
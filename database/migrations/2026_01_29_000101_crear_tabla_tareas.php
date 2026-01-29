<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();

            $table->string('titulo', 180);
            $table->text('descripcion')->nullable();
            $table->string('prioridad', 20)->default('media');
            $table->string('estado', 30)->default('pendiente');

            // Ojo: el jefe dijo que las completadas NO se borran, así que solo cambiamos el estado
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};

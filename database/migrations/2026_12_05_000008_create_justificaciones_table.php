<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('justificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ficha_id')->constrained('fichas')->onDelete('cascade');
            $table->foreignId('aprendiz_id')->constrained('users')->onDelete('cascade');
            $table->string('tipo', 20);
            $table->string('causa', 120);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->text('observaciones')->nullable();
            $table->string('archivo_soporte_path', 255);
            $table->string('formato_permiso_path', 255)->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->foreignId('valorado_por_id')->nullable()->constrained('users');
            $table->text('comentario_instructor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('justificaciones');
    }
};

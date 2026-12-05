<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ficha_id')->constrained('fichas')->onDelete('cascade');
            $table->foreignId('aprendiz_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('instructor_id')->constrained('users');
            $table->date('fecha');
            $table->dateTime('hora_registro');
            $table->string('estado', 20)->default('a_tiempo');
            $table->string('penitencia', 255)->nullable();
            $table->string('client_uuid', 64)->nullable()->unique();
            $table->timestamps();

            $table->unique(['ficha_id', 'aprendiz_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};

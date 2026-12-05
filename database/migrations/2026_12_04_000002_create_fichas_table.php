<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fichas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('numero_ficha', 30)->unique();
            $table->string('jornada', 50);
            $table->string('ambiente', 80);
            $table->unsignedSmallInteger('periodo_gracia_minutos')->default(15);
            $table->foreignId('instructor_gerente_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichas');
    }
};

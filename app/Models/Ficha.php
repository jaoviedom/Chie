<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ficha extends Model
{
    protected $fillable = [
        'nombre',
        'numero_ficha',
        'jornada',
        'ambiente',
        'periodo_gracia_minutos',
        'instructor_gerente_id',
    ];

    public function instructorGerente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_gerente_id');
    }

    public function aprendices(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ficha_aprendiz', 'ficha_id', 'aprendiz_id')->withTimestamps();
    }

    public function instructores(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ficha_instructor', 'ficha_id', 'instructor_id')
            ->withPivot('activo')
            ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $fillable = [
        'ficha_id',
        'aprendiz_id',
        'instructor_id',
        'fecha',
        'hora_registro',
        'estado',
        'penitencia',
        'client_uuid',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'hora_registro' => 'datetime',
        ];
    }

    public function ficha(): BelongsTo
    {
        return $this->belongsTo(Ficha::class);
    }

    public function aprendiz(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprendiz_id');
    }
}

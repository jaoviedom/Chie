<?php

namespace App\Models;

use App\Helpers\Festivos;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Justificacion extends Model
{
    protected $table = 'justificaciones';

    public const CAUSAS_PROGRAMADAS = [
        'Citas o incapacidades médicas',
        'Citaciones a diligencias electorales o gubernamentales',
        'Requerimientos excepcionales de tipo laboral',
        'Representación del SENA o del país (académica, cultural o deportiva)',
        'Citación a diligencias judiciales',
        'Actividades asociadas a credo religioso (con plan de trabajo)',
        'Licencia de maternidad o paternidad',
    ];

    public const CAUSAS_NO_PROGRAMADAS = [
        'Muerte de un familiar hasta segundo grado de consanguinidad o afinidad',
        'Calamidad doméstica',
        'Problemas de seguridad que impidan el traslado al Centro de Formación',
        'Problemas de salud propia o de un familiar dependiente del aprendiz',
        'Urgencias relacionadas con el estado de embarazo de la aprendiz',
        'Urgencias de un familiar dependiente del aprendiz',
        'Otro caso fortuito o de fuerza mayor (valorado por instructores)',
    ];

    public static function diasHabilesEntre(Carbon $desde, Carbon $hasta): int
    {
        if ($hasta->lt($desde)) {
            return 0;
        }

        $dias = 0;
        $cursor = $desde->copy()->startOfDay()->addDay();
        $fin = $hasta->copy()->startOfDay();
        $festivosPorAno = [];

        while ($cursor->lte($fin)) {
            $ano = $cursor->year;
            $festivosPorAno[$ano] ??= new Festivos($ano);

            if (! $cursor->isWeekend() && ! $festivosPorAno[$ano]->esFestivo($cursor->day, $cursor->month)) {
                $dias++;
            }
            $cursor->addDay();
        }

        return $dias;
    }

    protected $fillable = [
        'ficha_id',
        'aprendiz_id',
        'tipo',
        'causa',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
        'archivo_soporte_path',
        'formato_permiso_path',
        'estado',
        'valorado_por_id',
        'comentario_instructor',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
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

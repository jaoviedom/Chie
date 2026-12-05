<?php

namespace App\Http\Requests;

use App\Models\Justificacion;
use App\Models\Trimestre;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreJustificacionProgramadaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'Aprendiz';
    }

    public function rules(): array
    {
        $manana = now('America/Bogota')->addDay()->toDateString();
        $user = $this->user();

        return [
            'ficha_id' => [
                'required',
                'integer',
                Rule::exists('ficha_aprendiz', 'ficha_id')->where('aprendiz_id', $user?->id),
            ],
            'causa' => ['required', 'string', Rule::in(Justificacion::CAUSAS_PROGRAMADAS)],
            'fecha_inicio' => ['required', 'date', "after_or_equal:{$manana}"],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
            'archivo_soporte' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'formato_permiso' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->any()) {
                    return;
                }

                if ($this->input('causa') !== 'Requerimientos excepcionales de tipo laboral') {
                    return;
                }

                $inicio = Carbon::parse($this->input('fecha_inicio'), 'America/Bogota')->startOfDay();
                $fin = Carbon::parse($this->input('fecha_fin'), 'America/Bogota')->startOfDay();
                $diasSolicitados = (int) $inicio->diffInDays($fin) + 1;

                $trimestre = Trimestre::whereDate('fecha_inicio', '<=', $inicio->toDateString())
                    ->whereDate('fecha_fin', '>=', $inicio->toDateString())
                    ->first();

                $rangoInicio = $trimestre ? $trimestre->fecha_inicio->toDateString() : $inicio->copy()->startOfQuarter()->toDateString();
                $rangoFin = $trimestre ? $trimestre->fecha_fin->toDateString() : $inicio->copy()->endOfQuarter()->toDateString();

                $previos = Justificacion::where('aprendiz_id', $this->user()->id)
                    ->where('ficha_id', $this->input('ficha_id'))
                    ->where('causa', 'Requerimientos excepcionales de tipo laboral')
                    ->where('estado', '!=', 'rechazada')
                    ->whereBetween('fecha_inicio', [$rangoInicio, $rangoFin])
                    ->get();

                $diasAcumulados = $previos->sum(function (Justificacion $j) {
                    return (int) $j->fecha_inicio->diffInDays($j->fecha_fin) + 1;
                });

                if (($diasAcumulados + $diasSolicitados) > 3) {
                    $validator->errors()->add('fecha_inicio', 'Los requerimientos excepcionales de tipo laboral no pueden superar los 3 días en el trimestre.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_inicio.after_or_equal' => 'Las inasistencias programadas deben informarse con al menos 1 día de anterioridad.',
            'archivo_soporte.mimes' => 'El soporte debe ser un archivo PDF.',
            'formato_permiso.mimes' => 'El formato de permiso debe ser un archivo PDF.',
            'archivo_soporte.max' => 'El soporte no debe superar 2 MB.',
            'formato_permiso.max' => 'El formato de permiso no debe superar 2 MB.',
        ];
    }
}

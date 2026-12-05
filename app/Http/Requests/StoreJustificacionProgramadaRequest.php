<?php

namespace App\Http\Requests;

use App\Models\Justificacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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

<?php

namespace App\Http\Requests;

use App\Models\Justificacion;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreJustificacionNoProgramadaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'Aprendiz';
    }

    public function rules(): array
    {
        $hoy = now('America/Bogota')->toDateString();
        $user = $this->user();

        return [
            'ficha_id' => [
                'required',
                'integer',
                Rule::exists('ficha_aprendiz', 'ficha_id')->where('aprendiz_id', $user?->id),
            ],
            'causa' => ['required', 'string', Rule::in(Justificacion::CAUSAS_NO_PROGRAMADAS)],
            'fecha_inicio' => ['required', 'date', "before_or_equal:{$hoy}"],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
            'archivo_soporte' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $fechaInicio = $this->input('fecha_inicio');
                if (! $fechaInicio || $validator->errors()->has('fecha_inicio')) {
                    return;
                }

                $desde = Carbon::parse($fechaInicio, 'America/Bogota');
                $hoy = now('America/Bogota');

                if (Justificacion::diasHabilesEntre($desde, $hoy) > 5) {
                    $validator->errors()->add('fecha_inicio', 'El plazo máximo es de 5 días hábiles siguientes a la ocurrencia.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_inicio.before_or_equal' => 'La fecha de ocurrencia no puede ser futura.',
            'archivo_soporte.mimes' => 'El soporte debe ser un archivo PDF.',
            'archivo_soporte.max' => 'El soporte no debe superar 2 MB.',
        ];
    }
}

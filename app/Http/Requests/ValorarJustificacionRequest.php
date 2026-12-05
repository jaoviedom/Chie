<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ValorarJustificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $justificacion = $this->route('justificacion');

        return $justificacion
            && ($this->user()?->can('takeAttendance', $justificacion->ficha) ?? false);
    }

    public function rules(): array
    {
        return [
            'estado' => ['required', 'string', Rule::in(['aprobada', 'rechazada'])],
            'comentario_instructor' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Ficha;
use Illuminate\Foundation\Http\FormRequest;

class StoreFichaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Ficha::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'numero_ficha' => ['required', 'string', 'max:30', 'unique:fichas,numero_ficha'],
            'jornada' => ['required', 'string', 'in:Mañana,Tarde,Noche,Fin de semana'],
            'ambiente' => ['required', 'string', 'max:80'],
            'periodo_gracia_minutos' => ['required', 'integer', 'min:0', 'max:120'],
            'instructor_gerente_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_ficha.unique' => 'El número de ficha ya existe.',
            'instructor_gerente_id.exists' => 'Instructor gerente inválido.',
        ];
    }
}

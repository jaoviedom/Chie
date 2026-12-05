<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFichaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ficha = $this->route('ficha');

        return $ficha && ($this->user()?->can('update', $ficha) ?? false);
    }

    public function rules(): array
    {
        $ficha = $this->route('ficha');

        return [
            'nombre' => ['required', 'string', 'max:150'],
            'numero_ficha' => ['required', 'string', 'max:30', Rule::unique('fichas', 'numero_ficha')->ignore($ficha->id)],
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

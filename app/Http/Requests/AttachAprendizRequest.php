<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachAprendizRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ficha = $this->route('ficha');

        return $ficha && ($this->user()?->can('manageAprendices', $ficha) ?? false);
    }

    public function rules(): array
    {
        return [
            'aprendiz_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'Aprendiz'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'aprendiz_id.exists' => 'El usuario seleccionado no es un aprendiz válido.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachInstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ficha = $this->route('ficha');

        return $ficha && ($this->user()?->can('manageInstructores', $ficha) ?? false);
    }

    public function rules(): array
    {
        return [
            'instructor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'Instructor'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'instructor_id.exists' => 'El usuario seleccionado no es un instructor válido.',
        ];
    }
}

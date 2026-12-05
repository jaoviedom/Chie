<?php

namespace App\Http\Requests;

use App\Models\Trimestre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateTrimestreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'Admin';
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:80'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $inicio = $this->input('fecha_inicio');
                $fin = $this->input('fecha_fin');
                $trimestre = $this->route('trimestre');
                if (! $inicio || ! $fin || ! $trimestre || $validator->errors()->any()) {
                    return;
                }

                $overlap = Trimestre::where('id', '!=', $trimestre->id)
                    ->whereDate('fecha_inicio', '<=', $fin)
                    ->whereDate('fecha_fin', '>=', $inicio)
                    ->exists();

                if ($overlap) {
                    $validator->errors()->add('fecha_inicio', 'Las fechas se traslapan con otro trimestre ya registrado.');
                }
            },
        ];
    }
}

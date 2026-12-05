<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScanAsistenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ficha = $this->route('ficha');

        return $ficha && ($this->user()?->can('takeAttendance', $ficha) ?? false);
    }

    public function rules(): array
    {
        return [
            'qr_token' => ['required', 'string', 'max:64'],
            'hora_inicio' => ['nullable', 'date_format:H:i'],
        ];
    }
}

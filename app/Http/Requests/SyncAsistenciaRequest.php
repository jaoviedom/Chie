<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncAsistenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ficha = $this->route('ficha');

        return $ficha && ($this->user()?->can('takeAttendance', $ficha) ?? false);
    }

    public function rules(): array
    {
        return [
            'registros' => ['required', 'array', 'min:1', 'max:200'],
            'registros.*.client_uuid' => ['required', 'string', 'max:64'],
            'registros.*.qr_token' => ['required', 'string', 'max:64'],
            'registros.*.scanned_at' => ['required', 'date'],
        ];
    }
}

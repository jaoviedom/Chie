<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AprendizQrController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'Aprendiz', 403);

        if (empty($user->qr_token)) {
            $user->forceFill(['qr_token' => (string) Str::uuid()])->save();
        }

        $fichas = $user->fichasComoAprendiz()->orderBy('numero_ficha')->get();

        return view('aprendices.mi-qr', compact('user', 'fichas'));
    }
}

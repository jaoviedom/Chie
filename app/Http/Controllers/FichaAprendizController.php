<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachAprendizRequest;
use App\Models\Ficha;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FichaAprendizController extends Controller
{
    public function index(Ficha $ficha): View
    {
        Gate::authorize('manageAprendices', $ficha);

        $aprendicesVinculados = $ficha->aprendices()->orderBy('name')->get();
        $aprendicesDisponibles = User::where('role', 'Aprendiz')
            ->whereNotIn('id', $aprendicesVinculados->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('fichas.aprendices', compact('ficha', 'aprendicesVinculados', 'aprendicesDisponibles'));
    }

    public function store(AttachAprendizRequest $request, Ficha $ficha): RedirectResponse
    {
        $ficha->aprendices()->syncWithoutDetaching([$request->validated('aprendiz_id')]);

        return redirect()->route('fichas.aprendices.index', $ficha)->with('status', 'Aprendiz vinculado correctamente.');
    }
}

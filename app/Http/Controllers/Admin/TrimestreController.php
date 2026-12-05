<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrimestreRequest;
use App\Http\Requests\UpdateTrimestreRequest;
use App\Models\Trimestre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrimestreController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'Admin', 403);

        $trimestres = Trimestre::orderByDesc('fecha_inicio')->get();

        return view('admin.trimestres', compact('trimestres'));
    }

    public function store(StoreTrimestreRequest $request): RedirectResponse
    {
        Trimestre::create($request->validated());

        return redirect()->route('admin.trimestres.index')->with('status', 'Trimestre registrado correctamente.');
    }

    public function edit(Request $request, Trimestre $trimestre): View
    {
        abort_unless($request->user()?->role === 'Admin', 403);

        return view('admin.trimestres-edit', compact('trimestre'));
    }

    public function update(UpdateTrimestreRequest $request, Trimestre $trimestre): RedirectResponse
    {
        $trimestre->update($request->validated());

        return redirect()->route('admin.trimestres.index')->with('status', 'Trimestre actualizado correctamente.');
    }
}

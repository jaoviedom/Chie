<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFichaRequest;
use App\Http\Requests\UpdateFichaRequest;
use App\Models\Ficha;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FichaController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Ficha::class);

        $fichas = Ficha::with('instructorGerente')->latest()->get();

        return view('fichas.index', compact('fichas'));
    }

    public function create(): View
    {
        Gate::authorize('create', Ficha::class);

        $instructores = User::where('role', 'Instructor')->orderBy('name')->get();

        return view('fichas.create', compact('instructores'));
    }

    public function store(StoreFichaRequest $request): RedirectResponse
    {
        Ficha::create($request->validated());

        return redirect()->route('fichas.index')->with('status', 'Ficha registrada correctamente.');
    }

    public function edit(Ficha $ficha): View
    {
        Gate::authorize('update', $ficha);

        $instructores = User::where('role', 'Instructor')->orderBy('name')->get();

        return view('fichas.edit', compact('ficha', 'instructores'));
    }

    public function update(UpdateFichaRequest $request, Ficha $ficha): RedirectResponse
    {
        $ficha->update($request->validated());

        return redirect()->route('fichas.index')->with('status', 'Ficha actualizada correctamente.');
    }
}

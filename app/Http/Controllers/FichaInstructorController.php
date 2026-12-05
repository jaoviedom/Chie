<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachInstructorRequest;
use App\Models\Ficha;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FichaInstructorController extends Controller
{
    public function index(Ficha $ficha): View
    {
        Gate::authorize('manageInstructores', $ficha);

        $instructoresVinculados = $ficha->instructores()->orderBy('name')->get();
        $instructoresDisponibles = User::where('role', 'Instructor')
            ->where('id', '!=', $ficha->instructor_gerente_id)
            ->whereNotIn('id', $instructoresVinculados->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('fichas.instructores', compact('ficha', 'instructoresVinculados', 'instructoresDisponibles'));
    }

    public function store(AttachInstructorRequest $request, Ficha $ficha): RedirectResponse
    {
        $ficha->instructores()->syncWithoutDetaching([
            $request->validated('instructor_id') => ['activo' => true],
        ]);

        return redirect()->route('fichas.instructores.index', $ficha)->with('status', 'Instructor vinculado correctamente.');
    }

    public function deactivate(Ficha $ficha, User $instructor): RedirectResponse
    {
        Gate::authorize('manageInstructores', $ficha);

        $updated = $ficha->instructores()->updateExistingPivot($instructor->id, ['activo' => false]);
        abort_if($updated === 0, 404);

        return redirect()->route('fichas.instructores.index', $ficha)->with('status', 'Instructor desactivado correctamente.');
    }

    public function toggle(Ficha $ficha, User $instructor): RedirectResponse
    {
        Gate::authorize('manageInstructores', $ficha);

        $linked = $ficha->instructores()->where('users.id', $instructor->id)->first();
        abort_if(! $linked, 404);

        $nuevoEstado = ! (bool) $linked->pivot->activo;
        $ficha->instructores()->updateExistingPivot($instructor->id, ['activo' => $nuevoEstado]);

        $msg = $nuevoEstado ? 'Instructor activado correctamente.' : 'Instructor desactivado correctamente.';

        return redirect()->route('fichas.instructores.index', $ficha)->with('status', $msg);
    }
}

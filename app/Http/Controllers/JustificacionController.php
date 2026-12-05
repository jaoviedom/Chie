<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJustificacionNoProgramadaRequest;
use App\Http\Requests\StoreJustificacionProgramadaRequest;
use App\Models\Justificacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JustificacionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'Aprendiz', 403);

        $fichas = $user->fichasComoAprendiz()->orderBy('numero_ficha')->get();
        $justificaciones = Justificacion::with('ficha')
            ->where('aprendiz_id', $user->id)
            ->latest()
            ->get();
        $causasProgramadas = Justificacion::CAUSAS_PROGRAMADAS;
        $causasNoProgramadas = Justificacion::CAUSAS_NO_PROGRAMADAS;

        return view('justificaciones.index', compact('fichas', 'justificaciones', 'causasProgramadas', 'causasNoProgramadas'));
    }

    public function storeProgramada(StoreJustificacionProgramadaRequest $request): RedirectResponse
    {
        $soportePath = $request->file('archivo_soporte')->store('justificaciones/soportes', 'local');
        $permisoPath = $request->file('formato_permiso')->store('justificaciones/permisos', 'local');

        Justificacion::create([
            'ficha_id' => $request->validated('ficha_id'),
            'aprendiz_id' => $request->user()->id,
            'tipo' => 'programada',
            'causa' => $request->validated('causa'),
            'fecha_inicio' => $request->validated('fecha_inicio'),
            'fecha_fin' => $request->validated('fecha_fin'),
            'observaciones' => $request->validated('observaciones'),
            'archivo_soporte_path' => $soportePath,
            'formato_permiso_path' => $permisoPath,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('justificaciones.index')->with('status', 'Justificación programada radicada correctamente.');
    }

    public function storeNoProgramada(StoreJustificacionNoProgramadaRequest $request): RedirectResponse
    {
        $soportePath = $request->file('archivo_soporte')->store('justificaciones/soportes', 'local');

        Justificacion::create([
            'ficha_id' => $request->validated('ficha_id'),
            'aprendiz_id' => $request->user()->id,
            'tipo' => 'no_programada',
            'causa' => $request->validated('causa'),
            'fecha_inicio' => $request->validated('fecha_inicio'),
            'fecha_fin' => $request->validated('fecha_fin'),
            'observaciones' => $request->validated('observaciones'),
            'archivo_soporte_path' => $soportePath,
            'formato_permiso_path' => null,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('justificaciones.index')->with('status', 'Justificación no programada radicada correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Ficha;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && in_array($user->role, ['Coordinador', 'Instructor'], true), 403);

        $fichasQuery = Ficha::orderBy('numero_ficha');
        if ($user->role === 'Instructor') {
            $fichasQuery->where('instructor_gerente_id', $user->id);
        }
        $fichas = $fichasQuery->get();

        $fichaId = $request->integer('ficha_id');
        $fichaSeleccionada = null;

        if ($fichaId) {
            $fichaSeleccionada = $fichas->firstWhere('id', $fichaId);
            abort_if(! $fichaSeleccionada, 403);
        } elseif ($fichas->isNotEmpty()) {
            $fichaSeleccionada = $fichas->first();
        }

        $desde = $request->query('desde');
        $hasta = $request->query('hasta');
        $resumen = collect();
        $registros = collect();

        if ($fichaSeleccionada) {
            $registros = Asistencia::with('aprendiz')
                ->where('ficha_id', $fichaSeleccionada->id)
                ->when($desde, fn ($q) => $q->whereDate('fecha', '>=', $desde))
                ->when($hasta, fn ($q) => $q->whereDate('fecha', '<=', $hasta))
                ->latest('fecha')
                ->latest('hora_registro')
                ->get();

            $resumen = $fichaSeleccionada->aprendices()->orderBy('name')->get()->map(function ($aprendiz) use ($registros) {
                $delAprendiz = $registros->where('aprendiz_id', $aprendiz->id);

                return [
                    'aprendiz' => $aprendiz,
                    'a_tiempo' => $delAprendiz->where('estado', 'a_tiempo')->count(),
                    'tarde' => $delAprendiz->where('estado', 'tarde')->count(),
                    'justificada' => $delAprendiz->where('estado', 'justificada')->count(),
                ];
            });
        }

        return view('reportes.index', compact('fichas', 'fichaSeleccionada', 'resumen', 'registros', 'desde', 'hasta'));
    }
}

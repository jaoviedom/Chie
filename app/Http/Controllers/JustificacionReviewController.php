<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValorarJustificacionRequest;
use App\Models\Asistencia;
use App\Models\Ficha;
use App\Models\Justificacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JustificacionReviewController extends Controller
{
    public function index(Ficha $ficha): View
    {
        Gate::authorize('takeAttendance', $ficha);

        $justificaciones = Justificacion::with('aprendiz')
            ->where('ficha_id', $ficha->id)
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('justificaciones.review', compact('ficha', 'justificaciones'));
    }

    public function valorar(ValorarJustificacionRequest $request, Justificacion $justificacion): RedirectResponse
    {
        $estado = $request->validated('estado');

        $justificacion->update([
            'estado' => $estado,
            'valorado_por_id' => $request->user()->id,
            'comentario_instructor' => $request->validated('comentario_instructor'),
        ]);

        if ($estado === 'aprobada') {
            $cursor = $justificacion->fecha_inicio->copy()->startOfDay();
            $fin = $justificacion->fecha_fin->copy()->startOfDay();

            while ($cursor->lte($fin)) {
                Asistencia::updateOrCreate(
                    [
                        'ficha_id' => $justificacion->ficha_id,
                        'aprendiz_id' => $justificacion->aprendiz_id,
                        'fecha' => $cursor->toDateString(),
                    ],
                    [
                        'instructor_id' => $request->user()->id,
                        'hora_registro' => $cursor,
                        'estado' => 'justificada',
                        'penitencia' => null,
                    ]
                );
                $cursor->addDay();
            }
        }

        return redirect()->route('fichas.justificaciones.index', $justificacion->ficha_id)
            ->with('status', "Justificación {$estado} correctamente.");
    }

    public function archivo(Request $request, Justificacion $justificacion, string $tipo): StreamedResponse
    {
        $user = $request->user();
        $esDueno = $user && $user->id === $justificacion->aprendiz_id;
        $esInstructor = $user && $user->can('takeAttendance', $justificacion->ficha);

        abort_unless($esDueno || $esInstructor, 403);

        $path = match ($tipo) {
            'soporte' => $justificacion->archivo_soporte_path,
            'permiso' => $justificacion->formato_permiso_path,
            default => null,
        };

        abort_if(! $path || ! Storage::disk('local')->exists($path), 404);

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($path);
        }

        return Storage::disk('local')->response($path, null, [
            'Content-Disposition' => 'inline',
        ]);
    }
}

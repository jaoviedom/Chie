<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScanAsistenciaRequest;
use App\Http\Requests\SyncAsistenciaRequest;
use App\Models\Asistencia;
use App\Models\Ficha;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    private const PENITENCIAS = [
        'Realizar 15 sentadillas frente al grupo.',
        'Compartir un dato curioso o resumen del tema de hoy.',
        'Organizar el ambiente de formación al finalizar la jornada.',
        'Explicar en 1 minuto el concepto clave de la clase anterior.',
        'Realizar 10 flexiones de pecho o 20 segundos de plancha.',
    ];

    private const JORNADA_HORA_INICIO = [
        'Mañana' => '06:00',
        'Tarde' => '12:00',
        'Noche' => '18:00',
        'Fin de semana' => '06:00',
    ];

    public function index(Ficha $ficha): View
    {
        Gate::authorize('takeAttendance', $ficha);

        $hoy = now('America/Bogota')->toDateString();
        $asistenciasHoy = Asistencia::with('aprendiz')
            ->where('ficha_id', $ficha->id)
            ->whereDate('fecha', $hoy)
            ->latest('hora_registro')
            ->get();

        return view('asistencia.escaner', compact('ficha', 'asistenciasHoy'));
    }

    public function scan(ScanAsistenciaRequest $request, Ficha $ficha): JsonResponse
    {
        $aprendiz = User::where('qr_token', $request->validated('qr_token'))
            ->where('role', 'Aprendiz')
            ->first();

        if (! $aprendiz || ! $ficha->aprendices()->where('users.id', $aprendiz->id)->exists()) {
            return response()->json([
                'message' => 'El código QR no corresponde a un aprendiz vinculado a esta ficha.',
            ], 422);
        }

        $ahora = now('America/Bogota');
        $hoy = $ahora->toDateString();

        $existente = Asistencia::where('ficha_id', $ficha->id)
            ->where('aprendiz_id', $aprendiz->id)
            ->whereDate('fecha', $hoy)
            ->first();

        if ($existente) {
            return response()->json([
                'message' => 'Asistencia ya registrada hoy.',
                'duplicate' => true,
                'aprendiz' => $aprendiz->name,
                'estado' => $existente->estado,
            ], 200);
        }

        $horaInicioStr = $request->validated('hora_inicio')
            ?? (self::JORNADA_HORA_INICIO[$ficha->jornada] ?? '07:00');
        $limiteGracia = Carbon::createFromFormat('Y-m-d H:i', "{$hoy} {$horaInicioStr}", 'America/Bogota')
            ->addMinutes($ficha->periodo_gracia_minutos);

        $esTarde = $ahora->greaterThan($limiteGracia);
        $estado = $esTarde ? 'tarde' : 'a_tiempo';
        $penitencia = $esTarde ? self::PENITENCIAS[array_rand(self::PENITENCIAS)] : null;

        $asistencia = Asistencia::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'instructor_id' => $request->user()->id,
            'fecha' => $hoy,
            'hora_registro' => $ahora,
            'estado' => $estado,
            'penitencia' => $penitencia,
        ]);

        return response()->json([
            'message' => $esTarde ? 'Llegada tarde registrada.' : 'Asistencia registrada a tiempo.',
            'duplicate' => false,
            'aprendiz' => $aprendiz->name,
            'estado' => $asistencia->estado,
            'penitencia' => $asistencia->penitencia,
            'hora' => $ahora->format('H:i'),
        ], 201);
    }

    public function sync(SyncAsistenciaRequest $request, Ficha $ficha): JsonResponse
    {
        $created = 0;
        $duplicates = 0;
        $errors = 0;
        $errorDetails = [];

        foreach ($request->validated('registros') as $item) {
            if (Asistencia::where('client_uuid', $item['client_uuid'])->exists()) {
                $duplicates++;

                continue;
            }

            $aprendiz = User::where('qr_token', $item['qr_token'])
                ->where('role', 'Aprendiz')
                ->first();

            if (! $aprendiz) {
                $errors++;
                $errorDetails[] = 'QR no encontrado: ' . $item['qr_token'];

                continue;
            }

            if (! $ficha->aprendices()->where('users.id', $aprendiz->id)->exists()) {
                $errors++;
                $errorDetails[] = $aprendiz->name . ' no pertenece a la ficha ' . $ficha->numero_ficha;

                continue;
            }

            $scannedAt = Carbon::parse($item['scanned_at'])->setTimezone('America/Bogota');
            $fecha = $scannedAt->toDateString();

            if (Asistencia::where('ficha_id', $ficha->id)->where('aprendiz_id', $aprendiz->id)->whereDate('fecha', $fecha)->exists()) {
                $duplicates++;

                continue;
            }

            $horaInicioStr = self::JORNADA_HORA_INICIO[$ficha->jornada] ?? '06:00';
            $limiteGracia = Carbon::createFromFormat('Y-m-d H:i', "{$fecha} {$horaInicioStr}", 'America/Bogota')
                ->addMinutes($ficha->periodo_gracia_minutos);

            $esTarde = $scannedAt->greaterThan($limiteGracia);

            Asistencia::create([
                'ficha_id' => $ficha->id,
                'aprendiz_id' => $aprendiz->id,
                'instructor_id' => $request->user()->id,
                'fecha' => $fecha,
                'hora_registro' => $scannedAt,
                'estado' => $esTarde ? 'tarde' : 'a_tiempo',
                'penitencia' => $esTarde ? self::PENITENCIAS[array_rand(self::PENITENCIAS)] : null,
                'client_uuid' => $item['client_uuid'],
            ]);

            $created++;
        }

        return response()->json([
            'created' => $created,
            'duplicates' => $duplicates,
            'errors' => $errors,
            'error_details' => $errorDetails,
        ], 200);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\Justificacion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JustificacionNoProgramadaTest extends TestCase
{
    use RefreshDatabase;

    private function setupAprendizWithFicha(): array
    {
        $gerente = User::factory()->create(['role' => 'Instructor']);
        $aprendiz = User::factory()->create(['role' => 'Aprendiz']);
        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);
        $ficha->aprendices()->attach($aprendiz->id);

        return [$aprendiz, $ficha];
    }

    public function test_aprendiz_can_submit_unplanned_justification_within_five_business_days(): void
    {
        Storage::fake('local');
        // Lunes 2026-12-07; ocurrencia el Lunes 2026-11-30 -> 5 días hábiles exactos
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 10, 0, 0, 'America/Bogota'));

        [$aprendiz, $ficha] = $this->setupAprendizWithFicha();

        $this->actingAs($aprendiz)->post('/justificaciones/no-programada', [
            'ficha_id' => $ficha->id,
            'causa' => Justificacion::CAUSAS_NO_PROGRAMADAS[0],
            'fecha_inicio' => '2026-11-30',
            'fecha_fin' => '2026-11-30',
            'archivo_soporte' => UploadedFile::fake()->create('soporte.pdf', 500, 'application/pdf'),
        ])->assertRedirect('/justificaciones');

        $this->assertDatabaseHas('justificaciones', [
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'tipo' => 'no_programada',
            'estado' => 'pendiente',
        ]);

        Carbon::setTestNow();
    }

    public function test_unplanned_justification_past_five_business_days_or_future_is_rejected(): void
    {
        Storage::fake('local');
        // Martes 2026-12-08 es festivo (Inmaculada Concepción); ocurrencia 2026-11-30 -> 5 días hábiles
        // Miércoles 2026-12-09 -> 6 días hábiles
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0, 'America/Bogota'));

        [$aprendiz, $ficha] = $this->setupAprendizWithFicha();

        $this->actingAs($aprendiz)->post('/justificaciones/no-programada', [
            'ficha_id' => $ficha->id,
            'causa' => Justificacion::CAUSAS_NO_PROGRAMADAS[1],
            'fecha_inicio' => '2026-11-30',
            'fecha_fin' => '2026-11-30',
            'archivo_soporte' => UploadedFile::fake()->create('soporte.pdf', 500, 'application/pdf'),
        ])->assertSessionHasErrors('fecha_inicio');

        $this->actingAs($aprendiz)->post('/justificaciones/no-programada', [
            'ficha_id' => $ficha->id,
            'causa' => Justificacion::CAUSAS_NO_PROGRAMADAS[1],
            'fecha_inicio' => '2026-12-10',
            'fecha_fin' => '2026-12-10',
            'archivo_soporte' => UploadedFile::fake()->create('soporte.pdf', 500, 'application/pdf'),
        ])->assertSessionHasErrors('fecha_inicio');

        Carbon::setTestNow();
    }

    public function test_non_aprendiz_roles_receive_403(): void
    {
        foreach (['Admin', 'Instructor', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->post('/justificaciones/no-programada', [])->assertForbidden();
        }
    }
}

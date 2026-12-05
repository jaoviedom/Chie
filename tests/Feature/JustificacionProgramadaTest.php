<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\Justificacion;
use App\Models\Trimestre;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JustificacionProgramadaTest extends TestCase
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

    public function test_aprendiz_can_submit_programmed_justification_with_one_day_advance_and_pdfs(): void
    {
        Storage::fake('local');
        Carbon::setTestNow(Carbon::create(2026, 12, 5, 10, 0, 0, 'America/Bogota'));

        [$aprendiz, $ficha] = $this->setupAprendizWithFicha();

        $response = $this->actingAs($aprendiz)->post('/justificaciones/programada', [
            'ficha_id' => $ficha->id,
            'causa' => Justificacion::CAUSAS_PROGRAMADAS[0],
            'fecha_inicio' => '2026-12-06',
            'fecha_fin' => '2026-12-06',
            'archivo_soporte' => UploadedFile::fake()->create('soporte.pdf', 500, 'application/pdf'),
            'formato_permiso' => UploadedFile::fake()->create('permiso.pdf', 500, 'application/pdf'),
        ]);

        $response->assertRedirect('/justificaciones');
        $this->assertDatabaseHas('justificaciones', [
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'tipo' => 'programada',
            'estado' => 'pendiente',
        ]);

        Carbon::setTestNow();
    }

    public function test_programmed_justification_for_today_or_non_pdf_is_rejected(): void
    {
        Storage::fake('local');
        Carbon::setTestNow(Carbon::create(2026, 12, 5, 10, 0, 0, 'America/Bogota'));

        [$aprendiz, $ficha] = $this->setupAprendizWithFicha();

        $this->actingAs($aprendiz)->post('/justificaciones/programada', [
            'ficha_id' => $ficha->id,
            'causa' => Justificacion::CAUSAS_PROGRAMADAS[0],
            'fecha_inicio' => '2026-12-05',
            'fecha_fin' => '2026-12-05',
            'archivo_soporte' => UploadedFile::fake()->create('foto.jpg', 500, 'image/jpeg'),
            'formato_permiso' => UploadedFile::fake()->create('permiso.pdf', 3000, 'application/pdf'),
        ])->assertSessionHasErrors(['fecha_inicio', 'archivo_soporte', 'formato_permiso']);

        Carbon::setTestNow();
    }

    public function test_non_aprendiz_roles_receive_403(): void
    {
        $this->get('/justificaciones')->assertRedirect('/login');

        foreach (['Admin', 'Instructor', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/justificaciones')->assertForbidden();
            $this->actingAs($user)->post('/justificaciones/programada', [])->assertForbidden();
        }
    }

    public function test_labor_requirement_cannot_exceed_three_days_per_trimestre(): void
    {
        Storage::fake('local');
        Carbon::setTestNow(Carbon::create(2026, 2, 1, 10, 0, 0, 'America/Bogota'));

        [$aprendiz, $ficha] = $this->setupAprendizWithFicha();
        Trimestre::create([
            'nombre' => '2026 - T1',
            'fecha_inicio' => '2026-01-20',
            'fecha_fin' => '2026-04-10',
        ]);

        // 2 días válidos
        $this->actingAs($aprendiz)->post('/justificaciones/programada', [
            'ficha_id' => $ficha->id,
            'causa' => 'Requerimientos excepcionales de tipo laboral',
            'fecha_inicio' => '2026-02-02',
            'fecha_fin' => '2026-02-03',
            'archivo_soporte' => UploadedFile::fake()->create('s1.pdf', 100, 'application/pdf'),
            'formato_permiso' => UploadedFile::fake()->create('p1.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/justificaciones');

        // +1 día = 3 días (límite exacto, pasa)
        $this->actingAs($aprendiz)->post('/justificaciones/programada', [
            'ficha_id' => $ficha->id,
            'causa' => 'Requerimientos excepcionales de tipo laboral',
            'fecha_inicio' => '2026-02-10',
            'fecha_fin' => '2026-02-10',
            'archivo_soporte' => UploadedFile::fake()->create('s2.pdf', 100, 'application/pdf'),
            'formato_permiso' => UploadedFile::fake()->create('p2.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/justificaciones');

        // +1 día adicional = 4 días (supera 3, falla con 422)
        $this->actingAs($aprendiz)->post('/justificaciones/programada', [
            'ficha_id' => $ficha->id,
            'causa' => 'Requerimientos excepcionales de tipo laboral',
            'fecha_inicio' => '2026-02-15',
            'fecha_fin' => '2026-02-15',
            'archivo_soporte' => UploadedFile::fake()->create('s3.pdf', 100, 'application/pdf'),
            'formato_permiso' => UploadedFile::fake()->create('p3.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('fecha_inicio');

        Carbon::setTestNow();
    }

    public function test_rejected_and_other_trimestre_labor_justifications_do_not_count_toward_limit(): void
    {
        Storage::fake('local');
        Carbon::setTestNow(Carbon::create(2026, 2, 1, 10, 0, 0, 'America/Bogota'));

        [$aprendiz, $ficha] = $this->setupAprendizWithFicha();
        Trimestre::create(['nombre' => '2026 - T1', 'fecha_inicio' => '2026-01-20', 'fecha_fin' => '2026-04-10']);
        Trimestre::create(['nombre' => '2026 - T2', 'fecha_inicio' => '2026-04-15', 'fecha_fin' => '2026-07-05']);

        // 3 días rechazados en T1 + 3 días aprobados en T2
        Justificacion::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'tipo' => 'programada',
            'causa' => 'Requerimientos excepcionales de tipo laboral',
            'fecha_inicio' => '2026-01-22',
            'fecha_fin' => '2026-01-24',
            'archivo_soporte_path' => 's.pdf',
            'formato_permiso_path' => 'p.pdf',
            'estado' => 'rechazada',
        ]);

        Justificacion::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'tipo' => 'programada',
            'causa' => 'Requerimientos excepcionales de tipo laboral',
            'fecha_inicio' => '2026-04-20',
            'fecha_fin' => '2026-04-22',
            'archivo_soporte_path' => 's.pdf',
            'formato_permiso_path' => 'p.pdf',
            'estado' => 'aprobada',
        ]);

        // Puede solicitar 3 días nuevos en T1
        $this->actingAs($aprendiz)->post('/justificaciones/programada', [
            'ficha_id' => $ficha->id,
            'causa' => 'Requerimientos excepcionales de tipo laboral',
            'fecha_inicio' => '2026-02-05',
            'fecha_fin' => '2026-02-07',
            'archivo_soporte' => UploadedFile::fake()->create('s4.pdf', 100, 'application/pdf'),
            'formato_permiso' => UploadedFile::fake()->create('p4.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/justificaciones');

        Carbon::setTestNow();
    }
}

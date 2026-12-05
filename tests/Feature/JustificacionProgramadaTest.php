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
}

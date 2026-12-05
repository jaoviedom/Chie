<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\Justificacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JustificacionReviewTest extends TestCase
{
    use RefreshDatabase;

    private function setupScenario(): array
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

        Storage::fake('local');
        Storage::disk('local')->put('justificaciones/soportes/test.pdf', 'pdf-content');

        $justificacion = Justificacion::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'tipo' => 'no_programada',
            'causa' => Justificacion::CAUSAS_NO_PROGRAMADAS[0],
            'fecha_inicio' => '2026-12-04',
            'fecha_fin' => '2026-12-05',
            'archivo_soporte_path' => 'justificaciones/soportes/test.pdf',
            'estado' => 'pendiente',
        ]);

        return [$ficha, $gerente, $aprendiz, $justificacion];
    }

    public function test_instructor_can_approve_justification_and_mark_asistencias_as_justificada(): void
    {
        [$ficha, $gerente, $aprendiz, $justificacion] = $this->setupScenario();

        $this->actingAs($gerente)
            ->patch("/justificaciones/{$justificacion->id}/valorar", [
                'estado' => 'aprobada',
                'comentario_instructor' => 'Soporte válido.',
            ])
            ->assertRedirect("/fichas/{$ficha->id}/justificaciones");

        $this->assertDatabaseHas('justificaciones', [
            'id' => $justificacion->id,
            'estado' => 'aprobada',
            'valorado_por_id' => $gerente->id,
        ]);

        $this->assertDatabaseHas('asistencias', [
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'fecha' => '2026-12-04 00:00:00',
            'estado' => 'justificada',
        ]);
        $this->assertDatabaseHas('asistencias', [
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'fecha' => '2026-12-05 00:00:00',
            'estado' => 'justificada',
        ]);
    }

    public function test_instructor_and_owner_can_view_and_download_private_pdf_while_others_get_403(): void
    {
        [, $gerente, $aprendiz, $justificacion] = $this->setupScenario();
        $otroAprendiz = User::factory()->create(['role' => 'Aprendiz']);

        $this->actingAs($gerente)->get("/justificaciones/{$justificacion->id}/archivo/soporte")->assertOk();
        $this->actingAs($aprendiz)->get("/justificaciones/{$justificacion->id}/archivo/soporte?download=1")->assertOk();
        $this->actingAs($otroAprendiz)->get("/justificaciones/{$justificacion->id}/archivo/soporte")->assertForbidden();
    }

    public function test_unauthorized_roles_cannot_review_justifications(): void
    {
        [$ficha, , $aprendiz, $justificacion] = $this->setupScenario();

        foreach (['Admin', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get("/fichas/{$ficha->id}/justificaciones")->assertForbidden();
            $this->actingAs($user)->patch("/justificaciones/{$justificacion->id}/valorar", ['estado' => 'aprobada'])->assertForbidden();
        }
        $this->actingAs($aprendiz)->get("/fichas/{$ficha->id}/justificaciones")->assertForbidden();
    }
}

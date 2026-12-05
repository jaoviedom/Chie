<?php

namespace Tests\Feature;

use App\Models\Asistencia;
use App\Models\Ficha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReporteAsistenciaTest extends TestCase
{
    use RefreshDatabase;

    public function test_coordinador_can_view_report_with_counts_for_any_ficha(): void
    {
        $coordinador = User::factory()->create(['role' => 'Coordinador']);
        $gerente = User::factory()->create(['role' => 'Instructor']);
        $aprendiz = User::factory()->create(['name' => 'Aprendiz Reporte', 'role' => 'Aprendiz']);

        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);
        $ficha->aprendices()->attach($aprendiz->id);

        Asistencia::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'instructor_id' => $gerente->id,
            'fecha' => '2026-12-01',
            'hora_registro' => '2026-12-01 06:05:00',
            'estado' => 'a_tiempo',
        ]);
        Asistencia::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'instructor_id' => $gerente->id,
            'fecha' => '2026-12-02',
            'hora_registro' => '2026-12-02 06:25:00',
            'estado' => 'tarde',
        ]);
        Asistencia::create([
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'instructor_id' => $gerente->id,
            'fecha' => '2026-12-03',
            'hora_registro' => '2026-12-03 00:00:00',
            'estado' => 'justificada',
        ]);

        $this->actingAs($coordinador)
            ->get("/reportes?ficha_id={$ficha->id}")
            ->assertOk()
            ->assertSee('Aprendiz Reporte')
            ->assertSee('2026-12-01')
            ->assertSee('2026-12-02')
            ->assertSee('2026-12-03');

        $this->actingAs($coordinador)
            ->get("/reportes?ficha_id={$ficha->id}&desde=2026-12-02&hasta=2026-12-02")
            ->assertOk()
            ->assertSee('2026-12-02')
            ->assertDontSee('2026-12-01')
            ->assertDontSee('2026-12-03');
    }

    public function test_gerente_only_sees_own_ficha_and_unauthorized_roles_get_403(): void
    {
        $gerente1 = User::factory()->create(['role' => 'Instructor']);
        $gerente2 = User::factory()->create(['role' => 'Instructor']);

        $ficha1 = Ficha::create([
            'nombre' => 'Ficha 1',
            'numero_ficha' => '1001',
            'jornada' => 'Mañana',
            'ambiente' => '101',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente1->id,
        ]);
        $ficha2 = Ficha::create([
            'nombre' => 'Ficha 2',
            'numero_ficha' => '2002',
            'jornada' => 'Tarde',
            'ambiente' => '202',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente2->id,
        ]);

        $this->actingAs($gerente1)->get("/reportes?ficha_id={$ficha1->id}")->assertOk();
        $this->actingAs($gerente1)->get("/reportes?ficha_id={$ficha2->id}")->assertForbidden();

        foreach (['Admin', 'Aprendiz', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/reportes')->assertForbidden();
        }
    }
}

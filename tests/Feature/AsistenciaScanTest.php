<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsistenciaScanTest extends TestCase
{
    use RefreshDatabase;

    private function setupFichaAndUsers(): array
    {
        $gerente = User::factory()->create(['role' => 'Instructor']);
        $instructorActivo = User::factory()->create(['role' => 'Instructor']);
        $aprendiz = User::factory()->create(['role' => 'Aprendiz', 'qr_token' => 'token-valido-123']);

        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);

        $ficha->instructores()->attach($instructorActivo->id, ['activo' => true]);
        $ficha->aprendices()->attach($aprendiz->id);

        return [$ficha, $gerente, $instructorActivo, $aprendiz];
    }

    public function test_active_instructor_can_scan_linked_aprendiz_on_time(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 5, 7, 15, 0, 'America/Bogota'));

        [$ficha, , $instructorActivo, $aprendiz] = $this->setupFichaAndUsers();

        $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", [
                'qr_token' => 'token-valido-123',
                'hora_inicio' => '07:00',
            ])
            ->assertCreated()
            ->assertJsonPath('estado', 'a_tiempo')
            ->assertJsonPath('penitencia', null)
            ->assertJsonPath('duplicate', false);

        $this->assertDatabaseHas('asistencias', [
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'estado' => 'a_tiempo',
            'penitencia' => null,
        ]);

        Carbon::setTestNow();
    }

    public function test_scan_after_grace_period_marks_tarde_and_assigns_penitencia(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 5, 7, 16, 0, 'America/Bogota'));

        [$ficha, , $instructorActivo, $aprendiz] = $this->setupFichaAndUsers();

        $response = $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", [
                'qr_token' => 'token-valido-123',
                'hora_inicio' => '07:00',
            ])
            ->assertCreated()
            ->assertJsonPath('estado', 'tarde');

        $this->assertNotEmpty($response->json('penitencia'));
        $this->assertDatabaseHas('asistencias', [
            'ficha_id' => $ficha->id,
            'aprendiz_id' => $aprendiz->id,
            'estado' => 'tarde',
        ]);

        Carbon::setTestNow();
    }

    public function test_invalid_hora_inicio_format_returns_422(): void
    {
        [$ficha, , $instructorActivo] = $this->setupFichaAndUsers();

        $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", [
                'qr_token' => 'token-valido-123',
                'hora_inicio' => '25:99',
            ])
            ->assertUnprocessable();
    }

    public function test_scanning_same_aprendiz_twice_same_day_is_idempotent(): void
    {
        [$ficha, , $instructorActivo] = $this->setupFichaAndUsers();

        $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", ['qr_token' => 'token-valido-123'])
            ->assertCreated();

        $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", ['qr_token' => 'token-valido-123'])
            ->assertOk()
            ->assertJsonPath('duplicate', true);

        $this->assertDatabaseCount('asistencias', 1);
    }

    public function test_invalid_or_unlinked_qr_returns_422(): void
    {
        [$ficha, , $instructorActivo] = $this->setupFichaAndUsers();
        User::factory()->create(['role' => 'Aprendiz', 'qr_token' => 'otro-aprendiz']);

        $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", ['qr_token' => ''])
            ->assertUnprocessable();

        $this->actingAs($instructorActivo)
            ->postJson("/fichas/{$ficha->id}/asistencia/escanear", ['qr_token' => 'otro-aprendiz'])
            ->assertUnprocessable();
    }

    public function test_inactive_instructor_and_unauthorized_roles_receive_403(): void
    {
        [$ficha] = $this->setupFichaAndUsers();
        $inactivo = User::factory()->create(['role' => 'Instructor']);
        $ficha->instructores()->attach($inactivo->id, ['activo' => false]);

        $this->actingAs($inactivo)->get("/fichas/{$ficha->id}/asistencia")->assertForbidden();
        $this->actingAs($inactivo)->postJson("/fichas/{$ficha->id}/asistencia/escanear", ['qr_token' => 'token-valido-123'])->assertForbidden();

        foreach (['Admin', 'Aprendiz', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get("/fichas/{$ficha->id}/asistencia")->assertForbidden();
        }
    }
}

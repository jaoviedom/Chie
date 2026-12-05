<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsistenciaSyncTest extends TestCase
{
    use RefreshDatabase;

    private function setupFicha(): array
    {
        $gerente = User::factory()->create(['role' => 'Instructor']);
        $aprendiz1 = User::factory()->create(['role' => 'Aprendiz', 'qr_token' => 'qr-1']);
        $aprendiz2 = User::factory()->create(['role' => 'Aprendiz', 'qr_token' => 'qr-2']);

        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);
        $ficha->aprendices()->attach([$aprendiz1->id, $aprendiz2->id]);

        return [$ficha, $gerente, $aprendiz1, $aprendiz2];
    }

    public function test_instructor_can_sync_offline_batch_and_is_idempotent(): void
    {
        [$ficha, $gerente, $aprendiz1, $aprendiz2] = $this->setupFicha();

        $payload = [
            'registros' => [
                [
                    'client_uuid' => 'uuid-1',
                    'qr_token' => 'qr-1',
                    'scanned_at' => '2026-12-05T06:10:00-05:00',
                ],
                [
                    'client_uuid' => 'uuid-2',
                    'qr_token' => 'qr-2',
                    'scanned_at' => '2026-12-05T06:25:00-05:00',
                ],
                [
                    'client_uuid' => 'uuid-bad',
                    'qr_token' => 'qr-inexistente',
                    'scanned_at' => '2026-12-05T06:12:00-05:00',
                ],
            ],
        ];

        $this->actingAs($gerente)
            ->postJson("/fichas/{$ficha->id}/asistencia/sincronizar", $payload)
            ->assertOk()
            ->assertJson(['created' => 2, 'duplicates' => 0, 'errors' => 1]);

        $this->assertDatabaseHas('asistencias', [
            'aprendiz_id' => $aprendiz1->id,
            'estado' => 'a_tiempo',
            'client_uuid' => 'uuid-1',
        ]);
        $this->assertDatabaseHas('asistencias', [
            'aprendiz_id' => $aprendiz2->id,
            'estado' => 'tarde',
            'client_uuid' => 'uuid-2',
        ]);

        // Reenvío idempotente
        $this->actingAs($gerente)
            ->postJson("/fichas/{$ficha->id}/asistencia/sincronizar", $payload)
            ->assertOk()
            ->assertJson(['created' => 0, 'duplicates' => 2, 'errors' => 1]);

        $this->assertDatabaseCount('asistencias', 2);
    }

    public function test_sync_validation_and_authorization(): void
    {
        [$ficha, $gerente] = $this->setupFicha();

        $this->actingAs($gerente)
            ->postJson("/fichas/{$ficha->id}/asistencia/sincronizar", ['registros' => []])
            ->assertUnprocessable();

        foreach (['Admin', 'Aprendiz', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)
                ->postJson("/fichas/{$ficha->id}/asistencia/sincronizar", ['registros' => []])
                ->assertForbidden();
        }
    }
}

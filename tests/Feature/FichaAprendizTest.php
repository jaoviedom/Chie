<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FichaAprendizTest extends TestCase
{
    use RefreshDatabase;

    private function createFichaWithGerente(): array
    {
        $gerente = User::factory()->create(['role' => 'Instructor']);
        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);

        return [$ficha, $gerente];
    }

    public function test_assigned_gerente_and_admin_can_attach_aprendiz(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $aprendiz1 = User::factory()->create(['role' => 'Aprendiz']);
        $aprendiz2 = User::factory()->create(['role' => 'Aprendiz']);
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => $aprendiz1->id])
            ->assertRedirect("/fichas/{$ficha->id}/aprendices");

        $this->actingAs($admin)
            ->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => $aprendiz2->id])
            ->assertRedirect("/fichas/{$ficha->id}/aprendices");

        $this->assertDatabaseHas('ficha_aprendiz', ['ficha_id' => $ficha->id, 'aprendiz_id' => $aprendiz1->id]);
        $this->assertDatabaseHas('ficha_aprendiz', ['ficha_id' => $ficha->id, 'aprendiz_id' => $aprendiz2->id]);
    }

    public function test_attaching_same_aprendiz_twice_does_not_duplicate(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $aprendiz = User::factory()->create(['role' => 'Aprendiz']);

        $this->actingAs($gerente)->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => $aprendiz->id]);
        $this->actingAs($gerente)->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => $aprendiz->id]);

        $this->assertDatabaseCount('ficha_aprendiz', 1);
    }

    public function test_non_aprendiz_or_invalid_aprendiz_id_returns_422(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $instructor = User::factory()->create(['role' => 'Instructor']);

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => ''])
            ->assertSessionHasErrors('aprendiz_id');

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => 999999])
            ->assertSessionHasErrors('aprendiz_id');

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => $instructor->id])
            ->assertSessionHasErrors('aprendiz_id');
    }

    public function test_idor_and_unauthorized_roles_receive_403(): void
    {
        [$ficha] = $this->createFichaWithGerente();
        $otroGerente = User::factory()->create(['role' => 'Instructor']);
        $aprendiz = User::factory()->create(['role' => 'Aprendiz']);

        $this->get("/fichas/{$ficha->id}/aprendices")->assertRedirect('/login');

        foreach ([$otroGerente, $aprendiz, User::factory()->create(['role' => 'Coordinador']), User::factory()->create(['role' => 'Instructor'])] as $user) {
            $this->actingAs($user)->get("/fichas/{$ficha->id}/aprendices")->assertForbidden();
            $this->actingAs($user)->post("/fichas/{$ficha->id}/aprendices", ['aprendiz_id' => $aprendiz->id])->assertForbidden();
        }
    }
}

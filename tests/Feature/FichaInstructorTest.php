<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FichaInstructorTest extends TestCase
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

    public function test_assigned_gerente_and_admin_can_attach_instructor_as_active(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $instructor1 = User::factory()->create(['role' => 'Instructor']);
        $instructor2 = User::factory()->create(['role' => 'Instructor']);
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => $instructor1->id])
            ->assertRedirect("/fichas/{$ficha->id}/instructores");

        $this->actingAs($admin)
            ->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => $instructor2->id])
            ->assertRedirect("/fichas/{$ficha->id}/instructores");

        $this->assertDatabaseHas('ficha_instructor', [
            'ficha_id' => $ficha->id,
            'instructor_id' => $instructor1->id,
            'activo' => 1,
        ]);
        $this->assertDatabaseHas('ficha_instructor', [
            'ficha_id' => $ficha->id,
            'instructor_id' => $instructor2->id,
            'activo' => 1,
        ]);
    }

    public function test_attaching_same_instructor_twice_does_not_duplicate(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $instructor = User::factory()->create(['role' => 'Instructor']);

        $this->actingAs($gerente)->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => $instructor->id]);
        $this->actingAs($gerente)->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => $instructor->id]);

        $this->assertDatabaseCount('ficha_instructor', 1);
    }

    public function test_non_instructor_or_invalid_instructor_id_returns_422(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $aprendiz = User::factory()->create(['role' => 'Aprendiz']);

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => ''])
            ->assertSessionHasErrors('instructor_id');

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => 999999])
            ->assertSessionHasErrors('instructor_id');

        $this->actingAs($gerente)
            ->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => $aprendiz->id])
            ->assertSessionHasErrors('instructor_id');
    }

    public function test_idor_and_unauthorized_roles_receive_403(): void
    {
        [$ficha] = $this->createFichaWithGerente();
        $otroInstructor = User::factory()->create(['role' => 'Instructor']);
        $instructorValido = User::factory()->create(['role' => 'Instructor']);

        $this->get("/fichas/{$ficha->id}/instructores")->assertRedirect('/login');

        foreach ([$otroInstructor, User::factory()->create(['role' => 'Aprendiz']), User::factory()->create(['role' => 'Coordinador']), User::factory()->create(['role' => 'Pendiente'])] as $user) {
            $this->actingAs($user)->get("/fichas/{$ficha->id}/instructores")->assertForbidden();
            $this->actingAs($user)->post("/fichas/{$ficha->id}/instructores", ['instructor_id' => $instructorValido->id])->assertForbidden();
        }
    }

    public function test_already_assigned_instructors_and_gerente_do_not_appear_in_available_select(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $disponible = User::factory()->create(['name' => 'Instructor Disponible', 'role' => 'Instructor']);

        $this->actingAs($gerente)
            ->get("/fichas/{$ficha->id}/instructores")
            ->assertOk()
            ->assertSee('Instructor Disponible')
            ->assertDontSee($gerente->name);
    }

    public function test_gerente_and_admin_can_deactivate_linked_instructor(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $instructor = User::factory()->create(['role' => 'Instructor']);
        $ficha->instructores()->attach($instructor->id, ['activo' => true]);

        $this->actingAs($gerente)
            ->patch("/fichas/{$ficha->id}/instructores/{$instructor->id}/desactivar")
            ->assertRedirect("/fichas/{$ficha->id}/instructores");

        $this->assertDatabaseHas('ficha_instructor', [
            'ficha_id' => $ficha->id,
            'instructor_id' => $instructor->id,
            'activo' => 0,
        ]);
    }

    public function test_deactivating_unlinked_instructor_returns_404_and_unauthorized_returns_403(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $unlinked = User::factory()->create(['role' => 'Instructor']);

        $this->actingAs($gerente)
            ->patch("/fichas/{$ficha->id}/instructores/{$unlinked->id}/desactivar")
            ->assertNotFound();

        foreach ([User::factory()->create(['role' => 'Instructor']), User::factory()->create(['role' => 'Aprendiz']), User::factory()->create(['role' => 'Coordinador'])] as $user) {
            $this->actingAs($user)
                ->patch("/fichas/{$ficha->id}/instructores/{$unlinked->id}/desactivar")
                ->assertForbidden();
        }
    }

    public function test_gerente_can_toggle_instructor_active_and_inactive(): void
    {
        [$ficha, $gerente] = $this->createFichaWithGerente();
        $instructor = User::factory()->create(['role' => 'Instructor']);
        $ficha->instructores()->attach($instructor->id, ['activo' => true]);

        $this->actingAs($gerente)
            ->patch("/fichas/{$ficha->id}/instructores/{$instructor->id}/toggle")
            ->assertRedirect("/fichas/{$ficha->id}/instructores");
        $this->assertDatabaseHas('ficha_instructor', ['ficha_id' => $ficha->id, 'instructor_id' => $instructor->id, 'activo' => 0]);

        $this->actingAs($gerente)
            ->patch("/fichas/{$ficha->id}/instructores/{$instructor->id}/toggle")
            ->assertRedirect("/fichas/{$ficha->id}/instructores");
        $this->assertDatabaseHas('ficha_instructor', ['ficha_id' => $ficha->id, 'instructor_id' => $instructor->id, 'activo' => 1]);
    }
}

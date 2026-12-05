<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FichaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_valid_ficha(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $gerente = User::factory()->create(['role' => 'Instructor gerente de ficha']);

        $response = $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Análisis y Desarrollo de Software',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => 'Ambiente 304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);

        $response->assertRedirect('/fichas');
        $this->assertDatabaseHas('fichas', [
            'numero_ficha' => '2758491',
            'nombre' => 'Análisis y Desarrollo de Software',
            'jornada' => 'Mañana',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);
    }

    public function test_required_fields_cannot_be_empty(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($admin)->post('/fichas', [
            'nombre' => '   ',
            'numero_ficha' => '',
            'jornada' => '',
            'ambiente' => '',
            'periodo_gracia_minutos' => '',
            'instructor_gerente_id' => '',
        ]);

        $response->assertSessionHasErrors([
            'nombre',
            'numero_ficha',
            'jornada',
            'ambiente',
            'periodo_gracia_minutos',
            'instructor_gerente_id',
        ]);
    }

    public function test_periodo_gracia_boundaries_and_format(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $gerente = User::factory()->create(['role' => 'Instructor gerente de ficha']);

        // Below (-1)
        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Curso A',
            'numero_ficha' => '1001',
            'jornada' => 'Mañana',
            'ambiente' => 'Amb 1',
            'periodo_gracia_minutos' => -1,
            'instructor_gerente_id' => $gerente->id,
        ])->assertSessionHasErrors('periodo_gracia_minutos');

        // Above (121)
        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Curso B',
            'numero_ficha' => '1002',
            'jornada' => 'Tarde',
            'ambiente' => 'Amb 2',
            'periodo_gracia_minutos' => 121,
            'instructor_gerente_id' => $gerente->id,
        ])->assertSessionHasErrors('periodo_gracia_minutos');

        // Non-numeric
        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Curso C',
            'numero_ficha' => '1003',
            'jornada' => 'Noche',
            'ambiente' => 'Amb 3',
            'periodo_gracia_minutos' => 'quince',
            'instructor_gerente_id' => $gerente->id,
        ])->assertSessionHasErrors('periodo_gracia_minutos');

        // At boundaries (0 and 120)
        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Curso Min',
            'numero_ficha' => '1004',
            'jornada' => 'Mañana',
            'ambiente' => 'Amb 4',
            'periodo_gracia_minutos' => 0,
            'instructor_gerente_id' => $gerente->id,
        ])->assertRedirect('/fichas');

        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Curso Max',
            'numero_ficha' => '1005',
            'jornada' => 'Fin de semana',
            'ambiente' => 'Amb 5',
            'periodo_gracia_minutos' => 120,
            'instructor_gerente_id' => $gerente->id,
        ])->assertRedirect('/fichas');
    }

    public function test_duplicate_numero_ficha_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $gerente = User::factory()->create(['role' => 'Instructor gerente de ficha']);

        Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);

        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'Otro Curso',
            'numero_ficha' => '2758491',
            'jornada' => 'Tarde',
            'ambiente' => '305',
            'periodo_gracia_minutos' => 10,
            'instructor_gerente_id' => $gerente->id,
        ])->assertSessionHasErrors('numero_ficha');
    }

    public function test_nonexistent_instructor_gerente_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post('/fichas', [
            'nombre' => 'ADSO',
            'numero_ficha' => '2758492',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => 999999,
        ])->assertSessionHasErrors('instructor_gerente_id');
    }

    public function test_unauthorized_roles_cannot_access_ficha_creation(): void
    {
        $this->get('/fichas/create')->assertRedirect('/login');

        foreach (['Coordinador', 'Aprendiz', 'Instructor', 'Instructor gerente de ficha'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            if ($role !== 'Instructor') {
                $this->actingAs($user)->get('/fichas')->assertForbidden();
            } else {
                $this->actingAs($user)->get('/fichas')->assertOk();
            }
            $this->actingAs($user)->get('/fichas/create')->assertForbidden();
            $this->actingAs($user)->post('/fichas', [])->assertForbidden();
        }
    }

    public function test_admin_can_list_fichas(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $gerente = User::factory()->create(['role' => 'Instructor gerente de ficha']);

        Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);

        $this->actingAs($admin)
            ->get('/fichas')
            ->assertOk()
            ->assertSee('2758491')
            ->assertSee('ADSO');
    }

    public function test_admin_can_update_ficha_keeping_same_numero_ficha(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $gerente1 = User::factory()->create(['role' => 'Instructor']);
        $gerente2 = User::factory()->create(['role' => 'Instructor']);

        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente1->id,
        ]);

        $this->actingAs($admin)->get("/fichas/{$ficha->id}/edit")->assertOk();

        $this->actingAs($admin)->put("/fichas/{$ficha->id}", [
            'nombre' => 'ADSO Actualizado',
            'numero_ficha' => '2758491',
            'jornada' => 'Noche',
            'ambiente' => '501',
            'periodo_gracia_minutos' => 20,
            'instructor_gerente_id' => $gerente2->id,
        ])->assertRedirect('/fichas');

        $this->assertDatabaseHas('fichas', [
            'id' => $ficha->id,
            'nombre' => 'ADSO Actualizado',
            'jornada' => 'Noche',
            'ambiente' => '501',
            'periodo_gracia_minutos' => 20,
            'instructor_gerente_id' => $gerente2->id,
        ]);
    }

    public function test_update_ficha_rejects_duplicate_numero_ficha_and_unauthorized_roles(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $gerente = User::factory()->create(['role' => 'Instructor']);

        $ficha1 = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '1111',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);

        $ficha2 = Ficha::create([
            'nombre' => 'Redes',
            'numero_ficha' => '2222',
            'jornada' => 'Tarde',
            'ambiente' => '201',
            'periodo_gracia_minutos' => 10,
            'instructor_gerente_id' => $gerente->id,
        ]);

        $this->actingAs($admin)->put("/fichas/{$ficha2->id}", [
            'nombre' => 'Redes',
            'numero_ficha' => '1111',
            'jornada' => 'Tarde',
            'ambiente' => '201',
            'periodo_gracia_minutos' => 10,
            'instructor_gerente_id' => $gerente->id,
        ])->assertSessionHasErrors('numero_ficha');

        $this->actingAs($admin)->put("/fichas/{$ficha2->id}", [
            'nombre' => 'Redes',
            'numero_ficha' => '2222',
            'jornada' => 'Madrugada',
            'ambiente' => '201',
            'periodo_gracia_minutos' => -1,
            'instructor_gerente_id' => 999999,
        ])->assertSessionHasErrors(['jornada', 'periodo_gracia_minutos', 'instructor_gerente_id']);

        $this->actingAs($admin)->put("/fichas/{$ficha2->id}", [
            'nombre' => 'Redes',
            'numero_ficha' => '2222',
            'jornada' => 'Tarde',
            'ambiente' => '201',
            'periodo_gracia_minutos' => 121,
            'instructor_gerente_id' => $gerente->id,
        ])->assertSessionHasErrors('periodo_gracia_minutos');

        foreach (['Coordinador', 'Aprendiz', 'Instructor', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get("/fichas/{$ficha1->id}/edit")->assertForbidden();
            $this->actingAs($user)->put("/fichas/{$ficha1->id}", [])->assertForbidden();
        }
    }
}

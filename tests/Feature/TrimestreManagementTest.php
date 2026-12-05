<?php

namespace Tests\Feature;

use App\Models\Trimestre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrimestreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_non_overlapping_trimestre(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post('/trimestres', [
            'nombre' => '2026 - Trimestre 1',
            'fecha_inicio' => '2026-01-20',
            'fecha_fin' => '2026-04-10',
        ])->assertRedirect('/trimestres');

        $this->assertDatabaseHas('trimestres', ['nombre' => '2026 - Trimestre 1']);
    }

    public function test_overlapping_or_invalid_dates_return_422(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        Trimestre::create([
            'nombre' => '2026 - Trimestre 1',
            'fecha_inicio' => '2026-01-20',
            'fecha_fin' => '2026-04-10',
        ]);

        $this->actingAs($admin)->post('/trimestres', [
            'nombre' => 'Traslapado',
            'fecha_inicio' => '2026-04-01',
            'fecha_fin' => '2026-06-20',
        ])->assertSessionHasErrors('fecha_inicio');

        $this->actingAs($admin)->post('/trimestres', [
            'nombre' => 'Invertido',
            'fecha_inicio' => '2026-05-10',
            'fecha_fin' => '2026-05-01',
        ])->assertSessionHasErrors('fecha_fin');
    }

    public function test_non_admin_roles_receive_403(): void
    {
        foreach (['Instructor', 'Aprendiz', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/trimestres')->assertForbidden();
            $this->actingAs($user)->post('/trimestres', [])->assertForbidden();
        }
    }

    public function test_admin_can_update_trimestre_and_overlap_with_other_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $t1 = Trimestre::create(['nombre' => 'T1', 'fecha_inicio' => '2026-01-20', 'fecha_fin' => '2026-04-10']);
        $t2 = Trimestre::create(['nombre' => 'T2', 'fecha_inicio' => '2026-04-15', 'fecha_fin' => '2026-07-05']);

        $this->actingAs($admin)->get("/trimestres/{$t1->id}/edit")->assertOk();
        $this->actingAs($admin)->put("/trimestres/{$t1->id}", [
            'nombre' => 'T1 Editado',
            'fecha_inicio' => '2026-01-20',
            'fecha_fin' => '2026-04-12',
        ])->assertRedirect('/trimestres');

        $this->assertDatabaseHas('trimestres', ['id' => $t1->id, 'nombre' => 'T1 Editado']);

        $this->actingAs($admin)->put("/trimestres/{$t2->id}", [
            'nombre' => 'T2',
            'fecha_inicio' => '2026-04-10',
            'fecha_fin' => '2026-07-05',
        ])->assertSessionHasErrors('fecha_inicio');
    }
}

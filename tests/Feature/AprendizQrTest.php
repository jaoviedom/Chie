<?php

namespace Tests\Feature;

use App\Models\Ficha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AprendizQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_aprendiz_can_view_personal_qr_and_token_is_generated_once(): void
    {
        $aprendiz = User::factory()->create([
            'name' => 'Camila Rojas',
            'documento' => '1024558912',
            'role' => 'Aprendiz',
            'qr_token' => null,
        ]);

        $gerente = User::factory()->create(['role' => 'Instructor']);
        $ficha = Ficha::create([
            'nombre' => 'ADSO',
            'numero_ficha' => '2758491',
            'jornada' => 'Mañana',
            'ambiente' => '304',
            'periodo_gracia_minutos' => 15,
            'instructor_gerente_id' => $gerente->id,
        ]);
        $ficha->aprendices()->attach($aprendiz->id);

        $this->actingAs($aprendiz)
            ->get('/mi-qr')
            ->assertOk()
            ->assertSee('Camila Rojas')
            ->assertSee('1024558912')
            ->assertSee('2758491');

        $aprendiz->refresh();
        $this->assertNotNull($aprendiz->qr_token);
        $firstToken = $aprendiz->qr_token;

        $this->actingAs($aprendiz)->get('/mi-qr')->assertOk();
        $aprendiz->refresh();
        $this->assertSame($firstToken, $aprendiz->qr_token);
    }

    public function test_non_aprendiz_roles_and_guests_cannot_access_mi_qr(): void
    {
        $this->get('/mi-qr')->assertRedirect('/login');

        foreach (['Admin', 'Instructor', 'Coordinador', 'Pendiente'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/mi-qr')->assertForbidden();
        }
    }
}

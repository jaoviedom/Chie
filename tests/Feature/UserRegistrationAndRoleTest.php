<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRegistrationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_gets_pendiente_role_even_if_role_is_sent(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nuevo Usuario',
            'email' => 'nuevo@sena.edu.co',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
            'role' => 'Admin',
        ]);

        $response->assertRedirect('/pendiente');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'nuevo@sena.edu.co',
            'role' => 'Pendiente',
        ]);
    }

    public function test_registration_validation_boundaries(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->post('/register', [
            'name' => 'Test',
            'email' => 'no-email',
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_admin_can_assign_valid_role_to_user(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $user = User::factory()->create(['role' => 'Pendiente']);

        $this->actingAs($admin)
            ->patch("/usuarios/{$user->id}/rol", ['role' => 'Instructor'])
            ->assertRedirect('/usuarios');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Instructor',
        ]);
    }

    public function test_aprendices_are_excluded_from_user_role_list(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        User::factory()->create(['name' => 'Aprendiz Oculto', 'role' => 'Aprendiz']);
        User::factory()->create(['name' => 'Usuario Pendiente Visible', 'role' => 'Pendiente']);

        $this->actingAs($admin)
            ->get('/usuarios')
            ->assertOk()
            ->assertSee('Usuario Pendiente Visible')
            ->assertDontSee('Aprendiz Oculto');
    }

    public function test_admin_cannot_assign_invalid_role(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $user = User::factory()->create(['role' => 'Pendiente']);

        $this->actingAs($admin)
            ->patch("/usuarios/{$user->id}/rol", ['role' => 'SuperAdmin'])
            ->assertSessionHasErrors('role');
    }

    public function test_non_admin_cannot_access_user_role_management(): void
    {
        $target = User::factory()->create(['role' => 'Pendiente']);

        $this->get('/usuarios')->assertRedirect('/login');

        foreach (['Pendiente', 'Aprendiz', 'Instructor', 'Coordinador'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/usuarios')->assertForbidden();
            $this->actingAs($user)->patch("/usuarios/{$target->id}/rol", ['role' => 'Admin'])->assertForbidden();
        }
    }
}

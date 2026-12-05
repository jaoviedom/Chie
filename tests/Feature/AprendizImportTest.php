<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AprendizImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_import_aprendices_from_valid_csv_and_semicolon_txt(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $csv = "nombre,documento,email\nJuan Perez,1001234567,juan@sena.edu.co\nMaria Lopez;1007654321;maria@sena.edu.co\n";
        $file = UploadedFile::fake()->createWithContent('aprendices.csv', $csv);

        $response = $this->actingAs($admin)->post('/aprendices/importar', [
            'archivo' => $file,
        ]);

        $response->assertRedirect('/aprendices/importar');
        $response->assertSessionHas('import_summary', function ($summary) {
            return $summary['created'] === 2 && $summary['skipped'] === 0 && $summary['errors'] === 0;
        });

        $this->assertDatabaseHas('users', [
            'name' => 'Juan Perez',
            'documento' => '1001234567',
            'email' => 'juan@sena.edu.co',
            'role' => 'Aprendiz',
        ]);

        $maria = User::where('email', 'maria@sena.edu.co')->first();
        $this->assertNotNull($maria);
        $this->assertTrue(Hash::check('1007654321', $maria->password));
    }

    public function test_missing_or_invalid_file_format_returns_422(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post('/aprendices/importar', [])
            ->assertSessionHasErrors('archivo');

        $pdf = UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf');
        $this->actingAs($admin)->post('/aprendices/importar', ['archivo' => $pdf])
            ->assertSessionHasErrors('archivo');
    }

    public function test_duplicate_and_invalid_rows_are_skipped_without_failing_valid_rows(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        User::factory()->create([
            'email' => 'existente@sena.edu.co',
            'documento' => '9999999',
            'role' => 'Aprendiz',
        ]);

        $csv = implode("\n", [
            'nombre,documento,email',
            'Valido Uno,1111111,valido1@sena.edu.co',
            'Duplicado Email,2222222,existente@sena.edu.co',
            'Duplicado Doc,9999999,otro@sena.edu.co',
            'Email Malo,3333333,no-es-correo',
            'Incompleto,4444444',
        ]);

        $file = UploadedFile::fake()->createWithContent('mixto.csv', $csv);

        $response = $this->actingAs($admin)->post('/aprendices/importar', ['archivo' => $file]);

        $response->assertRedirect('/aprendices/importar');
        $response->assertSessionHas('import_summary', function ($summary) {
            return $summary['created'] === 1 && $summary['skipped'] === 2 && $summary['errors'] === 2;
        });

        $this->assertDatabaseHas('users', ['email' => 'valido1@sena.edu.co']);
        $this->assertDatabaseMissing('users', ['documento' => '3333333']);
    }

    public function test_empty_file_is_handled_gracefully(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $file = UploadedFile::fake()->createWithContent('vacio.csv', "nombre,documento,email\n");

        $this->actingAs($admin)->post('/aprendices/importar', ['archivo' => $file])
            ->assertRedirect('/aprendices/importar')
            ->assertSessionHas('import_summary', function ($summary) {
                return $summary['created'] === 0 && $summary['skipped'] === 0 && $summary['errors'] === 0;
            });
    }

    public function test_unauthorized_roles_cannot_access_import(): void
    {
        $this->get('/aprendices/importar')->assertRedirect('/login');

        foreach (['Coordinador', 'Aprendiz', 'Instructor', 'Instructor gerente de ficha'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/aprendices/importar')->assertForbidden();
            $this->actingAs($user)->post('/aprendices/importar', [])->assertForbidden();
        }
    }
}

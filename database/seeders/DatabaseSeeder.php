<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sena.edu.co'],
            [
                'name' => 'Administrador SENA',
                'password' => Hash::make('password'),
                'role' => 'Admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'gerente1@sena.edu.co'],
            [
                'name' => 'Carlos Mendoza (Instructor)',
                'password' => Hash::make('password'),
                'role' => 'Instructor',
            ]
        );

        User::firstOrCreate(
            ['email' => 'gerente2@sena.edu.co'],
            [
                'name' => 'Laura Gómez (Instructor)',
                'password' => Hash::make('password'),
                'role' => 'Instructor',
            ]
        );

        for ($i = 1; $i <= 20; $i++) {
            $documento = '10000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            User::firstOrCreate(
                ['email' => "aprendiz{$i}@sena.edu.co"],
                [
                    'name' => "Aprendiz Prueba {$i}",
                    'documento' => $documento,
                    'password' => Hash::make($documento),
                    'role' => 'Aprendiz',
                ]
            );
        }
    }
}

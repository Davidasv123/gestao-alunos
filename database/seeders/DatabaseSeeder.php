<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Curso;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@exemplo.pt',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Utilizador',
            'email' => 'user@exemplo.pt',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        foreach (['Engenharia Informática', 'Gestão', 'Design', 'Enfermagem'] as $nome) {
            Curso::create(['nome' => $nome]);
        }

        Aluno::factory(30)->create();
    }
}
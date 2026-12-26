<?php

namespace Database\Factories;

use App\Models\Aluno;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Aluno>
 */
class AlunoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome_completo' => fake()->name(),
            'data_nascimento' => fake()->dateTimeBetween('-30 years', '-17 years')->format('Y-m-d'),
            'email' => fake()->unique()->userName() . '@exemplo.pt',
            'telefone' => fake()->numerify('9########'),
            'numero_matricula' => fake()->unique()->numerify('2026####'),
            'curso_id' => \App\Models\Curso::inRandomOrder()->value('id'),
        ];
    }
}

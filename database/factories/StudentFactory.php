<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Student;
use App\Models\StudentCategories;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Estudante (tabela students). Por padrão, aprovado e sem empréstimos.
 *
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            // a validação 'alpha' do cadastro não aceita espaços nem acentos
            'first_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
            'last_name' => fake()->regexify('[A-Z][a-z]{4,8}'),
            'approved' => 1,
            'rejected' => 0,
            'category' => StudentCategories::factory(),
            'roll_num' => (string) fake()->unique()->numberBetween(1000, 9999),
            'branch' => Branch::factory(),
            'year' => 2024,
            'books_issued' => 0,
            'email_id' => fake()->unique()->safeEmail(),
        ];
    }

    /**
     * Aguardando aprovação do bibliotecário.
     */
    public function pending(): static
    {
        return $this->state(['approved' => 0, 'rejected' => 0]);
    }

    public function rejected(): static
    {
        return $this->state(['approved' => 0, 'rejected' => 1]);
    }
}

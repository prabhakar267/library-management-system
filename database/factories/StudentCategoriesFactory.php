<?php

namespace Database\Factories;

use App\Models\StudentCategories;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Categoria de estudante (tabela student_categories).
 * max_allowed é o limite de empréstimos simultâneos.
 *
 * @extends Factory<StudentCategories>
 */
class StudentCategoriesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => fake()->unique()->word(),
            'max_allowed' => 3,
        ];
    }
}

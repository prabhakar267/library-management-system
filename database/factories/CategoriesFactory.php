<?php

namespace Database\Factories;

use App\Models\Categories;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Categoria de livro (tabela book_categories).
 *
 * @extends Factory<Categories>
 */
class CategoriesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => fake()->unique()->word(),
        ];
    }
}

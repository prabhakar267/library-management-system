<?php

namespace Database\Factories;

use App\Models\Books;
use App\Models\Categories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Título do acervo (tabela books). Os exemplares ficam em book_issue
 * (ver IssueFactory).
 *
 * @extends Factory<Books>
 */
class BooksFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'description' => fake()->sentence(),
            'category_id' => Categories::factory(),
            'added_by' => User::factory(),
        ];
    }
}

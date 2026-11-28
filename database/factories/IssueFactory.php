<?php

namespace Database\Factories;

use App\Models\Books;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Exemplar de um livro (tabela book_issue). Apesar do nome, não é um
 * empréstimo: o empréstimo é o Logs (book_issue_log).
 *
 * @extends Factory<Issue>
 */
class IssueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Books::factory(),
            'available_status' => 1,
            'added_by' => User::factory(),
        ];
    }

    /**
     * Exemplar emprestado (sem o registro em book_issue_log; para um
     * empréstimo completo, use LogsFactory).
     */
    public function unavailable(): static
    {
        return $this->state(['available_status' => 0]);
    }
}

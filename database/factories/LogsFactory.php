<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\Logs;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Registro de empréstimo (tabela book_issue_log).
 *
 * Só cria o registro. Para reproduzir o efeito completo do
 * LogController@store, o exemplar deve estar indisponível e o
 * books_issued do estudante incrementado (ver o seeder).
 *
 * issued_at e return_time são strings com timestamp Unix;
 * return_time '0' significa "não devolvido".
 *
 * @extends Factory<Logs>
 */
class LogsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_issue_id' => Issue::factory()->unavailable(),
            'student_id' => Student::factory(),
            'issue_by' => User::factory(),
            'issued_at' => (string) time(),
            'return_time' => '0',
        ];
    }
}

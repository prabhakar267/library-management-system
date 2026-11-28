<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Dados fictícios de demonstração, os mesmos do ambiente do legado.
 *
 * Os dados vêm de legacy/seed/data.php (fonte única), para a demo lado a
 * lado mostrar telas idênticas nas duas versões. A inserção reproduz o
 * legacy/seed/seed.php, mas sem a parte idempotente: este seeder é feito
 * para um banco recém-migrado.
 *
 *     sail artisan migrate:fresh --seed
 *
 * As credenciais são fictícias, só para uso local.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require base_path('legacy/seed/data.php');
        $now = now();
        $timestamps = ['created_at' => $now, 'updated_at' => $now];

        DB::transaction(function () use ($data, $timestamps) {

            // Usuário bibliotecário
            $userId = DB::table('users')->insertGetId([
                'name' => $data['user']['name'],
                'username' => $data['user']['username'],
                'password' => Hash::make($data['user']['password']),
                'verification_status' => 0,
            ] + $timestamps);

            // Dados de referência (sem tela de cadastro no sistema)
            foreach (['branches', 'book_categories', 'student_categories'] as $table) {
                foreach ($data[$table] as $row) {
                    DB::table($table)->insert($row + $timestamps);
                }
            }

            // Livros: 'copies' vira N exemplares em book_issue
            foreach ($data['books'] as $book) {
                $copies = $book['copies'];
                unset($book['copies']);

                DB::table('books')->insert($book + ['added_by' => $userId] + $timestamps);

                for ($i = 0; $i < $copies; $i++) {
                    DB::table('book_issue')->insert([
                        'book_id' => $book['book_id'],
                        'available_status' => 1,
                        'added_by' => $userId,
                    ] + $timestamps);
                }
            }

            // Estudantes: status approved | pending | rejected
            foreach ($data['students'] as $student) {
                $status = $student['status'];
                unset($student['status']);

                DB::table('students')->insert($student + [
                    'approved' => $status === 'approved' ? 1 : 0,
                    'rejected' => $status === 'rejected' ? 1 : 0,
                    'books_issued' => 0,
                ] + $timestamps);
            }

            // Empréstimos em andamento: mesmo efeito do LogController@store
            // (log + exemplar indisponível + contador do estudante).
            foreach ($data['loans'] as $loan) {
                $issueId = DB::table('book_issue')
                    ->where('book_id', $loan['book_id'])
                    ->where('available_status', 1)
                    ->orderBy('issue_id')
                    ->value('issue_id');

                DB::table('book_issue_log')->insert([
                    'book_issue_id' => $issueId,
                    'student_id' => $loan['student_id'],
                    'issue_by' => $userId,
                    'issued_at' => (string) (time() - $loan['days_ago'] * 86400),
                    'return_time' => '0',
                ] + $timestamps);

                DB::table('book_issue')->where('issue_id', $issueId)->update(['available_status' => 0]);
                DB::table('students')->where('student_id', $loan['student_id'])->increment('books_issued');
            }
        });
    }
}

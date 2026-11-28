<?php

// Executar exclusivamente no ambiente local de demonstracao.
// Roda dentro do conteiner do legado (o entrypoint chama a cada subida).
//
// Idempotente: cada grupo de dados so e inserido se ainda nao existir,
// entao rodar de novo nao duplica nada nem sobrescreve o que foi feito
// pela interface.

$root = '/var/www/html';

require $root . '/bootstrap/autoload.php';
$app = require $root . '/bootstrap/start.php';

$data = require __DIR__ . '/data.php';
$now  = date('Y-m-d H:i:s');

function seed_log($message)
{
    echo '[seed] ' . $message . "\n";
}

function with_timestamps(array $row, $now)
{
    $row['created_at'] = $now;
    $row['updated_at'] = $now;
    return $row;
}

DB::transaction(function () use ($data, $now) {

    // Usuario bibliotecario
    $user = $data['user'];
    $userId = DB::table('users')->where('username', $user['username'])->pluck('id');

    if ($userId) {
        seed_log('Usuario ' . $user['username'] . ' ja existe.');
    } else {
        $userId = DB::table('users')->insertGetId(with_timestamps(array(
            'name'                => $user['name'],
            'username'            => $user['username'],
            'password'            => Hash::make($user['password']),
            'verification_status' => 0,
            // NOT NULL sem default na migration original
            'remember_token'      => '',
        ), $now));
        seed_log('Usuario ' . $user['username'] . ' criado.');
    }

    // Dados de referencia (sem tela de cadastro no legado)
    foreach (array('branches', 'book_categories', 'student_categories') as $table) {
        if (DB::table($table)->count() > 0) {
            seed_log("Tabela $table ja tem dados.");
            continue;
        }
        foreach ($data[$table] as $row) {
            DB::table($table)->insert(with_timestamps($row, $now));
        }
        seed_log("Tabela $table: " . count($data[$table]) . ' registros.');
    }

    // Dados de exemplo: so se o acervo e os estudantes estiverem vazios,
    // para nao misturar com o que foi cadastrado pela interface.
    if (DB::table('books')->count() > 0 || DB::table('students')->count() > 0) {
        seed_log('Livros ou estudantes ja existem; dados de exemplo ignorados.');
        return;
    }

    $copies = 0;
    foreach ($data['books'] as $book) {
        $count = $book['copies'];
        unset($book['copies']);
        $book['added_by'] = $userId;
        DB::table('books')->insert(with_timestamps($book, $now));

        for ($i = 0; $i < $count; $i++) {
            DB::table('book_issue')->insert(with_timestamps(array(
                'book_id'          => $book['book_id'],
                'available_status' => 1,
                'added_by'         => $userId,
            ), $now));
        }
        $copies += $count;
    }
    seed_log('Livros: ' . count($data['books']) . " titulos, $copies exemplares.");

    foreach ($data['students'] as $student) {
        $status = $student['status'];
        unset($student['status']);
        $student['approved']     = $status === 'approved' ? 1 : 0;
        $student['rejected']     = $status === 'rejected' ? 1 : 0;
        $student['books_issued'] = 0;
        DB::table('students')->insert(with_timestamps($student, $now));
    }
    seed_log('Estudantes: ' . count($data['students']) . '.');

    // Emprestimos: mesmo efeito do LogController@store
    // (log + exemplar indisponivel + contador do estudante).
    foreach ($data['loans'] as $loan) {
        $issueId = DB::table('book_issue')
            ->where('book_id', $loan['book_id'])
            ->where('available_status', 1)
            ->orderBy('issue_id')
            ->pluck('issue_id');

        DB::table('book_issue_log')->insert(with_timestamps(array(
            'book_issue_id' => $issueId,
            'student_id'    => $loan['student_id'],
            'issue_by'      => $userId,
            'issued_at'     => (string) (time() - $loan['days_ago'] * 86400),
            'return_time'   => '0',
        ), $now));

        DB::table('book_issue')->where('issue_id', $issueId)->update(array('available_status' => 0));
        DB::table('students')->where('student_id', $loan['student_id'])->increment('books_issued');
    }
    seed_log('Emprestimos em andamento: ' . count($data['loans']) . '.');
});

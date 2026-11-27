<?php

// Dados ficticios de demonstracao, usados tanto pelo legado quanto pelo
// seeder da versao atualizada, para que a demo lado a lado mostre telas
// identicas. Ao alterar algo aqui, altere tambem o seeder da versao nova.
//
// Sintaxe compativel com PHP 5.6 (o legado roda nessa versao).

return array(

    'user' => array(
        'name'     => 'Bibliotecario de Teste',
        'username' => 'bibliotecario',
        'password' => 'DemoBiblioteca123',
    ),

    // Cursos (tabela branches). O legado nao tem tela para cadastra-los.
    'branches' => array(
        array('id' => 1, 'branch' => 'ADS'),
        array('id' => 2, 'branch' => 'CC'),
        array('id' => 3, 'branch' => 'EC'),
        array('id' => 4, 'branch' => 'SI'),
    ),

    // Categorias de livro (tabela book_categories).
    'book_categories' => array(
        array('id' => 1, 'category' => 'Literatura Brasileira'),
        array('id' => 2, 'category' => 'Computacao'),
        array('id' => 3, 'category' => 'Matematica'),
        array('id' => 4, 'category' => 'Engenharia de Software'),
    ),

    // Categorias de estudante (tabela student_categories).
    // max_allowed: limite de emprestimos simultaneos.
    'student_categories' => array(
        array('cat_id' => 1, 'category' => 'Graduacao',      'max_allowed' => 3),
        array('cat_id' => 2, 'category' => 'Pos-graduacao',  'max_allowed' => 5),
        array('cat_id' => 3, 'category' => 'Docente',        'max_allowed' => 10),
    ),

    // Livros. 'copies' vira N linhas em book_issue (exemplares).
    'books' => array(
        array('book_id' => 1, 'title' => 'Dom Casmurro', 'author' => 'Machado de Assis',
              'description' => 'Romance narrado por Bento Santiago.', 'category_id' => 1, 'copies' => 3),
        array('book_id' => 2, 'title' => 'Memorias Postumas de Bras Cubas', 'author' => 'Machado de Assis',
              'description' => 'Memorias escritas por um defunto autor.', 'category_id' => 1, 'copies' => 2),
        array('book_id' => 3, 'title' => 'Refatoracao', 'author' => 'Martin Fowler',
              'description' => 'Aperfeicoando o design de codigo existente.', 'category_id' => 4, 'copies' => 2),
        array('book_id' => 4, 'title' => 'Codigo Limpo', 'author' => 'Robert C. Martin',
              'description' => 'Habilidades praticas do Agile Software.', 'category_id' => 4, 'copies' => 2),
        array('book_id' => 5, 'title' => 'Trabalho Eficaz com Codigo Legado', 'author' => 'Michael Feathers',
              'description' => 'Estrategias para testar e modificar codigo legado.', 'category_id' => 4, 'copies' => 1),
        array('book_id' => 6, 'title' => 'Estruturas de Dados e Algoritmos', 'author' => 'Nivio Ziviani',
              'description' => 'Projeto de algoritmos com implementacoes.', 'category_id' => 2, 'copies' => 2),
        array('book_id' => 7, 'title' => 'Calculo Volume 1', 'author' => 'James Stewart',
              'description' => 'Limites, derivadas e integrais.', 'category_id' => 3, 'copies' => 4),
    ),

    // Estudantes. status: approved | pending | rejected
    // Nomes so com letras: a validacao 'alpha' do cadastro nao aceita espacos.
    'students' => array(
        array('student_id' => 1, 'first_name' => 'Ana',     'last_name' => 'Souza',    'status' => 'approved',
              'category' => 1, 'roll_num' => '1001', 'branch' => 1, 'year' => 2024, 'email_id' => 'ana.souza@example.com'),
        array('student_id' => 2, 'first_name' => 'Bruno',   'last_name' => 'Lima',     'status' => 'approved',
              'category' => 2, 'roll_num' => '1002', 'branch' => 2, 'year' => 2023, 'email_id' => 'bruno.lima@example.com'),
        array('student_id' => 3, 'first_name' => 'Carla',   'last_name' => 'Mendes',   'status' => 'approved',
              'category' => 1, 'roll_num' => '1003', 'branch' => 4, 'year' => 2025, 'email_id' => 'carla.mendes@example.com'),
        array('student_id' => 4, 'first_name' => 'Daniel',  'last_name' => 'Rocha',    'status' => 'pending',
              'category' => 1, 'roll_num' => '1004', 'branch' => 3, 'year' => 2025, 'email_id' => 'daniel.rocha@example.com'),
        array('student_id' => 5, 'first_name' => 'Elisa',   'last_name' => 'Ferreira', 'status' => 'pending',
              'category' => 2, 'roll_num' => '1005', 'branch' => 2, 'year' => 2024, 'email_id' => 'elisa.ferreira@example.com'),
        array('student_id' => 6, 'first_name' => 'Fabio',   'last_name' => 'Alves',    'status' => 'rejected',
              'category' => 1, 'roll_num' => '1006', 'branch' => 1, 'year' => 2022, 'email_id' => 'fabio.alves@example.com'),
    ),

    // Emprestimos em andamento: um exemplar do livro book_id para o student_id,
    // emprestado ha 'days_ago' dias. Deixa a tela "Currently Issued" com dados
    // e torna visivel o bug da data de devolucao (sempre 15-Jan).
    'loans' => array(
        array('book_id' => 1, 'student_id' => 1, 'days_ago' => 3),
        array('book_id' => 3, 'student_id' => 2, 'days_ago' => 10),
    ),
);

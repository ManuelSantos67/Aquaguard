<?php
// bd/criar-bd.php
// Cria (ou volta a criar) a base de dados bd/aquaguard.sqlite
// a partir dos ficheiros esquema.sql (as tabelas) e dados.sql (os dados iniciais).
//
// Duas formas de correr:
//   no terminal, na pasta do site:   php bd/criar-bd.php
//   no browser, com o servidor ligado:   http://localhost:8000/bd/criar-bd.php
//
// ATENÇÃO: apaga as tabelas e volta a pôr só os dados iniciais.
// O que tiver sido acrescentado entretanto (cursos, vagas, candidaturas, mensagens) perde-se.

$ficheiroBD = __DIR__ . '/aquaguard.sqlite';

try {
    // Liga à base de dados. Se o ficheiro não existir, o SQLite cria-o.
    $bd = new PDO('sqlite:' . $ficheiroBD);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // erros de SQL passam a ser exceções

    // file_get_contents() lê o texto de um ficheiro; exec() corre esses comandos SQL
    $bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
    $bd->exec(file_get_contents(__DIR__ . '/dados.sql'));

    // Conta quantos registos ficaram em cada tabela, para confirmar
    $cursos    = $bd->query('SELECT COUNT(*) FROM cursos')->fetchColumn();
    $vagas     = $bd->query('SELECT COUNT(*) FROM vagas')->fetchColumn();
    $candidaturas = $bd->query('SELECT COUNT(*) FROM candidaturas')->fetchColumn();
    $mensagens = $bd->query('SELECT COUNT(*) FROM mensagens')->fetchColumn();

    $mensagem = "Base de dados criada: $cursos cursos, $vagas vagas, $candidaturas candidaturas e $mensagens mensagens.";
} catch (PDOException $erro) {
    http_response_code(500);
    $mensagem = 'Erro ao criar a base de dados: ' . $erro->getMessage();
}

// No terminal mostra texto simples; no browser, uma página mínima
if (PHP_SAPI === 'cli') {
    echo $mensagem . PHP_EOL;
} else {
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Criar base de dados</title>';
    echo '<p>' . htmlspecialchars($mensagem) . '</p>';
}

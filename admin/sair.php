<?php
// admin/sair.php
// Termina a sessão. Só aceita POST (o botão "Terminar sessão" do painel é um formulário).

require __DIR__ . '/inc/sessao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Esvaziar os dados da sessão e destruí-la no servidor
$_SESSION = [];
session_destroy();

header('Location: entrar.php?saiu=1');
exit;

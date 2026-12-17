<?php
// admin/inc/so-admin.php
// Vai no topo de todas as páginas protegidas da administração.
// Se ainda não houve login ($_SESSION['admin'] vazio), manda para a página de entrar.

require __DIR__ . '/sessao.php';

if (empty($_SESSION['admin'])) {
    header('Location: entrar.php');
    exit;
}

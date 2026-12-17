<?php
// inc/ligacao.php
// Liga à base de dados. Cada página que precisa de dados faz:
//     require __DIR__ . '/inc/ligacao.php';
// e a partir daí tem a variável $bd, que é a ligação à base de dados.

// O ficheiro da base de dados está na pasta bd/ (o .. quer dizer "a pasta de cima")
$ficheiroBD = __DIR__ . '/../bd/aquaguard.sqlite';

// Se a base de dados ainda não foi criada, pára aqui com uma mensagem clara
if (!file_exists($ficheiroBD)) {
    exit('A base de dados ainda não foi criada. No terminal, corra: php bd/criar-bd.php');
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // se o SQL tiver um erro, aparece logo
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // cada linha vem como ['coluna' => valor]
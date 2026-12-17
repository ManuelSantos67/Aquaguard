<?php
// admin/config.php
// Dados do único administrador. Não há tabela na base de dados: são constantes (valores fixos).
//
// A palavra-passe NUNCA fica escrita como texto. Guarda-se só o hash (a palavra-passe "baralhada"),
// gerado uma vez no terminal com:
//   php -r "echo password_hash('aquaguard2026', PASSWORD_DEFAULT);"
// No login, password_verify() confirma se a palavra-passe escrita dá este hash.
//
// Dados de teste: admin@aquaguard.pt / aquaguard2026

const ADMIN_EMAIL = 'admin@aquaguard.pt';
const ADMIN_PASSE = '$2y$10$idT/RMsscjez4TgtI.UHJugCIYYarwC/OJ6rCbj6NCZVIs9i9gRQO';

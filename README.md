# AquaGuard

Plataforma de intermediação que liga três grupos:

- **entidades formadoras**, que publicam cursos (nadador-salvador, meios de salvamento, DAE);
- **concessionários** de praias e piscinas, que publicam vagas de nadador-salvador;
- **nadadores-salvadores**, que procuram cursos e se candidatam às vagas.

Projeto da unidade curricular Desenvolvimento para a Web · Ciência de Dados para a Gestão · ISCAC · 2026/2027.

## Como abrir o site

O site usa PHP, por isso não abre com duplo clique no ficheiro.

1. Instalar o PHP (versão 8 ou mais recente) com as extensões `pdo_sqlite` e `sqlite3` ativas.
2. Abrir um terminal na pasta do projeto.
3. Arrancar o servidor:

   ```
   php -S localhost:8000
   ```

4. Abrir no browser: <http://localhost:8000/index.php>

A base de dados (`bd/aquaguard.sqlite`) já vem incluída. Para a voltar ao estado inicial:

```
php bd/criar-bd.php
```

As condições do mar (página Praias) e o Tailwind CSS precisam de ligação à internet.

## Páginas

| Página | O que tem |
|---|---|
| `index.php` | Apresentação, números contados na base de dados, cursos e vagas em destaque |
| `cursos.php` | Lista de cursos com filtros por categoria; formulário para publicar um curso |
| `praias.php` | Condições do mar (API Open-Meteo); lista de vagas com pesquisa e filtros; formulário para publicar uma vaga |
| `candidatura.php` | Dados de uma vaga e formulário de candidatura (abre a partir de "Candidatar-me") |
| `contactos.php` | Formulário de contacto, guardado na base de dados |
| `admin/` | Área reservada com login: ver candidaturas e mensagens; apagar candidaturas, mensagens, vagas e cursos |

## Área reservada

Ligação "Área reservada" no rodapé de todas as páginas, ou diretamente <http://localhost:8000/admin/entrar.php>.

Dados de teste: **admin@aquaguard.pt** / **aquaguard2026**

A palavra-passe não está guardada em texto: `admin/config.php` guarda só o hash (`password_hash`), verificado no login com `password_verify`. O login fica guardado numa sessão PHP (`session_start`).

## Estrutura

```
admin/      área reservada: login (entrar.php, sair.php), painel (index.php), config.php e inc/
inc/        cabeçalho, rodapé e ligação à base de dados (partilhados por todas as páginas)
bd/         esquema.sql (tabelas), dados.sql (dados de exemplo), criar-bd.php, aquaguard.sqlite
js/         menu.js, cursos.js, praias.js, condicoes.js
imagens/    fotos dos cursos, dos tipos de local das vagas e do Início (.webp)
```

## Base de dados (SQLite)

Quatro tabelas: `cursos`, `vagas`, `candidaturas` e `mensagens`.
Cada candidatura pertence a uma vaga (`candidaturas.vaga_id` → `vagas.id`): uma vaga pode ter muitas candidaturas (relação 1:N).

## Tecnologias

HTML, Tailwind CSS 4, JavaScript, PHP 8 e SQLite. Dados meteorológicos: [Open-Meteo](https://open-meteo.com).

Os cursos, entidades, vagas e concessionários são dados de exemplo, apenas ilustrativos.

## Créditos das fotos

Fotos encontradas na internet, usadas apenas neste trabalho académico, sem fins comerciais.
Foram cortadas, reduzidas e convertidas para `.webp`; na foto da piscina, as pessoas ao fundo foram desfocadas.

| Ficheiro | Fonte |
|---|---|
| `inicio.webp` | Pesquisa na internet |
| `curso-nadador-salvador.webp` | Pesquisa na internet |
| `curso-meios.webp` | Pesquisa na internet |
| `curso-dae.webp` | Pesquisa na internet |
| `vaga-praia-maritima.webp` | Pesquisa na internet |
| `vaga-praia-fluvial.webp` | Município de Moimenta da Beira |
| `vaga-piscina.webp` | Pesquisa na internet |

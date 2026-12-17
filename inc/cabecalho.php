<?php
// inc/cabecalho.php
// A parte de cima, igual em todas as páginas: <head>, aviso de emergência e cabeçalho com o menu.
// Cada página define estas 3 variáveis ANTES de incluir este ficheiro:
//   $titulo      → texto do separador do browser
//   $descricao   → descrição da página (para os motores de pesquisa)
//   $paginaAtual → nome do ficheiro da página, para sublinhar o link certo no menu

// Páginas do menu:  'ficheiro' => 'texto do link'
$menu = [
    'index.php'     => 'Início',
    'cursos.php'    => 'Cursos',
    'praias.php'    => 'Praias',
    'contactos.php' => 'Contactos',
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <!-- viewport: faz o telemóvel usar a largura real do ecrã (necessário para a página ser responsiva) -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $descricao ?>">
  <title>AquaGuard | <?= $titulo ?></title>

  <!-- JavaScript do menu do telemóvel. defer: só corre depois de a página estar toda carregada -->
  <script src="js/menu.js" defer></script>

  <!-- Tailwind CSS: lê as classes escritas no HTML e gera o CSS no browser (precisa de internet) -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

  <!-- CORES DO SITE: definidas aqui, uma só vez.
       Para mudar uma cor em todas as páginas, muda só o valor abaixo.
       Cada nome passa a existir como classe: bg-marca, text-marca, border-marca, etc. -->
  <style type="text/tailwindcss">
    @theme {
      --color-marca: #1d4ed8;        /* azul principal: cabeçalho, links e botões de filtro */
      --color-marca-escura: #1e3a8a; /* azul escuro: rodapé, faixa dos números e títulos */
      --color-fundo-suave: #e0f2fe;  /* azul muito claro: fundo das secções e das imagens */
      --color-destaque: #dc2626;     /* vermelho: botões de ação e aviso de emergência */
    }
  </style>
</head>
<body class="bg-white text-slate-800">

  <!-- ===== AVISO DE EMERGÊNCIA =====
       hidden md:inline → o texto extra fica escondido no telemóvel
       e só aparece a partir dos 768px (md) -->
  <p class="bg-destaque text-white text-center text-sm font-semibold px-4 py-2">
    Em perigo na água? Ligue 112
    <span class="hidden md:inline">· Nunca entre no mar sozinho nem fora da zona vigiada</span>
  </p>

  <!-- ===== CABEÇALHO =====
       sticky top-0 → fica preso no topo quando se faz scroll
       flex-wrap justify-between: logótipo à esquerda e botão "Menu" à direita;
       o menu passa para a linha de baixo no telemóvel (w-full) -->
  <header class="sticky top-0 z-10 bg-marca text-white">
    <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-2">
      <a href="index.php" class="text-xl font-bold">AquaGuard</a>

      <!-- Botão do menu: só aparece no telemóvel (md:hidden). O que faz está em js/menu.js.
           aria-expanded diz aos leitores de ecrã se o menu está aberto (true) ou fechado (false). -->
      <button type="button" id="menu-botao" aria-expanded="false" aria-controls="menu-principal" class="md:hidden border border-white rounded-lg px-3 py-1 font-semibold">
        <span id="menu-icone">☰</span> Menu
      </button>

      <!-- hidden: escondido no telemóvel até se carregar no botão; md:block: sempre visível a partir de 768px -->
      <nav id="menu-principal" aria-label="Navegação principal" class="hidden md:block w-full md:w-auto">
        <ul class="flex flex-col md:flex-row gap-2 md:gap-4 pb-2 md:pb-0">
          <!-- Repete uma vez por cada página da lista $menu.
               Se for a página atual, o link fica a negrito e sublinhado -->
          <?php foreach ($menu as $ficheiro => $texto): ?>
            <?php if ($ficheiro === $paginaAtual): ?>
          <li><a href="<?= $ficheiro ?>" aria-current="page" class="font-bold underline"><?= $texto ?></a></li>
            <?php else: ?>
          <li><a href="<?= $ficheiro ?>" class="hover:underline"><?= $texto ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>


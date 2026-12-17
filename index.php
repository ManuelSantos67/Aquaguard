<?php
// index.php
$titulo      = 'Início';
$descricao   = 'AquaGuard: plataforma que liga entidades formadoras, concessionários e nadadores-salvadores.';
$paginaAtual = 'index.php';
require __DIR__ . '/inc/ligacao.php';

// Os números da faixa azul-escura, contados na base de dados
$numEntidades = $bd->query('SELECT COUNT(DISTINCT entidade) FROM cursos')->fetchColumn();
$numCursos    = $bd->query('SELECT COUNT(*) FROM cursos')->fetchColumn();
$numVagas     = $bd->query('SELECT COUNT(*) FROM vagas')->fetchColumn();

// Os destaques: o próximo curso de cada categoria e a primeira vaga de cada tipo de local.
// Assim, cada cartão mostra uma categoria (e uma foto) diferente.
// O prepare() é feito uma vez; o execute() corre uma vez por cada categoria, com um valor diferente.
$cursosDestaque = [];
$procurarCurso  = $bd->prepare('SELECT * FROM cursos WHERE categoria = :categoria ORDER BY data LIMIT 1');
foreach (['Nadador-Salvador', 'Meios', 'DAE'] as $categoria) {
    $procurarCurso->execute(['categoria' => $categoria]);
    $encontrado = $procurarCurso->fetch();  // uma linha, ou false se não houver nenhum curso dessa categoria
    if ($encontrado) {
        $cursosDestaque[] = $encontrado;    // [] = acrescenta ao fim da lista
    }
}

$vagasDestaque = [];
$procurarVaga  = $bd->prepare('SELECT * FROM vagas WHERE tipo = :tipo ORDER BY id LIMIT 1');
foreach (['Praia marítima', 'Praia fluvial', 'Piscina'] as $tipo) {
    $procurarVaga->execute(['tipo' => $tipo]);
    $encontrada = $procurarVaga->fetch();
    if ($encontrada) {
        $vagasDestaque[] = $encontrada;
    }
}

// Foto de cada tipo de local:  'tipo' => 'ficheiro dentro da pasta imagens'
$fotosTipo = [
    'Praia marítima' => 'vaga-praia-maritima.webp',
    'Praia fluvial'  => 'vaga-praia-fluvial.webp',
    'Piscina'        => 'vaga-piscina.webp',
];

require __DIR__ . '/inc/cabecalho.php';
?>

  <main>

    <!-- ===== SECÇÃO PRINCIPAL (hero) =====
         A foto fica por trás do texto:
         relative (na section) + absolute inset-0 (na foto e na camada) → ocupam a secção toda, uma por cima da outra.
         overflow-hidden → nada sai fora da secção. -->
    <section class="relative overflow-hidden">
      <!-- Sem loading="lazy": esta foto aparece logo ao abrir a página, por isso deve carregar já.
           object-cover: preenche a secção sem deformar (corta o que sobra). -->
      <img src="imagens/inicio.webp" alt="Bandeira vermelha e amarela numa praia vigiada" width="998" height="561" class="absolute inset-0 w-full h-full object-cover">

      <!-- Camada azul por cima da foto, para o texto branco se ler bem.
           No telemóvel: azul-escuro com 75% de opacidade (bg-marca-escura/75), igual em toda a foto.
           A partir de 768px (md:): degradê da esquerda para a direita (bg-linear-to-r),
           escuro onde está o texto (from-) e transparente do lado da bandeira (to-transparent). -->
      <div class="absolute inset-0 bg-marca-escura/75 md:bg-transparent md:bg-linear-to-r from-marca-escura/95 via-marca-escura/60 via-40% to-transparent to-70%"></div>

      <!-- O texto: relative para ficar por cima da foto e da camada -->
      <div class="relative max-w-5xl mx-auto px-4 py-20 md:py-32 text-white">
        <p class="inline-block bg-white/15 border border-white/30 rounded-full px-3 py-1 text-sm font-semibold">Formação · Vagas · Segurança aquática</p>
        <h1 class="mt-4 text-4xl md:text-5xl font-bold max-w-lg leading-tight">Liga quem forma, quem contrata e quem salva vidas.</h1>
        <p class="mt-4 max-w-md text-lg text-blue-100">Encontra cursos de várias entidades formadoras e vagas de nadador-salvador publicadas por concessionários, tudo organizado num só sítio.</p>

        <!-- flex-col: botões em coluna no telemóvel; sm:flex-row: lado a lado a partir de 640px -->
        <div class="mt-8 flex flex-col sm:flex-row gap-3">
          <a href="cursos.php" class="bg-destaque text-white font-semibold text-center px-6 py-3 rounded-lg shadow-lg">Ver Cursos</a>
          <a href="praias.php" class="bg-white text-marca font-semibold text-center px-6 py-3 rounded-lg shadow-lg">Ver Vagas</a>
        </div>
      </div>
    </section>

    <!-- ===== NÚMEROS =====
         grid-cols-2: 2 colunas no telemóvel; md:grid-cols-4: 4 colunas a partir de 768px -->
    <section class="max-w-5xl mx-auto px-4 py-10">
      <ul class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center">
        <li class="bg-marca-escura text-white rounded-lg p-4">
          <strong class="block text-2xl"><?= $numEntidades ?></strong>
          entidades formadoras
        </li>
        <li class="bg-marca-escura text-white rounded-lg p-4">
          <strong class="block text-2xl"><?= $numCursos ?></strong>
          cursos publicados
        </li>
        <li class="bg-marca-escura text-white rounded-lg p-4">
          <strong class="block text-2xl"><?= $numVagas ?></strong>
          anúncios de vagas
        </li>
        <li class="bg-marca-escura text-white rounded-lg p-4">
          <strong class="block text-2xl">4</strong>
          tipos de vigilância
        </li>
      </ul>
    </section>

    <!-- ===== 4 PASSOS =====
         <ol> (lista ordenada) porque a ordem dos passos importa -->
    <section class="max-w-5xl mx-auto px-4 pb-10">
      <h2 class="text-2xl font-bold text-marca text-center mb-6">Como funciona em 4 passos</h2>
      <ol class="grid gap-3 sm:grid-cols-2 md:grid-cols-4 text-center">
        <li class="border border-slate-200 rounded-lg p-4">
          <span class="w-8 h-8 mx-auto mb-2 rounded-full bg-destaque text-white font-bold flex items-center justify-center">1</span>
          <strong>Escolhe o curso</strong><br>
          <span class="text-sm text-slate-500">cursos de várias entidades</span>
        </li>
        <li class="border border-slate-200 rounded-lg p-4">
          <span class="w-8 h-8 mx-auto mb-2 rounded-full bg-destaque text-white font-bold flex items-center justify-center">2</span>
          <strong>Contacta a entidade</strong><br>
          <span class="text-sm text-slate-500">dúvidas e inscrição</span>
        </li>
        <li class="border border-slate-200 rounded-lg p-4">
          <span class="w-8 h-8 mx-auto mb-2 rounded-full bg-destaque text-white font-bold flex items-center justify-center">3</span>
          <strong>Forma-te</strong><br>
          <span class="text-sm text-slate-500">piscina e mar</span>
        </li>
        <li class="border border-slate-200 rounded-lg p-4">
          <span class="w-8 h-8 mx-auto mb-2 rounded-full bg-destaque text-white font-bold flex items-center justify-center">4</span>
          <strong>Trabalha</strong><br>
          <span class="text-sm text-slate-500">pedidos de concessionários</span>
        </li>
      </ol>
    </section>

    <!-- ===== CURSOS EM DESTAQUE =====
         Um cartão por categoria (lista $cursosDestaque, feita no topo), iguais aos da página Cursos.
         md:grid-cols-3 → 1 coluna no telemóvel, 3 a partir de 768px -->
    <section class="max-w-5xl mx-auto px-4 pb-10">
      <h2 class="text-2xl font-bold text-marca text-center mb-6">Cursos em destaque</h2>
      <div class="grid gap-6 md:grid-cols-3">
        <?php foreach ($cursosDestaque as $curso): ?>
        <article class="border border-slate-200 rounded-lg overflow-hidden">
          <img src="imagens/curso-<?= strtolower($curso['categoria']) ?>.webp" alt="Curso da categoria <?= $curso['categoria'] ?>" width="720" height="360" loading="lazy" class="w-full h-40 object-cover">
          <div class="p-4">
              <h3 class="font-bold text-marca"><?= htmlspecialchars($curso['nome']) ?></h3>
              <p class="text-sm">Entidade: <?= htmlspecialchars($curso['entidade']) ?></p>
              <p class="text-sm text-slate-500"><?= $curso['duracao'] ?> h · <?= $curso['preco'] ?> € · próxima turma <?= date('d/m', strtotime($curso['data'])) ?></p>
              <a href="contactos.php" class="inline-block mt-4 bg-destaque text-white text-sm font-semibold px-4 py-2 rounded-lg">Contactar entidade</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <p class="text-center mt-6">
        <a href="cursos.php" class="inline-block border-2 border-marca text-marca font-semibold px-6 py-2 rounded-lg">Ver os <?= $numCursos ?> cursos →</a>
      </p>
    </section>

    <!-- ===== VAGAS EM DESTAQUE =====
         Um cartão por tipo de local (lista $vagasDestaque, feita no topo), iguais aos da página Praias.
         md:grid-cols-3 → 1 coluna no telemóvel, 3 a partir de 768px -->
    <section class="max-w-5xl mx-auto px-4 pb-10">
      <h2 class="text-2xl font-bold text-marca text-center mb-6">Vagas em destaque</h2>
      <div class="grid gap-6 md:grid-cols-3">
        <?php foreach ($vagasDestaque as $vaga): ?>
        <article class="border border-slate-200 rounded-lg overflow-hidden">
          <!-- A foto depende do tipo de local: $fotosTipo['Piscina'] → vaga-piscina.webp -->
          <img src="imagens/<?= $fotosTipo[$vaga['tipo']] ?>" alt="<?= $vaga['tipo'] ?>" width="600" height="300" loading="lazy" class="w-full h-40 object-cover">
          <div class="p-4">
            <h3 class="font-bold text-marca"><?= htmlspecialchars($vaga['local']) ?></h3>
            <p class="text-sm text-slate-500"><?= htmlspecialchars($vaga['concelho']) ?> · <?= $vaga['regiao'] ?></p>
            <p class="mt-2 text-sm">Concessionário: <?= htmlspecialchars($vaga['concessionario']) ?></p>
            <ul class="mt-3 flex flex-wrap gap-2 text-xs">
              <li class="bg-marca text-white rounded px-2 py-1"><?= $vaga['tipo'] ?></li>
              <li class="bg-fundo-suave rounded px-2 py-1"><?= $vaga['num_vagas'] ?> <?= $vaga['num_vagas'] == 1 ? 'vaga' : 'vagas' ?></li>
              <li class="bg-slate-100 rounded px-2 py-1">Época: <?= date('d/m', strtotime($vaga['inicio'])) ?> a <?= date('d/m', strtotime($vaga['fim'])) ?></li>
            </ul>
            <a href="candidatura.php?vaga=<?= $vaga['id'] ?>" class="inline-block mt-4 bg-destaque text-white text-sm font-semibold px-4 py-2 rounded-lg">Candidatar-me</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <p class="text-center mt-6">
        <a href="praias.php" class="inline-block border-2 border-marca text-marca font-semibold px-6 py-2 rounded-lg">Ver todas as vagas →</a>
      </p>
    </section>

    <!-- ===== VIGILÂNCIA =====
         grid-cols-2 no telemóvel, md:grid-cols-4 a partir de 768px -->
    <section class="bg-marca-escura text-white">
      <div class="max-w-5xl mx-auto px-4 py-10">
        <h2 class="text-2xl font-bold text-center mb-6">Precisas de nadadores-salvadores?</h2>
        <ul class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center font-semibold">
          <li><a href="contactos.php" class="block bg-white text-marca rounded-lg py-5">Praia →</a></li>
          <li><a href="contactos.php" class="block bg-white text-marca rounded-lg py-5">Piscina →</a></li>
          <li><a href="contactos.php" class="block bg-white text-marca rounded-lg py-5">Hotel / Resort →</a></li>
          <li><a href="contactos.php" class="block bg-white text-marca rounded-lg py-5">Evento aquático →</a></li>
        </ul>
      </div>
    </section>

    <!-- ===== PERGUNTAS FREQUENTES =====
         <details>/<summary>: abre e fecha sozinho, sem JavaScript -->
    <section class="max-w-2xl mx-auto px-4 py-10">
      <h2 class="text-2xl font-bold text-marca text-center mb-6">Perguntas frequentes</h2>
      <div class="space-y-2">
        <details class="border border-slate-200 rounded px-4 py-3">
          <summary class="cursor-pointer font-semibold">Quem pode publicar cursos?</summary>
          <p class="mt-2">Qualquer entidade formadora. A AquaGuard não dá os cursos: liga as entidades a quem quer formar-se.</p>
        </details>
        <details class="border border-slate-200 rounded px-4 py-3">
          <summary class="cursor-pointer font-semibold">Preciso de saber nadar bem?</summary>
          <p class="mt-2">Depende da entidade formadora. Costuma haver uma prova de admissão na piscina.</p>
        </details>
        <details class="border border-slate-200 rounded px-4 py-3">
          <summary class="cursor-pointer font-semibold">Quem pode publicar vagas?</summary>
          <p class="mt-2">Os concessionários de praias, piscinas, hotéis e eventos. A AquaGuard não contrata: liga quem precisa de nadadores-salvadores a quem procura trabalho.</p>
        </details>
      </div>
    </section>

  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>

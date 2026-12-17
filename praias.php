<?php
// praias.php
$titulo      = 'Praias';
$descricao   = 'Vagas de nadador-salvador publicadas por concessionários de praias e piscinas.';
$paginaAtual = 'praias.php';
require __DIR__ . '/inc/ligacao.php';

// ===== PUBLICAR UMA VAGA =====
// Este bloco só corre quando o formulário "Publica a tua vaga" é enviado (método POST).
$erros   = [];  // lista de erros; começa vazia
$regioes = ['Norte', 'Centro', 'Lisboa e Vale do Tejo', 'Alentejo', 'Algarve', 'Açores', 'Madeira'];  // as regiões aceites
$tipos   = ['Praia marítima', 'Praia fluvial', 'Piscina'];  // os tipos de local aceites

// Foto de cada tipo de local:  'tipo' => 'ficheiro dentro da pasta imagens'
$fotosTipo = [
    'Praia marítima' => 'vaga-praia-maritima.webp',
    'Praia fluvial'  => 'vaga-praia-fluvial.webp',
    'Piscina'        => 'vaga-piscina.webp',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ler o que veio do formulário. Cada nome é o name="..." do campo.
    $local          = trim($_POST['local'] ?? '');
    $tipo           = $_POST['tipo'] ?? '';
    $concessionario = trim($_POST['concessionario'] ?? '');
    $concelho       = trim($_POST['concelho'] ?? '');
    $regiao         = $_POST['regiao'] ?? '';
    $numVagas       = (int) ($_POST['vagas'] ?? 0);
    $inicio         = $_POST['inicio'] ?? '';
    $fim            = $_POST['fim'] ?? '';
    $descricaoVaga  = trim($_POST['descricao'] ?? '');

    // 2. Validar no servidor
    if ($local === '' || $concessionario === '' || $concelho === '') {
        $erros[] = 'Preencha o local, o concessionário e o concelho.';
    }
    if (!in_array($tipo, $tipos)) {
        $erros[] = 'Escolha um tipo de local da lista.';
    }
    if (!in_array($regiao, $regioes)) {
        $erros[] = 'Escolha uma região da lista.';
    }
    if ($numVagas < 1) {
        $erros[] = 'Tem de haver pelo menos 1 vaga.';
    }
    if (!strtotime($inicio) || !strtotime($fim)) {
        $erros[] = 'Indique as datas de início e de fim da época.';
    } elseif ($fim < $inicio) {
        $erros[] = 'O fim da época não pode ser antes do início.';
    }

    // 3. Se não houver erros, guardar na base de dados e voltar a abrir a página
    if (empty($erros)) {
        $inserir = $bd->prepare('INSERT INTO vagas (local, tipo, concessionario, concelho, regiao, num_vagas, inicio, fim, descricao)
                                 VALUES (:local, :tipo, :concessionario, :concelho, :regiao, :num_vagas, :inicio, :fim, :descricao)');
        $inserir->execute([
            'local'          => $local,
            'tipo'           => $tipo,
            'concessionario' => $concessionario,
            'concelho'       => $concelho,
            'regiao'         => $regiao,
            'num_vagas'      => $numVagas,
            'inicio'         => $inicio,
            'fim'            => $fim,
            'descricao'      => $descricaoVaga === '' ? null : $descricaoVaga,
        ]);

        header('Location: praias.php?publicada=1#publicar');
        exit;
    }
}

// Ir buscar todas as vagas à base de dados, pela ordem em que foram publicadas
$vagas = $bd->query('SELECT * FROM vagas ORDER BY id')->fetchAll();
require __DIR__ . '/inc/cabecalho.php';
?>

  <main>

    <!-- ===== TÍTULO DA PÁGINA ===== -->
    <section class="bg-fundo-suave">
      <div class="max-w-5xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-marca-escura">Praias</h1>
        <p class="mt-2 max-w-xl">Vagas de nadador-salvador em praias e piscinas, publicadas por concessionários. Escolhe uma vaga e candidata-te.</p>
        <!-- href="#publicar" leva à secção que tem id="publicar" (mais abaixo, na mesma página) -->
        <a href="#publicar" class="inline-block mt-4 text-marca font-semibold underline">És concessionário? Publica a tua vaga ↓</a>
      </div>
    </section>

    <!-- ===== CONDIÇÕES DO MAR =====
         Os valores começam com "--". O JavaScript (js/condicoes.js) pede os valores atuais
         à API Open-Meteo e escreve-os nos <span> com id. -->
    <section class="max-w-5xl mx-auto px-4 pt-8">
      <div class="border border-slate-200 rounded-lg p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
          <h2 class="text-xl font-bold text-marca">Condições do mar agora</h2>
          <label for="praia-meteo" class="sr-only">Escolher praia</label>
          <!-- As opções são criadas pelo JavaScript, a partir da lista de praias -->
          <select id="praia-meteo" class="border border-slate-300 rounded-lg px-4 py-2 bg-white"></select>
        </div>
        <!-- dl/dt/dd: lista de pares "nome → valor" -->
        <dl class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-3 text-center">
          <div class="bg-fundo-suave rounded-lg p-3">
            <dt class="text-sm text-slate-500">Ondas</dt>
            <dd class="text-2xl font-bold"><span id="ondas">--</span> m</dd>
          </div>
          <div class="bg-fundo-suave rounded-lg p-3">
            <dt class="text-sm text-slate-500">Água</dt>
            <dd class="text-2xl font-bold"><span id="agua">--</span> °C</dd>
          </div>
          <div class="bg-fundo-suave rounded-lg p-3">
            <dt class="text-sm text-slate-500">Ar</dt>
            <dd class="text-2xl font-bold"><span id="ar">--</span> °C</dd>
          </div>
          <div class="bg-fundo-suave rounded-lg p-3">
            <dt class="text-sm text-slate-500">Vento</dt>
            <dd class="text-2xl font-bold"><span id="vento">--</span> km/h</dd>
          </div>
        </dl>
        <p class="mt-3 text-xs text-slate-500">Atualizado às <span id="hora">--</span> · Dados: Open-Meteo · Confirma sempre a bandeira na praia.</p>
      </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 py-8">

      <p class="bg-amber-100 border border-amber-300 text-sm rounded-lg px-4 py-2 mb-6">
        Vagas e concessionários de exemplo, apenas ilustrativos.
      </p>

      <!-- Pesquisa e filtros: o JavaScript (js/praias.js) esconde os cartões que não correspondem.
           flex-col no telemóvel; sm:flex-row a partir de 640px -->
      <form id="form-pesquisa" role="search" class="flex flex-col sm:flex-row gap-3 mb-6">
        <label for="pesquisa" class="sr-only">Pesquisar</label>
        <input id="pesquisa" type="search" placeholder="Local, concelho ou concessionário…" class="flex-1 border border-slate-300 rounded-lg px-4 py-2">
        <label for="regiao" class="sr-only">Região</label>
        <select id="regiao" class="border border-slate-300 rounded-lg px-4 py-2 bg-white">
          <option value="">Região</option>
          <?php foreach ($regioes as $opcao): ?>
          <option><?= $opcao ?></option>
          <?php endforeach; ?>
        </select>
        <label for="tipo" class="sr-only">Tipo de local</label>
        <select id="tipo" class="border border-slate-300 rounded-lg px-4 py-2 bg-white">
          <option value="">Tipo de local</option>
          <?php foreach ($tipos as $opcao): ?>
          <option><?= $opcao ?></option>
          <?php endforeach; ?>
        </select>
      </form>

      <!-- 1 coluna no telemóvel, 2 a partir de sm (640px), 3 a partir de lg (1024px).
           Os cartões vêm da base de dados: o foreach repete o <article> uma vez por cada vaga.
           data-regiao e data-tipo guardam esses valores no cartão, para o JavaScript os poder comparar. -->
      <div id="lista-vagas" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($vagas as $vaga): ?>
        <article data-regiao="<?= $vaga['regiao'] ?>" data-tipo="<?= $vaga['tipo'] ?>" class="border border-slate-200 rounded-lg overflow-hidden">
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
            <!-- ?vaga=... envia o id desta vaga para a página da candidatura -->
            <a href="candidatura.php?vaga=<?= $vaga['id'] ?>" class="inline-block mt-4 bg-destaque text-white text-sm font-semibold px-4 py-2 rounded-lg">Candidatar-me</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <!-- Só aparece (o JavaScript tira o hidden) quando a pesquisa não encontra nenhuma vaga -->
      <p id="sem-resultados" class="hidden text-center text-slate-500 py-6">Nenhuma vaga corresponde à pesquisa.</p>
    </section>

    <!-- ===== PUBLICAR UMA VAGA =====
         id="publicar" é o destino do link "#publicar" lá de cima.
         O formulário é enviado para esta mesma página (action="praias.php#publicar");
         o bloco "PUBLICAR UMA VAGA", no topo do ficheiro, guarda a vaga na base de dados.
         md:grid-cols-2 → campos curtos em 2 colunas a partir de 768px;
         md:col-span-2 → o campo ocupa as 2 colunas -->
    <section id="publicar" class="max-w-3xl mx-auto px-4 pb-12">
      <div class="border border-slate-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-marca">És concessionário? Publica a tua vaga</h2>
        <p class="text-sm text-slate-500 mb-4">Preenche os dados e a vaga aparece na lista.</p>

        <!-- Mensagem de sucesso: só aparece quando o endereço tem ?publicada=1 -->
        <?php if (isset($_GET['publicada'])): ?>
        <p class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-2 mb-4">Vaga publicada! Já aparece na lista acima.</p>
        <?php endif; ?>

        <!-- Erros: só aparecem se a lista $erros tiver alguma coisa -->
        <?php if (!empty($erros)): ?>
        <ul class="bg-red-100 border border-red-300 text-red-800 text-sm rounded-lg px-4 py-2 mb-4">
          <?php foreach ($erros as $erro): ?>
          <li><?= $erro ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <!-- action: o formulário é enviado para esta mesma página; #publicar faz o browser descer até aqui -->
        <form action="praias.php#publicar" method="post" class="grid gap-4 md:grid-cols-2">
          <div>
            <label for="local" class="block font-semibold mb-1">Nome do local</label>
            <input id="local" name="local" type="text" required placeholder="Ex.: Praia do Guincho" class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <!-- Os ids "tipo-vaga" e "regiao-vaga" são diferentes de "tipo" e "regiao",
               porque esses já são usados na pesquisa lá em cima (um id só pode existir uma vez).
               A primeira opção tem value="" e, com o required, obriga a escolher. -->
          <div>
            <label for="tipo-vaga" class="block font-semibold mb-1">Tipo de local</label>
            <select id="tipo-vaga" name="tipo" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
              <option value="">Escolhe o tipo</option>
              <?php foreach ($tipos as $opcao): ?>
              <option><?= $opcao ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="concessionario" class="block font-semibold mb-1">Concessionário</label>
            <input id="concessionario" name="concessionario" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="concelho" class="block font-semibold mb-1">Concelho</label>
            <input id="concelho" name="concelho" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="regiao-vaga" class="block font-semibold mb-1">Região</label>
            <select id="regiao-vaga" name="regiao" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
              <option value="">Escolhe a região</option>
              <?php foreach ($regioes as $opcao): ?>
              <option><?= $opcao ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="vagas" class="block font-semibold mb-1">Número de vagas</label>
            <input id="vagas" name="vagas" type="number" min="1" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="inicio" class="block font-semibold mb-1">Início da época</label>
            <input id="inicio" name="inicio" type="date" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="fim" class="block font-semibold mb-1">Fim da época</label>
            <input id="fim" name="fim" type="date" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div class="md:col-span-2">
            <label for="descricao" class="block font-semibold mb-1">Descrição e condições</label>
            <textarea id="descricao" name="descricao" rows="4" class="w-full border border-slate-300 rounded-lg px-3 py-2"></textarea>
          </div>
          <div class="md:col-span-2">
            <button type="submit" class="bg-destaque text-white font-semibold px-6 py-3 rounded-lg">Publicar vaga</button>
          </div>
        </form>
      </div>
    </section>

  </main>

  <!-- O JavaScript desta página. Fica no fim, para os elementos já existirem quando ele corre. -->
  <script src="js/praias.js"></script>
  <script src="js/condicoes.js"></script>

<?php require __DIR__ . '/inc/rodape.php'; ?>

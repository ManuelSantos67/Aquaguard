<?php
// cursos.php
$titulo      = 'Cursos';
$descricao   = 'Cursos de nadador-salvador publicados por entidades formadoras.';
$paginaAtual = 'cursos.php';
require __DIR__ . '/inc/ligacao.php';

// ===== PUBLICAR UM CURSO =====
// Este bloco só corre quando o formulário "Publica o teu curso" é enviado (método POST).
$erros      = [];  // lista de erros; começa vazia
$categorias = ['Nadador-Salvador', 'Meios', 'DAE'];  // as categorias aceites (são também os botões de filtro)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ler o que veio do formulário. Cada nome é o name="..." do campo.
    //    trim() tira espaços a mais no início e no fim; (int) transforma em número inteiro.
    $nome      = trim($_POST['curso'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $entidade  = trim($_POST['entidade'] ?? '');
    $duracao   = (int) ($_POST['duracao'] ?? 0);
    $preco     = (int) ($_POST['preco'] ?? -1);
    $local     = trim($_POST['local'] ?? '');
    $data      = $_POST['data'] ?? '';
    $descricaoCurso = trim($_POST['descricao'] ?? '');

    // 2. Validar no servidor (o "required" do HTML pode ser contornado)
    if ($nome === '' || $entidade === '' || $local === '') {
        $erros[] = 'Preencha o nome do curso, a entidade e o local.';
    }
    if (!in_array($categoria, $categorias)) {
        $erros[] = 'Escolha uma categoria da lista.';
    }
    if ($duracao < 1) {
        $erros[] = 'A duração tem de ser de pelo menos 1 hora.';
    }
    if ($preco < 0) {
        $erros[] = 'O preço não pode ser negativo.';
    }
    if (!strtotime($data)) {
        $erros[] = 'Indique uma data válida para a próxima turma.';
    }

    // 3. Se não houver erros, guardar na base de dados e voltar a abrir a página.
    //    Os :nome, :entidade... são lugares que o execute() preenche com os valores,
    //    de forma segura (o texto escrito no formulário nunca é lido como SQL).
    if (empty($erros)) {
        $inserir = $bd->prepare('INSERT INTO cursos (nome, categoria, entidade, duracao, preco, local, data, descricao)
                                 VALUES (:nome, :categoria, :entidade, :duracao, :preco, :local, :data, :descricao)');
        $inserir->execute([
            'nome'      => $nome,
            'categoria' => $categoria,
            'entidade'  => $entidade,
            'duracao'   => $duracao,
            'preco'     => $preco,
            'local'     => $local,
            'data'      => $data,
            'descricao' => $descricaoCurso === '' ? null : $descricaoCurso,
        ]);

        // Voltar a abrir a página com ?publicado=1, para mostrar a mensagem de sucesso.
        // Assim, se a pessoa carregar em F5, o curso não é publicado duas vezes.
        header('Location: cursos.php?publicado=1#publicar');
        exit;
    }
}
// Ir buscar todos os cursos à base de dados, do mais próximo para o mais distante
$cursos = $bd->query('SELECT * FROM cursos ORDER BY data')->fetchAll();
require __DIR__ . '/inc/cabecalho.php';
?>

  <main>

    <!-- ===== TÍTULO DA PÁGINA ===== -->
    <section class="bg-fundo-suave">
      <div class="max-w-5xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-marca-escura">Cursos</h1>
        <p class="mt-2 max-w-xl">Cursos publicados por entidades formadoras. Escolhe um e contacta a entidade.</p>
        <!-- href="#publicar" leva à secção que tem id="publicar" (mais abaixo, na mesma página) -->
        <a href="#publicar" class="inline-block mt-4 text-marca font-semibold underline">És entidade formadora? Publica o teu curso ↓</a>
      </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 py-8">

      <p class="bg-amber-100 border border-amber-300 text-sm rounded-lg px-4 py-2 mb-6">
        Cursos e entidades de exemplo, apenas ilustrativos.
      </p>

      <!-- Filtros: o JavaScript (js/cursos.js) mostra só os cursos da categoria do botão clicado.
           O texto de cada botão é igual à categoria guardada na base de dados.
           flex-wrap: se não couberem numa linha, passam para a seguinte -->
      <div id="filtros" class="flex flex-wrap gap-2 mb-6">
        <button type="button" class="bg-marca text-white border border-marca text-sm font-semibold px-4 py-2 rounded-full">Todos</button>
        <?php foreach ($categorias as $opcao): ?>
        <button type="button" class="bg-white text-marca border border-marca text-sm font-semibold px-4 py-2 rounded-full"><?= $opcao ?></button>
        <?php endforeach; ?>
      </div>
          <!-- 1 coluna no telemóvel, 2 a partir de sm (640px), 3 a partir de lg (1024px).
           Os cartões vêm da base de dados: o foreach repete o <article> uma vez por cada curso.
           htmlspecialchars() mostra o texto tal como está, mesmo que alguém escreva código HTML num formulário.
           data-categoria="..." guarda a categoria no cartão, para o JavaScript a poder ler. -->
      <div id="lista-cursos" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($cursos as $curso): ?>
        <article data-categoria="<?= $curso['categoria'] ?>" class="border border-slate-200 rounded-lg overflow-hidden">
          <!-- Foto da categoria: strtolower() passa para minúsculas, ex.: "DAE" → imagens/curso-dae.webp.
               width/height: tamanho real da foto (o browser reserva o espaço antes de ela carregar).
               loading="lazy": a foto só carrega quando se aproxima do ecrã. -->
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
    </section>

    <!-- ===== PUBLICAR UM CURSO =====
         id="publicar" é o destino do link "#publicar" lá de cima.
         O formulário é enviado para esta mesma página (action="cursos.php#publicar");
         o bloco "PUBLICAR UM CURSO", no topo do ficheiro, guarda o curso na base de dados.
         md:grid-cols-2 → campos curtos em 2 colunas a partir de 768px;
         md:col-span-2 → o campo ocupa as 2 colunas -->
    <section id="publicar" class="max-w-3xl mx-auto px-4 pb-12">
      <div class="border border-slate-200 rounded-lg p-6">
        <h2 class="text-xl font-bold text-marca">És entidade formadora? Publica o teu curso</h2>
        <p class="text-sm text-slate-500 mb-4">Preenche os dados e o curso aparece no catálogo.</p>

        <!-- Mensagem de sucesso: só aparece quando o endereço tem ?publicado=1 -->
        <?php if (isset($_GET['publicado'])): ?>
        <p class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-2 mb-4">Curso publicado! Já aparece na lista acima.</p>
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
        <form action="cursos.php#publicar" method="post" class="grid gap-4 md:grid-cols-2">
          <div>
            <label for="curso" class="block font-semibold mb-1">Nome do curso</label>
            <input id="curso" name="curso" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="categoria" class="block font-semibold mb-1">Categoria</label>
            <!-- As opções vêm da lista $categorias do topo -->
            <select id="categoria" name="categoria" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
              <option value="">Escolhe a categoria</option>
              <?php foreach ($categorias as $opcao): ?>
              <option><?= $opcao ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="entidade" class="block font-semibold mb-1">Entidade formadora</label>
            <input id="entidade" name="entidade" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="duracao" class="block font-semibold mb-1">Duração (horas)</label>
            <input id="duracao" name="duracao" type="number" min="1" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="preco" class="block font-semibold mb-1">Preço (€)</label>
            <input id="preco" name="preco" type="number" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="local" class="block font-semibold mb-1">Local</label>
            <input id="local" name="local" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="data" class="block font-semibold mb-1">Data da próxima turma</label>
            <input id="data" name="data" type="date" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
          </div>
          <div class="md:col-span-2">
            <label for="descricao" class="block font-semibold mb-1">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4" class="w-full border border-slate-300 rounded-lg px-3 py-2"></textarea>
          </div>
          <div class="md:col-span-2">
            <button type="submit" class="bg-destaque text-white font-semibold px-6 py-3 rounded-lg">Publicar curso</button>
          </div>
        </form>
      </div>
    </section>

  </main>

  <!-- O JavaScript dos filtros. Fica no fim, para os botões e os cartões já existirem quando ele corre. -->
  <script src="js/cursos.js"></script>

<?php require __DIR__ . '/inc/rodape.php'; ?>

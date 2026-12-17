<?php
// candidatura.php
// Abre a partir do botão "Candidatar-me" de uma vaga, com o endereço candidatura.php?vaga=3
// O número depois de ?vaga= é o id da vaga na base de dados.
$titulo      = 'Candidatura';
$descricao   = 'Candidatura a uma vaga de nadador-salvador.';
$paginaAtual = 'praias.php';  // no menu, fica sublinhado "Praias"
require __DIR__ . '/inc/ligacao.php';

// ===== QUAL É A VAGA? =====
// $_GET lê os valores do endereço. (int) garante que é um número.
$idVaga = (int) ($_GET['vaga'] ?? 0);

// Ir buscar essa vaga à base de dados. fetch() devolve uma só linha (ou false se não existir).
$procurar = $bd->prepare('SELECT * FROM vagas WHERE id = :id');
$procurar->execute(['id' => $idVaga]);
$vaga = $procurar->fetch();

// ===== ENVIAR A CANDIDATURA =====
$erros = [];

if ($vaga && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ler o que veio do formulário
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    // 2. Validar no servidor
    if ($nome === '') {
        $erros[] = 'Preencha o nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indique um e-mail válido.';
    }

    // 3. Guardar. vaga_id é a chave estrangeira: liga a candidatura à vaga.
    if (empty($erros)) {
        $inserir = $bd->prepare('INSERT INTO candidaturas (vaga_id, nome, email, mensagem)
                                 VALUES (:vaga_id, :nome, :email, :mensagem)');
        $inserir->execute([
            'vaga_id'  => $vaga['id'],
            'nome'     => $nome,
            'email'    => $email,
            'mensagem' => $mensagem === '' ? null : $mensagem,
        ]);

        header('Location: candidatura.php?vaga=' . $vaga['id'] . '&enviada=1');
        exit;
    }
}

// Quantas candidaturas já tem esta vaga (contadas na tabela candidaturas)
if ($vaga) {
    $contar = $bd->prepare('SELECT COUNT(*) FROM candidaturas WHERE vaga_id = :id');
    $contar->execute(['id' => $vaga['id']]);
    $numCandidaturas = $contar->fetchColumn();
}

require __DIR__ . '/inc/cabecalho.php';
?>

  <main class="max-w-2xl mx-auto px-4 py-10">

    <a href="praias.php" class="text-marca font-semibold underline">← Voltar às vagas</a>

    <?php if (!$vaga): ?>
    <!-- O id do endereço não existe na tabela vagas -->
    <h1 class="mt-4 text-3xl font-bold text-marca-escura">Vaga não encontrada</h1>
    <p class="mt-2">Esta vaga não existe ou já foi retirada.</p>

    <?php else: ?>
    <!-- ===== DADOS DA VAGA ===== -->
    <h1 class="mt-4 text-3xl font-bold text-marca-escura">Candidatura: <?= htmlspecialchars($vaga['local']) ?></h1>
    <p class="mt-2 text-slate-500"><?= $vaga['tipo'] ?> · <?= htmlspecialchars($vaga['concelho']) ?> · <?= $vaga['regiao'] ?></p>
    <ul class="mt-4 space-y-1">
      <li>Concessionário: <?= htmlspecialchars($vaga['concessionario']) ?></li>
      <li><?= $vaga['num_vagas'] ?> <?= $vaga['num_vagas'] == 1 ? 'vaga' : 'vagas' ?> · época de <?= date('d/m/Y', strtotime($vaga['inicio'])) ?> a <?= date('d/m/Y', strtotime($vaga['fim'])) ?></li>
      <li><?= $numCandidaturas ?> <?= $numCandidaturas == 1 ? 'candidatura recebida' : 'candidaturas recebidas' ?></li>
    </ul>
    <?php if ($vaga['descricao']): ?>
    <p class="mt-4"><?= htmlspecialchars($vaga['descricao']) ?></p>
    <?php endif; ?>

    <!-- ===== FORMULÁRIO ===== -->
    <section class="mt-8 border border-slate-200 rounded-lg p-6">
      <h2 class="text-xl font-bold text-marca mb-4">Os teus dados</h2>

      <?php if (isset($_GET['enviada'])): ?>
      <p class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-2 mb-4">Candidatura enviada! O concessionário vai receber os teus dados.</p>
      <?php endif; ?>

      <?php if (!empty($erros)): ?>
      <ul class="bg-red-100 border border-red-300 text-red-800 text-sm rounded-lg px-4 py-2 mb-4">
        <?php foreach ($erros as $erro): ?>
        <li><?= $erro ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>

      <!-- action: volta a esta página com o mesmo ?vaga=..., para o PHP saber de que vaga é a candidatura -->
      <form action="candidatura.php?vaga=<?= $vaga['id'] ?>" method="post" class="space-y-4">
        <div>
          <label for="nome" class="block font-semibold mb-1">Nome</label>
          <input id="nome" name="nome" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label for="email" class="block font-semibold mb-1">E-mail</label>
          <input id="email" name="email" type="email" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label for="mensagem" class="block font-semibold mb-1">Experiência e disponibilidade</label>
          <textarea id="mensagem" name="mensagem" rows="4" class="w-full border border-slate-300 rounded-lg px-3 py-2"></textarea>
        </div>
        <button type="submit" class="bg-destaque text-white font-semibold px-6 py-3 rounded-lg">Enviar candidatura</button>
      </form>
    </section>
    <?php endif; ?>

  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>

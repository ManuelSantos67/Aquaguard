<?php
// admin/index.php
// Painel da administração: candidaturas, mensagens, vagas e cursos, com o botão "Apagar".
// Só se vê depois do login: o so-admin.php manda quem não entrou para entrar.php.

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/../inc/ligacao.php';

// ===== APAGAR UM REGISTO =====
// Cada botão "Apagar" é um pequeno formulário que envia (POST) o que apagar e o id.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $apagar = $_POST['apagar'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    if ($apagar === 'candidatura') {
        $bd->prepare('DELETE FROM candidaturas WHERE id = :id')->execute(['id' => $id]);
    } elseif ($apagar === 'mensagem') {
        $bd->prepare('DELETE FROM mensagens WHERE id = :id')->execute(['id' => $id]);
    } elseif ($apagar === 'curso') {
        $bd->prepare('DELETE FROM cursos WHERE id = :id')->execute(['id' => $id]);
    } elseif ($apagar === 'vaga') {
        // Primeiro as candidaturas dessa vaga (a chave estrangeira vaga_id aponta para ela),
        // senão ficavam candidaturas ligadas a uma vaga que já não existe.
        $bd->prepare('DELETE FROM candidaturas WHERE vaga_id = :id')->execute(['id' => $id]);
        $bd->prepare('DELETE FROM vagas WHERE id = :id')->execute(['id' => $id]);
    }

    header('Location: index.php?apagado=1');
    exit;
}

// ===== LER OS DADOS =====
// Candidaturas com o nome da vaga: o JOIN junta cada candidatura à sua vaga,
// usando a chave estrangeira (candidaturas.vaga_id = vagas.id).
$candidaturas = $bd->query('SELECT candidaturas.id, candidaturas.nome, candidaturas.email, candidaturas.mensagem,
                                   candidaturas.criado_em, vagas.local, vagas.concelho
                            FROM candidaturas
                            JOIN vagas ON candidaturas.vaga_id = vagas.id
                            ORDER BY candidaturas.id DESC')->fetchAll();
$mensagens = $bd->query('SELECT * FROM mensagens ORDER BY id DESC')->fetchAll();
$vagas     = $bd->query('SELECT * FROM vagas ORDER BY id DESC')->fetchAll();
$cursos    = $bd->query('SELECT * FROM cursos ORDER BY data')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AquaGuard | Painel de administração</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <!-- As mesmas cores do site (ver inc/cabecalho.php) -->
  <style type="text/tailwindcss">
    @theme {
      --color-marca: #1d4ed8;
      --color-marca-escura: #1e3a8a;
      --color-fundo-suave: #e0f2fe;
      --color-destaque: #dc2626;
    }
  </style>
</head>
<body class="bg-fundo-suave text-slate-800 min-h-screen">

  <header class="bg-marca-escura text-white">
    <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-2">
      <div class="flex items-baseline gap-2">
        <a href="../index.php" class="text-xl font-bold">AquaGuard</a>
        <span class="text-sm text-blue-200">administração</span>
      </div>
      <!-- Terminar sessão: formulário POST para sair.php -->
      <form action="sair.php" method="post">
        <button type="submit" class="border border-white rounded-lg px-3 py-1 text-sm font-semibold">Terminar sessão</button>
      </form>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 py-8 space-y-8">

    <div>
      <h1 class="text-3xl font-bold text-marca-escura">Painel</h1>
      <p class="text-slate-500">O que foi enviado pelos formulários do site.</p>
    </div>

    <?php if (isset($_GET['apagado'])): ?>
    <p class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-2">Registo apagado.</p>
    <?php endif; ?>

    <!-- ===== NÚMEROS ===== count() conta os elementos de cada lista -->
    <ul class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center">
      <li class="bg-marca-escura text-white rounded-lg p-4"><strong class="block text-2xl"><?= count($candidaturas) ?></strong> candidaturas</li>
      <li class="bg-marca-escura text-white rounded-lg p-4"><strong class="block text-2xl"><?= count($mensagens) ?></strong> mensagens</li>
      <li class="bg-marca-escura text-white rounded-lg p-4"><strong class="block text-2xl"><?= count($vagas) ?></strong> vagas</li>
      <li class="bg-marca-escura text-white rounded-lg p-4"><strong class="block text-2xl"><?= count($cursos) ?></strong> cursos</li>
    </ul>

    <!-- ===== CANDIDATURAS =====
         overflow-x-auto: no telemóvel, a tabela desliza para o lado em vez de sair do ecrã.
         onsubmit="return confirm(...)": antes de apagar, o browser pede confirmação;
         se a pessoa carregar em "Cancelar", o formulário não é enviado. -->
    <section class="bg-white border border-slate-200 rounded-lg p-4">
      <h2 class="text-xl font-bold text-marca mb-3">Candidaturas</h2>
      <?php if (empty($candidaturas)): ?>
      <p class="text-slate-500">Ainda não há candidaturas.</p>
      <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-slate-500 border-b border-slate-200">
            <tr><th class="py-2 pr-3">Vaga</th><th class="py-2 pr-3">Nome</th><th class="py-2 pr-3">E-mail</th><th class="py-2 pr-3">Mensagem</th><th class="py-2 pr-3">Data</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($candidaturas as $candidatura): ?>
            <tr class="border-b border-slate-100 align-top">
              <td class="py-2 pr-3 font-semibold"><?= htmlspecialchars($candidatura['local']) ?> <span class="font-normal text-slate-500">(<?= htmlspecialchars($candidatura['concelho']) ?>)</span></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($candidatura['nome']) ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($candidatura['email']) ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($candidatura['mensagem'] ?? '') ?></td>
              <td class="py-2 pr-3 whitespace-nowrap"><?= date('d/m/Y', strtotime($candidatura['criado_em'])) ?></td>
              <td class="py-2">
                <form action="index.php" method="post" onsubmit="return confirm('Apagar esta candidatura?')">
                  <input type="hidden" name="apagar" value="candidatura">
                  <input type="hidden" name="id" value="<?= $candidatura['id'] ?>">
                  <button type="submit" class="text-destaque font-semibold">Apagar</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </section>

    <!-- ===== MENSAGENS DE CONTACTO ===== -->
    <section class="bg-white border border-slate-200 rounded-lg p-4">
      <h2 class="text-xl font-bold text-marca mb-3">Mensagens de contacto</h2>
      <?php if (empty($mensagens)): ?>
      <p class="text-slate-500">Ainda não há mensagens.</p>
      <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-slate-500 border-b border-slate-200">
            <tr><th class="py-2 pr-3">Nome</th><th class="py-2 pr-3">E-mail</th><th class="py-2 pr-3">Assunto</th><th class="py-2 pr-3">Mensagem</th><th class="py-2 pr-3">Data</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($mensagens as $mensagem): ?>
            <tr class="border-b border-slate-100 align-top">
              <td class="py-2 pr-3 font-semibold"><?= htmlspecialchars($mensagem['nome']) ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($mensagem['email']) ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($mensagem['assunto']) ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($mensagem['mensagem']) ?></td>
              <td class="py-2 pr-3 whitespace-nowrap"><?= date('d/m/Y', strtotime($mensagem['criado_em'])) ?></td>
              <td class="py-2">
                <form action="index.php" method="post" onsubmit="return confirm('Apagar esta mensagem?')">
                  <input type="hidden" name="apagar" value="mensagem">
                  <input type="hidden" name="id" value="<?= $mensagem['id'] ?>">
                  <button type="submit" class="text-destaque font-semibold">Apagar</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </section>

    <!-- ===== VAGAS ===== -->
    <section class="bg-white border border-slate-200 rounded-lg p-4">
      <h2 class="text-xl font-bold text-marca mb-3">Vagas publicadas</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-slate-500 border-b border-slate-200">
            <tr><th class="py-2 pr-3">Local</th><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3">Concessionário</th><th class="py-2 pr-3">Época</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($vagas as $vaga): ?>
            <tr class="border-b border-slate-100 align-top">
              <td class="py-2 pr-3 font-semibold"><?= htmlspecialchars($vaga['local']) ?> <span class="font-normal text-slate-500">(<?= htmlspecialchars($vaga['concelho']) ?>)</span></td>
              <td class="py-2 pr-3"><?= $vaga['tipo'] ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($vaga['concessionario']) ?></td>
              <td class="py-2 pr-3 whitespace-nowrap"><?= date('d/m', strtotime($vaga['inicio'])) ?> a <?= date('d/m', strtotime($vaga['fim'])) ?></td>
              <td class="py-2">
                <form action="index.php" method="post" onsubmit="return confirm('Apagar esta vaga e as suas candidaturas?')">
                  <input type="hidden" name="apagar" value="vaga">
                  <input type="hidden" name="id" value="<?= $vaga['id'] ?>">
                  <button type="submit" class="text-destaque font-semibold">Apagar</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ===== CURSOS ===== -->
    <section class="bg-white border border-slate-200 rounded-lg p-4">
      <h2 class="text-xl font-bold text-marca mb-3">Cursos publicados</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-slate-500 border-b border-slate-200">
            <tr><th class="py-2 pr-3">Curso</th><th class="py-2 pr-3">Categoria</th><th class="py-2 pr-3">Entidade</th><th class="py-2 pr-3">Próxima turma</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($cursos as $curso): ?>
            <tr class="border-b border-slate-100 align-top">
              <td class="py-2 pr-3 font-semibold"><?= htmlspecialchars($curso['nome']) ?></td>
              <td class="py-2 pr-3"><?= $curso['categoria'] ?></td>
              <td class="py-2 pr-3"><?= htmlspecialchars($curso['entidade']) ?></td>
              <td class="py-2 pr-3 whitespace-nowrap"><?= date('d/m/Y', strtotime($curso['data'])) ?></td>
              <td class="py-2">
                <form action="index.php" method="post" onsubmit="return confirm('Apagar este curso?')">
                  <input type="hidden" name="apagar" value="curso">
                  <input type="hidden" name="id" value="<?= $curso['id'] ?>">
                  <button type="submit" class="text-destaque font-semibold">Apagar</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>

</body>
</html>

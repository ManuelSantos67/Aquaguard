<?php
// contactos.php
$titulo      = 'Contactos';
$descricao   = 'Contactos e formulário de mensagem da AquaGuard.';
$paginaAtual = 'contactos.php';
require __DIR__ . '/inc/ligacao.php';

// ===== ENVIAR UMA MENSAGEM =====
// Este bloco só corre quando o formulário é enviado (método POST).
$erros    = [];
$assuntos = ['Sou entidade formadora', 'Preciso de nadadores-salvadores', 'Sou nadador-salvador', 'Outro'];  // os assuntos aceites

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ler o que veio do formulário
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $assunto  = $_POST['assunto'] ?? '';
    $mensagem = trim($_POST['mensagem'] ?? '');

    // 2. Validar no servidor
    if ($nome === '' || $mensagem === '') {
        $erros[] = 'Preencha o nome e a mensagem.';
    }
    // filter_var(..., FILTER_VALIDATE_EMAIL) confirma se o texto tem a forma de um e-mail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indique um e-mail válido.';
    }
    if (!in_array($assunto, $assuntos)) {
        $erros[] = 'Escolha um assunto da lista.';
    }

    // 3. Se não houver erros, guardar na tabela mensagens e voltar a abrir a página
    if (empty($erros)) {
        $inserir = $bd->prepare('INSERT INTO mensagens (nome, email, assunto, mensagem)
                                 VALUES (:nome, :email, :assunto, :mensagem)');
        $inserir->execute([
            'nome'     => $nome,
            'email'    => $email,
            'assunto'  => $assunto,
            'mensagem' => $mensagem,
        ]);

        header('Location: contactos.php?enviada=1');
        exit;
    }
}

require __DIR__ . '/inc/cabecalho.php';
?>

  <main>

    <!-- ===== TÍTULO DA PÁGINA ===== -->
    <section class="bg-fundo-suave">
      <div class="max-w-5xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-marca-escura">Contactos</h1>
        <p class="mt-2 max-w-xl">Escreve-nos pelo formulário e respondemos por e-mail.</p>
      </div>
    </section>

    <section class="max-w-2xl mx-auto px-4 py-10">

      <!-- Mensagem de sucesso: só aparece quando o endereço tem ?enviada=1 -->
      <?php if (isset($_GET['enviada'])): ?>
      <p class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-2 mb-4">Mensagem enviada! Respondemos para o teu e-mail.</p>
      <?php endif; ?>

      <!-- Erros: só aparecem se a lista $erros tiver alguma coisa -->
      <?php if (!empty($erros)): ?>
      <ul class="bg-red-100 border border-red-300 text-red-800 text-sm rounded-lg px-4 py-2 mb-4">
        <?php foreach ($erros as $erro): ?>
        <li><?= $erro ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>

      <!-- Formulário. Cada <label for="x"> liga-se ao campo com id="x".
           space-y-4 → espaço vertical entre os filhos diretos.
           required → o browser não deixa enviar com o campo vazio.
           action="contactos.php": é enviado para esta mesma página; o bloco do topo guarda a mensagem. -->
      <form action="contactos.php" method="post" class="space-y-4">
        <div>
          <label for="nome" class="block font-semibold mb-1">Nome</label>
          <input id="nome" name="nome" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label for="email" class="block font-semibold mb-1">E-mail</label>
          <input id="email" name="email" type="email" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label for="assunto" class="block font-semibold mb-1">Assunto</label>
          <!-- As opções vêm da lista $assuntos do topo: o foreach escreve um <option> por cada assunto -->
          <select id="assunto" name="assunto" class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
            <?php foreach ($assuntos as $opcao): ?>
            <option><?= $opcao ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label for="mensagem" class="block font-semibold mb-1">Mensagem</label>
          <textarea id="mensagem" name="mensagem" rows="5" required class="w-full border border-slate-300 rounded-lg px-3 py-2"></textarea>
        </div>
        <button type="submit" class="bg-destaque text-white font-semibold px-6 py-3 rounded-lg">Enviar mensagem</button>
      </form>

    </section>

  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>

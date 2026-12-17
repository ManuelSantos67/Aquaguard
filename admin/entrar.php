<?php
// admin/entrar.php
// Página de login da administração: e-mail e palavra-passe.

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

// Já fez login? Vai diretamente para o painel.
if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$email = '';
$erro  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? '';  // a palavra-passe não leva trim: os espaços também contam

    if ($email === '' || $passe === '') {
        $erro = 'Preencha o e-mail e a palavra-passe.';
    } elseif (strtolower($email) !== ADMIN_EMAIL || !password_verify($passe, ADMIN_PASSE)) {
        // A mesma mensagem para os dois casos: assim não se fica a saber se o e-mail existe.
        $erro = 'E-mail ou palavra-passe incorretos.';
    } else {
        // Login certo
        session_regenerate_id(true);  // novo número de sessão ao entrar (mais seguro)
        $_SESSION['admin'] = true;    // fica guardado: as outras páginas sabem que já entrou
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AquaGuard | Entrar na administração</title>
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
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-baseline gap-2">
      <a href="../index.php" class="text-xl font-bold">AquaGuard</a>
      <span class="text-sm text-blue-200">administração</span>
    </div>
  </header>

  <main class="px-4 py-12">
    <div class="max-w-sm mx-auto">
      <h1 class="text-2xl font-bold text-marca-escura text-center">Área reservada</h1>
      <p class="text-center text-slate-500 mb-6">Só para a administração do site</p>

      <!-- Aviso depois de terminar a sessão (sair.php volta para aqui com ?saiu=1) -->
      <?php if (isset($_GET['saiu'])): ?>
      <p class="bg-green-100 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-2 mb-4">Sessão terminada.</p>
      <?php endif; ?>

      <form action="entrar.php" method="post" class="bg-white border border-slate-200 rounded-lg p-6 space-y-4">
        <div>
          <label for="email" class="block font-semibold mb-1">E-mail</label>
          <!-- value: volta a mostrar o e-mail escrito, se o login falhar -->
          <input id="email" name="email" type="email" required value="<?= htmlspecialchars($email) ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label for="palavra_passe" class="block font-semibold mb-1">Palavra-passe</label>
          <!-- type="password": o texto aparece em pontos -->
          <input id="palavra_passe" name="palavra_passe" type="password" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>

        <?php if ($erro !== ''): ?>
        <p class="bg-red-100 border border-red-300 text-red-800 text-sm rounded-lg px-4 py-2"><?= $erro ?></p>
        <?php endif; ?>

        <button type="submit" class="w-full bg-marca text-white font-semibold px-6 py-3 rounded-lg">Entrar</button>
      </form>

      <p class="text-center mt-6"><a href="../index.php" class="text-marca underline">← Voltar ao site</a></p>
    </div>
  </main>

</body>
</html>

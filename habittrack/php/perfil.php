<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: index.html");
  exit();
}
require_once 'php/conexao.php';

$userId = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT nome, email, avatar_url FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Meu Perfil - Habitrack</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen p-6">

  <header class="bg-gray-900 border-b border-gray-800 fixed w-full top-0 z-10 p-4 flex justify-between items-center">
    <h1 class="text-purple-400 font-bold text-xl">HABITRACK</h1>
    <a href="pagina-inicial.php" class="text-gray-300 hover:text-white">🏠 Início</a>
  </header>

  <main class="pt-24 max-w-2xl mx-auto">
    <section class="bg-gray-900 border border-gray-700 rounded-lg p-6 shadow-md">
      <div class="flex items-center space-x-6 mb-6">
        <img src="<?= htmlspecialchars($user['avatar_url']) ?>" alt="Avatar" class="w-20 h-20 rounded-full object-cover border border-purple-500" />
        <div>
          <h2 class="text-2xl font-bold text-purple-400"><?= htmlspecialchars($user['nome']) ?></h2>
          <p class="text-gray-400"><?= htmlspecialchars($user['email']) ?></p>
        </div>
      </div>

      <!-- Alterar senha -->
      <form action="php/alterar-senha.php" method="POST" class="space-y-4">
        <h3 class="text-lg font-semibold text-purple-300">Alterar Senha</h3>
        <div>
          <label class="block mb-1 text-sm text-gray-300" for="senha_atual">Senha Atual</label>
          <input type="password" name="senha_atual" id="senha_atual" required class="w-full p-2 rounded-md bg-gray-800 border border-purple-600 focus:ring-2 focus:ring-purple-500" />
        </div>
        <div>
          <label class="block mb-1 text-sm text-gray-300" for="nova_senha">Nova Senha</label>
          <input type="password" name="nova_senha" id="nova_senha" required class="w-full p-2 rounded-md bg-gray-800 border border-purple-600 focus:ring-2 focus:ring-purple-500" />
        </div>
        <button type="submit" class="w-full p-2 rounded-md bg-purple-600 hover:bg-purple-700 text-white font-semibold">Atualizar Senha</button>
      </form>
    </section>
  </main>
</body>
</html>

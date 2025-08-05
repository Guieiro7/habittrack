<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: index.html");
  exit;
}

require_once 'php/conexao.php';

$userId = $_SESSION['usuario_id'];

//Buscar informações do usuário
$sqlUser = $conn->prepare("SELECT nome, avatar_url FROM usuarios WHERE id = ?");
$sqlUser->bind_param("i", $userId);
$sqlUser->execute();
$user = $sqlUser->get_result()->fetch_assoc();

if (!$user) {
  //Se não encontrar usuário, redireciona
  header("Location: index.html");
  exit;
}

$avatarUrl = $user['avatar_url'] ?? '';
$mostrarAvatar = empty($avatarUrl) ? false : true;

//Buscar posts
$sqlPosts = $conn->prepare("SELECT p.id, p.usuario_id, p.imagem_url, p.conteudo, u.nome, u.avatar_url FROM posts p INNER JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.data_criacao DESC");
$sqlPosts->execute();
$postsResult = $sqlPosts->get_result();
$posts = $postsResult->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Habittrack - Página Inicial</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white">

  <!-- Barra Superior -->
  <header class="bg-gray-900 border-b border-gray-700 fixed top-0 w-full z-10">
    <div class="max-w-4xl mx-auto flex items-center justify-between p-3">
      <!-- Logo Habittrack (Ainda Precisamos Criar) -->
      <div class="flex items-center space-x-2">
        <span class="text-2xl font-extrabold tracking-widest text-purple-400 select-none">HABITTRACK</span>
      </div>

      <!-- Pesquisa -->
      <div class="hidden sm:block">
        <input 
          type="text" 
          placeholder="Pesquisar rotinas..." 
          class="bg-gray-800 px-3 py-1 rounded-md text-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-600"
        />
      </div>

      <!-- Icones -->
      <nav class="flex space-x-6 text-gray-400">
        <a href="pagina-inicial.php" title="Página inicial" class="hover:text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2V12H9v8a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2z"/></svg>
        </a>
        <a href="perfil.php" title="Meu Perfil" class="hover:text-white">
          <?php if ($mostrarAvatar): ?>
            <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Perfil" class="h-6 w-6 rounded-full object-cover" />
          <?php else: ?>
            <div class="text-sm text-purple-400 italic">
              Que tal começar a explorar a rotina de outros usuários?
            </div>
          <?php endif; ?>
        </a>
      </nav>
    </div>
  </header>


  <main class="max-w-4xl mx-auto mt-20 flex gap-8 px-4">

    <!-- Posts/Feed -->
    <section class="flex-1 space-y-8">
      <!-- Se não houver posts -->
      <?php if (empty($posts)): ?>
        <p class="text-center text-gray-400 italic">Ainda não há posts! Que tal começar a explorar a rotina de outros usuários?</p>
      <?php else: ?>
        <!-- Loop para exibir os posts -->
        <?php foreach ($posts as $post): ?>
          <article class="bg-gray-900 border border-gray-700 rounded-md shadow-sm">
            <header class="flex items-center p-4">
              <img src="<?= htmlspecialchars($post['avatar_url'] ?? 'https://via.placeholder.com/150') ?>" alt="Usuário" class="h-10 w-10 rounded-full object-cover mr-3" />
              <div>
                <h2 class="font-semibold text-purple-400"><?= htmlspecialchars($post['nome']) ?></h2>
                <time datetime="2025-07-22" class="text-xs text-gray-400"><?= date('d \d\e F', strtotime($post['data_criacao'])) ?></time>
              </div>
            </header>
            <img src="<?= htmlspecialchars($post['imagem_url']) ?>" alt="Post" class="w-full object-cover" />
            <div class="p-4 space-y-2">
              <div class="flex space-x-4 text-gray-400">
                <button class="hover:text-purple-400">
                  💬 Comentar
                </button>
              </div>
              <p class="text-gray-200"><?= htmlspecialchars($post['conteudo']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
    
  </main>

</body>
</html>

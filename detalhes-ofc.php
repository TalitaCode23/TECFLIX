<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TECFLIX - Detalhes do Filme</title>
  <link rel="stylesheet" href="css/home.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
</head>
<body>

<header class="navbar">
  <div class="logo">
    <img src="./img/logo.png" alt="TECLIX">
  </div>
  <div class="perfil-container">
  <img src="./img/perfil.png" alt="Perfil" class="perfil-icone" onclick="toggleMenu()">
  <div class="perfil-menu" id="perfilMenu">
    <ul>
      <li><a href="#">Gerenciar Perfis</a></li>
      <li><a href="#">Central de Ajuda</a></li>
      <li><button onclick="sair()">Sair</button></li>
    </ul>
  </div>
  </div>
</header>

<div class="container">
<?php
require_once 'conexao/conexao.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conexao->prepare("SELECT * FROM filmes WHERE id = ?");
    $stmt->execute([$id]);
    $filme = $stmt->fetch();

    if ($filme):
?>
    <h1 class="titulo"><?php echo htmlspecialchars($filme['titulo']); ?></h1>
    <div class="info-filme">
    <img src="<?php echo htmlspecialchars($filme['imagem']); ?>" alt="Imagem do filme">
      <div class="detalhes">
        <p><strong>Sinopse:</strong> <?php echo htmlspecialchars($filme['sinopse']); ?></p>
        <p><strong>Gênero:</strong> <?php echo htmlspecialchars($filme['genero']); ?></p>
        <p><strong>Ano de Lançamento:</strong> <?php echo htmlspecialchars($filme['ano']); ?></p>
        <p><strong>Atores Principais:</strong> <?php echo htmlspecialchars($filme['atores']); ?></p>
        <p><strong>Diretor:</strong> <?php echo htmlspecialchars($filme['diretor']); ?></p>
      </div>
    </div>
<?php else: ?>
    <h1 class="titulo">Filme não encontrado</h1>
<?php endif; } else { ?>
    <h1 class="titulo">ID do filme não informado</h1>
<?php } ?>
    <button class="voltar" onclick="window.history.back()">Voltar</button>
</div>
<script>
  function toggleMenu() {
  const menu = document.getElementById("perfilMenu");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

function sair() {
  // Redireciona para a página de login
  window.location.href = "index-logo.php"; 
}

// Fecha o menu se clicar fora
window.addEventListener('click', function(e) {
  const menu = document.getElementById("perfilMenu");
  const icon = document.querySelector(".perfil-icone");
  if (!menu.contains(e.target) && !icon.contains(e.target)) {
    menu.style.display = "none";
  }
});
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TECFLIX - Início</title>
  <link rel="stylesheet" href="css/home.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="./img/logo.png" alt="TECFLIX">
    </div>

    <div class="nav-right">
      <nav class="menu">
        <a href="home.php">
          <button class="menu-button">Home</button>
        </a>
        <a href="configuracao.php">
          <button class="menu-button">Configuração</button>
        </a>
      </nav>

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

  <main class="generos-container">
    <a href="genero.php?genero=Ação" class="genero-card" style="background-image: url('./img/acao.png');">
    </a>
    <a href="genero.php?genero=Comédia" class="genero-card" style="background-image: url('./img/comedia.png');">
    </a>
    <a href="genero.php?genero=Animação" class="genero-card" style="background-image: url('./img/animacao.png');">
    </a>
    <a href="genero.php?genero=Documentário" class="genero-card" style="background-image: url('./img/document.png');">
    </a>
    <a href="genero.php?genero=Drama" class="genero-card" style="background-image: url('./img/drama.png');">
    </a>
    <a href="genero.php?genero=Ficção" class="genero-card" style="background-image: url('./img/ficcao.png');">
    </a>
    <a href="genero.php?genero=Terror" class="genero-card" style="background-image: url('./img/terror.png');">
    </a>
    <a href="genero.php?genero=Romance" class="genero-card" style="background-image: url('./img/romance.png');">
    </a>
    <a href="genero.php?genero=Aventura" class="genero-card" style="background-image: url('./img/aventura.png');">
    </a>
    <a href="genero.php?genero=K-drama" class="genero-card" style="background-image: url('./img/k-drama.png');">
    </a>
  </main>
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

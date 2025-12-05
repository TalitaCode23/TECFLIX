<?php
require_once 'conexao/conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
  echo "ID do filme não informado.";
  exit;
}

$sql = "SELECT * FROM filmes WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$filme = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$filme) {
  echo "Filme não encontrado.";
  exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Filme - <?php echo htmlspecialchars($filme['titulo']); ?></title>
  <link rel="stylesheet" href="css/home.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="./img/logo.png" alt="TECFLIX">
    </div>
    <div class="nav-right">
      <a href="home.php"><button class="menu-button">Home</button></a>
      <a href="genero.php?genero=<?php echo $filme['genero']; ?>"><button class="menu-button">Voltar</button></a>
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

  <main class="editar-container">
    <div class="imagem-preview">
      <img src="<?php echo $filme['imagem']; ?>" alt="Imagem atual do filme">
    </div>

    <div class="form-editar">
      <h1>Editar Filme: <?php echo htmlspecialchars($filme['titulo']); ?></h1>

      <form action="atualizar-filme.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
        <input type="hidden" name="genero" value="<?php echo $filme['genero']; ?>">

        <div class="form-group">
          <label for="titulo">Título:</label>
          <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($filme['titulo']); ?>" required>
        </div>

        <div class="form-group">
          <label for="sinopse">Sinopse:</label>
          <textarea name="sinopse" id="sinopse" rows="5" required><?php echo htmlspecialchars($filme['sinopse']); ?></textarea>
        </div>

        <div class="form-group">
          <label for="ano">Ano:</label>
          <input type="number" name="ano" id="ano" value="<?php echo htmlspecialchars($filme['ano']); ?>">
        </div>

        <div class="form-group">
          <label for="atores">Atores:</label>
          <input type="text" name="atores" id="atores" value="<?php echo htmlspecialchars($filme['atores']); ?>">
        </div>

        <div class="form-group">
          <label for="diretor">Diretor:</label>
          <input type="text" name="diretor" id="diretor" value="<?php echo htmlspecialchars($filme['diretor']); ?>">
        </div>

        <div class="form-group">
          <label for="imagem">Imagem (opcional):</label>
          <input type="file" name="imagem" id="imagem" accept="image/*">
          <p>Atual: <img src="<?php echo $filme['imagem']; ?>" width="100" alt="Capa atual"></p>
        </div>

        <button type="submit" class="form-button">Salvar Alterações</button>
      </form>
    </div>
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

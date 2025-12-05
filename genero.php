<?php
require_once 'conexao/conexao.php';

$genero = $_GET['genero'] ?? 'genero-nao-encontrado';

$sql = "SELECT * FROM filmes WHERE genero = :genero";
$stmt = $conexao->prepare($sql);
$stmt->bindParam(':genero', $genero);
$stmt->execute();
$filmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TECFLIX - <?php echo ucfirst($genero); ?></title>
  <link rel="stylesheet" href="css/home.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
</head>
<body>
<header class="navbar">
  <div class="logo">
    <img src="./img/logo.png" alt="TECLIX">
  </div>
  <div class="nav-right">
    <a href="cad-filmes.php"><button class="menu-button">Voltar</button></a>
    <a href="home.php"><button class="menu-button">Home</button></a>
    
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
  </div>
</header>

  <main style="padding: 30px;">
    <h1 class="titulo-secao">Gênero: <?php echo ucfirst($genero); ?></h1>

    <section>
      <div class="form-container">
        <h2>Adicionar Filme/Série</h2>
        <form id="form-filme" action="adicionar-filme.php" method="post" enctype="multipart/form-data">
          <label>Título: <input type="text" name="titulo" id="titulo" required></label><br>
          <label>Sinopse: <textarea name="sinopse" id="sinopse" required></textarea></label><br>
          <label>Gênero: <input type="text" name="genero" id="genero" required></label><br>
          <label>Ano: <input type="number" name="ano" id="ano" required></label><br>
          <label>Atores: <input type="text" name="atores" id="atores" required></label><br>
          <label>Diretor: <input type="text" name="diretor" id="diretor" required></label><br>
          <div class="form-group">
            <label for="imagem">Imagem (capa):</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
          </div>

          <button type="submit" class="form-button">Adicionar</button>
        </form>
      </div>
    </section>
 
    <section>
      <h2>Filmes/Séries de <?php echo ucfirst($genero); ?></h2>
      <div class="catalogo">
        <?php foreach ($filmes as $filme): ?>
          <div class="card">
            <img src="<?php echo $filme['imagem']; ?>" alt="<?php echo $filme['titulo']; ?>">
            <div class="card-info">
              <h3><?php echo $filme['titulo']; ?></h3>
              <div class="card-botoes">
                <a class="play-button" href="detalhes-ofc.php?id=<?php echo $filme['id']; ?>">▶</a>
                <a href="editar-filmes.php?id=<?php echo $filme['id']; ?>">
                  <button class="alterar">Alterar</button>
                </a>
                <form action="remover-filmes.php" method="POST" class="remover-filme" data-id="<?php echo $filme['id']; ?>" onsubmit="return false;">
                  <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
                  <button class="lixeira">Remover</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <script>
      document.addEventListener('DOMContentLoaded', () => {
        const botoesRemover = document.querySelectorAll('.lixeira');

        botoesRemover.forEach(botao => {
          botao.addEventListener('click', async () => {
            // Acesso ao ID corretamente através do formulário
            const form = botao.closest('form');
            const id = form.querySelector('input[name="id"]').value;

            // Confirmação
            const confirmar = confirm("Tem certeza que deseja remover este filme?");
            if (!confirmar) return;

            try {
              const resposta = await fetch('remover-filmes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id }) // Enviamos o ID para o PHP
              });

              const resultado = await resposta.json();
              if (resultado.status === 'sucesso') {
                alert(resultado.mensagem);
                // Remove o card visualmente da página
                form.closest('.card').remove();
              } else {
                alert('Erro: ' + resultado.mensagem);
              }
            } catch (erro) {
              alert('Erro de rede ou no servidor.');
              console.error(erro);
            }
          });
        });
      });
  </script>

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

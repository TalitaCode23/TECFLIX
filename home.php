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
    <img src="./img/logo.png" alt="TECLIX">
  </div>

  <div class="nav-right">
    <nav class="menu">
      <a href="cad-filmes.php">
      <button class="menu-button">Cadastro de Filmes/Séries</button>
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

  <h2 class="titulo-secao">Continuar Assistindo...</h2>
  <main class="catalogo">

  <!-- Card 1 -->
  <div class="card">
    <img src="./upload/50tons.jpg" alt="50 Tons De Liberdade">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=1" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="50 Tons De Liberdade">
      <h3>50 Tons De Liber...</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="card">
    <img src="./upload/A era do gelo.jpg" alt="A Era Do Gelo">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=2" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="A Era Do Gelo">
      <h3>A Era Do Gelo</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="card">
    <img src="./upload/annabelle.jpg" alt="Invocação do Mal">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=3" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="Invocação do Mal">
      <h3>Invocação do Mal</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 4 -->
  <div class="card">
    <img src="./upload/as-branquelas-min.jpg" alt="As Branquelas">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=4" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="As Branquelas">
      <h3>As Branquelas</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 5 -->
  <div class="card">
    <img src="./upload/BonecoDoMal.jpg" alt="Boneco Do Mal II">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=5" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="Boneco Do Mal II">
      <h3>Boneco Do Mal II</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 6 -->
  <div class="card">
    <img src="./upload/CapitaoAmerica.jpg" alt="Capitao America">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=6" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="Capitao America">
      <h3>Capitão America</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 7 -->
  <div class="card">
    <img src="./upload/Velozes e Furiosos.jpg" alt="Velozes e Furiosos">
    <button class="play-button">
    <a href="detalhes-filmes.php?id=7" class="play-button">▶</a>
    </button>
    <div class="card-info" data-title="Velozes e Furiosos">
      <h3>Velozes e Furi...</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>
  </main>

  <h2 class="titulo-Procurados">Últimos Downloads</h2>
  <main class="catalogo">

  <!-- Card 8 -->
  <div class="card">
    <img src="./upload/Corra.jpg" alt="Corra">
    <div class="card-info" data-title="Corra">
      <h3>Corra</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 9 -->
  <div class="card">
    <img src="./upload/Crepusculo.jpg" alt="Crepusculo">
    <div class="card-info" data-title="Crepusculo">
      <h3>Crepusculo</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 10 -->
  <div class="card">
    <img src="./upload/Divertidamente.jpg" alt="Divertidamente">
    <div class="card-info" data-title="Divertidamente">
      <h3>Divertidamente</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 11 -->
  <div class="card">
    <img src="./upload/Enrolados.jpg" alt="Enrolados">
    <div class="card-info" data-title="Enrolados">
      <h3>Enrolados</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

   <!-- Card 12 -->
   <div class="card">
    <img src="./upload/esquadraoversao_1.jpg" alt="Esquadrão Suicida">
    <div class="card-info" data-title="Esquadrão Suicida">
      <h3>Esquadrão Suí...</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

   <!-- Card 13 -->
   <div class="card">
    <img src="./upload/Harry Potter e as Relíquias da Morte Parte 2 Luva.jpg" alt="Harry Potter e as Relíquias da Morte Parte 2">
    <div class="card-info" data-title="Harry Potter e as Relíquias da Morte Parte 2">
      <h3>Harry Potter e ...</h3>
      <div class="card-botoes" >
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>

  <!-- Card 14 -->
  <div class="card">
    <img src="./upload/Hereditario.jpg" alt="Hereditario">
    <div class="card-info" data-title="Hereditario">
      <h3>Hereditário</h3>
      <div class="card-botoes">
      <button class="alterar">Alterar</button>
      <form action="remover-filmes.php" method="POST" onsubmit="return confirm('Tem certeza que deseja remover este filme?');">
      <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
      <button class="lixeira" type="submit">Remover</button>
      </form>
      </div>
    </div>
  </div>
  </main>

  <h2 class="titulo-Goste">Talvez Você Goste</h2>
  <main class="catalogo">

  <!-- Card 15 -->
  <div class="card">
    <img src="./upload/Madagascar.jpg" alt="Madagascar">
    <div class="card-info" data-title="Madagascar">
      <h3>Madagascar</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
  </div>

  <!-- Card 16 -->
  <div class="card">
    <img src="./upload/Minecraft.jpg" alt="Minecraft">
    <div class="card-info" data-title="Minecraft">
      <h3>Minecraft</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
  </div>

  <!-- Card 17 -->
  <div class="card">
    <img src="./upload/PrimeiraVez.jpg" alt="Primeira Vez">
    <div class="card-info" data-title="Primeira Vez">
      <h3>Primeira Vez</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
  </div>

  <!-- Card 18 -->
  <div class="card">
    <img src="./upload/Sorria.jpg" alt="Sorria">
    <div class="card-info" data-title="Sorria">
      <h3>Sorria</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
  </div>

  <!-- Card 19 -->
  <div class="card">
    <img src="./upload/StarWars.jpg" alt="StarWars">
    <div class="card-info" data-title="StarWars">
      <h3>StarWars</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
  </div>

  <!-- Card 20 -->
  <div class="card">
    <img src="./upload/Ted_2.jpg" alt="Ted 2">
    <div class="card-info" data-title="Ted 2">
      <h3>Ted 2</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
  </div>

  <!-- Card 21 -->
  <div class="card">
    <img src="./upload/The_Exorcism_of_Emily_Rose.jpg" alt="The_Exorcism_of_Emily_Rose">
    <div class="card-info" data-title="The_Exorcism_of_Emily_Rose">
      <h3>The Exorcism of ...</h3>
      <div class="card-botoes">
      <button class="assistir">▶ Assistir</button>
      <button class="Download">Download</button>
      </div>
    </div>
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

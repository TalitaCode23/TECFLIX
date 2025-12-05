<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TECFLIX - Detalhes do Filme <?php echo ucfirst($genero); ?></title>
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
    <h1 class="titulo" id="titulo">Carregando...</h1>
    <div class="info-filme">
      <img id="imagem" src="" alt="Imagem do filme">
      <div class="detalhes">
        <p><strong>Sinopse:</strong> <span id="sinopse"></span></p>
        <p><strong>Gênero:</strong> <span id="genero"></span></p>
        <p><strong>Ano de Lançamento:</strong> <span id="ano"></span></p>
        <p><strong>Atores Principais:</strong> <span id="atores"></span></p>
        <p><strong>Diretor:</strong> <span id="diretor"></span></p>
      </div>
    </div>
    <button class="voltar" onclick="window.history.back()">Voltar</button>
  </div>

  <script>
    const filmes = [
      {
        id: 1,
        titulo: "Cinquenta Tons De Liberdade",
        imagem: "./upload/50tons.jpg",
        sinopse: "Christian Grey e sua nova esposa, Anastasia, abraçam completamente sua inseparável ligação, mas eventos terríveis começam a comprometer seu final feliz antes mesmo de começar.",
        genero: "Romance, Drama",
        ano: 2018 ,
        atores: "Dakota Johnson, Jamie Dornan, Brant Daugherty, Luke Grimes, Arielle Kebbel, Rita Ora, Eric Johnson, Max Martini, ...",
        diretor: "James Foley"
      },
      // Pode adicionar mais filmes aqui
      {
        id: 2,
        titulo: "A Era Do Gelo 2",
        imagem: "./upload/A era do gelo.jpg",
        sinopse: "O aquecimento global traz ameaças de inundações generalizadas a regiões que antes eram geladas. Manny, Sid e Diego partem em busca de um refúgio seguro. Eles encontram outro mamute, mas que acredita ser um gambá.",
        genero: "Animação, Comédia",
        ano: 2006 ,
        atores: "Carlos Saldanha, John Leguizamo, Chris Wedge, Ray Romano, Queen Latifah, Denis Leary, ...",
        diretor: "Carlos Saldanha"
      },
      
      {
        id: 3,
        titulo: "Invocação do Mal 2",
        imagem: "./upload/annabelle.jpg",
        sinopse: "Os famosos demonologistas Lorraine e Ed Warren viajam até o norte de Londres. Lá, eles ajudam uma mãe solteira que cria quatro filhos sozinha em uma casa atormentada por espíritos malignos.",
        genero: "Terror, Suspense, Drama",
        ano: 2013 ,
        atores: "Vera Farmiga, Patrick Wilson, Sterling Jerins, Shannon Kook, Joey King, Joseph Bishara, Lili Taylor, ...",
        diretor: "James Wan"
      },

      {
        id: 4,
        titulo: "As Branquelas",
        imagem: "./upload/as-branquelas-min.jpg",
        sinopse: "Dois irmãos agentes do FBI, Marcus e Kevin Copeland, acidentalmente evitam que bandidos sejam presos em uma apreensão de drogas. Como castigo, eles são forçados a escoltar um par de socialites nos Hamptons. Quando as meninas descobrem o plano da agência, elas se recusam a ir. Sem opções, Marcus e Kevin, dois homens negros, decidem fingir que são as irmãs e se transformam em um par de loiras..",
        genero: "Comédia",
        ano: 2004  ,
        atores: "Marlon Wayans, Shawn Wayans, Keenen Ivory Wayans,Terry Crews, ...",
        diretor: "Keenen Ivory Wayans"
      },

      {
        id: 5,
        titulo: "Boneco Do Mal II",
        imagem: "./upload/BonecoDoMal.jpg",
        sinopse: "Jovem família se muda para uma mansão sem conhecer a terrível história por trás de suas paredes. Lá, o filho faz um novo amigo: um boneco em forma de humano que ele chama de Brahms...",
        genero: "Terror, Drama, Suspense",
        ano: 2020 ,
        atores: " Lauren Cohan, Rupert Evans, Ben Robson, Diana Hardcastle, ...",
        diretor: "William Brent Bell"
      },

      {
        id: 6,
        titulo: "Capitão América",
        imagem: "./upload/CapitaoAmerica.jpg",
        sinopse: "Sam se vê no meio de um incidente internacional após se encontrar com o Presidente Thaddeus Ross. Ele precisa descobrir a razão por trás de um nefasto complô global antes que o verdadeiro mentor faça o mundo inteiro ver vermelho...",
        genero: "Aventura",
        ano: 2025 ,
        atores: "Anthony Mackie, Danny Ramirez, Shira Haas, Carl Lumbly, Xosha Roquemore, Giancarlo Esposito, ...",
        diretor: "Julius Onah"
      },

      {
        id: 7,
        titulo: "Velozes e Furiosos 6",
        imagem: "./upload/Velozes e Furiosos.jpg",
        sinopse: "Desde que o golpe de Dom e Brian no Rio de Janeiro deixou o grupo com 100 milhões de dólares, a equipe se espalhou pelo mundo. Um dia, Hobbs pede a Dom que reúna um grupo de elite em Londres para capturar uma organização de mercenários nas ruas, cujo mentor é apoiado por Letty, a antiga namorada de Dom que ele acreditava estar morta....",
        genero: "Ação, Aventura",
        ano: 2013  ,
        atores: "Vin Diesel, Paul Walker, Dwayne Johnson,Jordana Brewster ...",
        diretor: "Justin Lin"
      },
    ];

    function carregarDetalhes() {
      const urlParams = new URLSearchParams(window.location.search);
      const id = parseInt(urlParams.get("id"));
      const filme = filmes.find(f => f.id === id);

      if (filme) {
        document.getElementById("titulo").textContent = filme.titulo;
        document.getElementById("imagem").src = filme.imagem;
        document.getElementById("sinopse").textContent = filme.sinopse;
        document.getElementById("genero").textContent = filme.genero;
        document.getElementById("ano").textContent = filme.ano;
        document.getElementById("atores").textContent = filme.atores;
        document.getElementById("diretor").textContent = filme.diretor;
      } else {
        document.getElementById("titulo").textContent = "Filme não encontrado";
      }
    }

    window.onload = carregarDetalhes;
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

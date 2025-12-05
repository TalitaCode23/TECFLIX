<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Configurações | Tecflix</title>
  <link rel="stylesheet" href="css/home.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<header class="navbar">
  <div class="logo">
    <img src="./img/logo.png" alt="TECLIX">
  </div>

  <div class="nav-right">
    <nav class="menu">
      <a href="home.php"><button class="menu-button">Home</button></a> 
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
  </div>
</header>

  <main class="flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-4xl bg-zinc-900 p-8 rounded-xl shadow-lg flex space-x-8">

      <aside class="w-1/3 space-y-6 border-r border-zinc-700 pr-6">
        <h2 class="text-[#e50914] font-bold text-xl">Reprodução</h2>
        <p class="text-gray-400 hover:text-white cursor-pointer">Informação do dispositivo</p>
        <p class="text-gray-400 hover:text-white cursor-pointer">Atualização do sistema</p>
      </aside>

      <section class="w-2/3 space-y-6">

        <div class="flex items-center justify-between">
          <span>Legendas</span>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-[#e50914]"></div>
            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5"></div>
          </label>
        </div>

        <div class="flex items-center justify-between">
          <span>Idioma da legenda</span>
          <select class="bg-black border border-gray-600 p-1 rounded text-white">
            <option>PT</option>
            <option>EN</option>
          </select>
        </div>

        <div class="flex items-center justify-between">
          <span>Idioma do áudio</span>
          <select class="bg-black border border-gray-600 p-1 rounded text-white">
            <option>PT</option>
            <option>EN</option>
          </select>
        </div>

        <div class="flex items-center justify-between">
          <span>Resolução de vídeo</span>
          <select class="bg-black border border-gray-600 p-1 rounded text-white">
            <option>720P</option>
            <option>1080P</option>
          </select>
        </div>

        <div>
          <div class="flex items-center justify-between">
            <span>Região</span>
            <select class="bg-black border border-gray-600 p-1 rounded text-white">
              <option>Sem definir</option>
              <option>Brasil</option>
            </select>
          </div>
          <p class="text-gray-500 text-sm mt-1">Defina uma região segundo o conteúdo que deseja ver</p>
        </div>

        <div class="flex items-center justify-between">
          <span>Armazenamento de trailer</span>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-[#e50914]"></div>
            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5"></div>
          </label>
        </div>

        <div class="flex items-center justify-between">
          <span>Reprodução automática de trailer</span>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-[#e50914]"></div>
            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5"></div>
          </label>
        </div>

        <div class="flex items-center justify-between">
          <span>Áudio do trailer</span>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" checked class="sr-only peer">
            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-[#e50914]"></div>
            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5"></div>
          </label>
        </div>
      </section>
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
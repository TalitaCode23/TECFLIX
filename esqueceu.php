<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TECFLIX - <?php echo ucfirst($genero); ?></title>
  <link rel="stylesheet" href="css/cad-login.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
  <style>
    .center-image {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 80vh; 
    }
    .center-image img {
    max-width: 400px; /* define um limite de largura */
    width: 100%; /* se adapta ao tamanho da tela */
    height: auto;
    border-radius: 12px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
  }
  .voltar-btn {
      background-color: #e50914;
      color: white;
      padding: 8px 25px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .voltar-btn:hover {
      background-color: #b00610;
    }
  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="./img/logo.png" alt="TECLIX">
    </div>
    <a href="index.php" class="voltar-btn">Voltar</a>
  </header>

  <main class="center-image">
    <img src="./img/esqueceu.png" alt="Meme engraçado - esqueceu a senha">
  </main>
</body>
</html>

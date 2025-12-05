<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
</head>
<body>
    <div class="fundo"></div>
    <div class="container">
    <div class="logoLogin">
        <img src="./img/Logo.png" alt="logo" width="230px" class="logo">
    </div>
    <div class="login">
        <h2>L O G I N</h2>
        <form action="home.php" method="POST">
            <input type="text" name="usuario" placeholder="Usuário" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <div class="senha-link">
        <a href="esqueceu.php">Esqueceu a senha?</a>
    </div>

    <div class="botoes">
        <button type="button" class="btn-esquerda" onclick="window.location.href='cad-login.php'">Cadastre-se</button>
        <button type="submit" class="btn-direita">Entrar</button>
    </div>
        </form>
        </div>
    </div>
</body>
</html>

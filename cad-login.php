<?php require_once 'conexao/conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>TECFLIX - <?php echo ucfirst($genero); ?></title>
  <link rel="stylesheet" href="css/cad-login.css">
  <link rel="shortcut icon" href="./img/Logo.png" type="image/x-icon">
</head>
<body>
<header class="navbar">
  <div class="logo">
    <img src="./img/logo.png" alt="TECLIX">
  </div>
  <h1>LOGIN &nbsp| &nbsp<span class="h1-span">CADASTRO</span></h1>
</header>

    <div class="conteudo">
        <form action="cad-loginbd.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col">
                    <label for="nome">NOME COMPLETO</label>
                    <input 
                        type="text" 
                        name="nome" 
                        id="nome"
                        placeholder="Nome completo"
                        require>
                </div>            
            </div>

            <div class="row">
                <div class="col">
                    <label for="email">E-MAIL PREFERENCIAL</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        placeholder="E-mail preferecial">
                </div>            
            </div>

            <div class="row">
                <div class="col">
                    <label for="telefone">TELEFONE</label>
                    <input type="tel" 
                        name="telefone" 
                        id="telefone"
                        placeholder="Telefone para contado direto">
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="foto">FOTO PERFIL</label>
                    <input type="file" 
                        name="foto" 
                        id="foto">
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="senha1">SENHA</label>
                    <input type="password" 
                        name="senha1" 
                        id="senha1"
                        placeholder="Senha com 8 caracteres">
                </div>
                <div class="col">
                    <label for="senha2">CONFIRMAR SENHA</label>
                    <input type="password" 
                        name="senha2" 
                        id="senha2"
                        placeholder="Confirme a senha">
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <input 
                        type="reset" 
                        value="VOLTAR"
                        onclick="window.location.href='index.php';">   
                        
                    <input 
                        type="submit" 
                        value="SALVAR">
                </div>
            </div>
        </form>
    </div>
</body>
</html>
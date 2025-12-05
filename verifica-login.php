<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $usuario = filter_input(INPUT_POST, "usuario", FILTER_SANITIZE_SPECIAL_CHARS);
        $senha   = filter_input(INPUT_POST, "senha", FILTER_SANITIZE_SPECIAL_CHARS);

        require_once("./conexao/conexao.php");

        $comandoSQL = "SELECT * FROM cliente WHERE usuarioCliente=:usuario";

        $comandoSQL = $conexao->prepare($comandoSQL);

        $comandoSQL->bindParam(":usuario", $usuario);

        $comandoSQL->execute();

        if($comandoSQL->rowCount() > 0){

            
            $dados = $comandoSQL->fetch();

            if(password_verify($senha, $dados["senhaCliente"])){

                session_start();
                $_SESSION["nomeUsuario"] = $dados["nomeCliente"]; 
                $_SESSION["tempoSessao"] = time()+100;

                header("location:./index.php");
                exit();
            }else{
                header("location:./index.php");
                exit();
            }
        }
    }else{
        header("location:./index.php");
        exit();
    }
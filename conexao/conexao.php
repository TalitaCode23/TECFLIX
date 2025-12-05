<?php
    $dns = "mysql:host=localhost;dbname=tecflix;charset=utf8";
    $user = "root";
    $pass = "";

    try {
        $conexao = new PDO($dns, $user, $pass);
        //echo ("Conexao com sucesso!");
    } catch (PDOException $erro) {        
        echo ("Erro na conexao com o banco de dados!");
        echo ($erro->getCode());
        echo ($erro->getMessage());
        //echo ("Entre em contato com o suporte!");
    }

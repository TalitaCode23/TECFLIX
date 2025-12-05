<?php
    
    // echo("<pre>");
    // //    print_r($_POST);
    //     print_r($_FILES);
    // //    print_r($_SERVER["REQUEST_METHOD"]);
    // echo("</pre>");
    // exit();
    

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        // DADOS DA FOTO DE PERFIL
        // [foto] => Array
        // (
        //     [name] => user.png
        //     [full_path] => user.png
        //     [type] => image/png
        //     [tmp_name] => C:\xampp\tmp\phpF7D3.tmp
        //     [error] => 0
        //     [size] => 2071
        // )

        if(!empty($_FILES["foto"]["name"])){
            $nome_original = str_replace(" ","_",$_FILES["foto"]["name"]);

            $foto = uniqid()."_".$nome_original;

            $extensao = pathinfo($foto,PATHINFO_EXTENSION);

            //$foto = date("Y").date("m").date("d")."-".MD5($foto).".".$extensao;
            $foto = MD5($foto).".".$extensao;

            // echo $foto;
            // exit();
        }
        else{
            $foto = "user.png";
        }

        // DADOS DO CADASTRO
        // [nome] => Fatec
        // [email] => fatec@fatec
        // [telefone] => 18 36259917
        // [senha1] => 123
        // [senha2] => 1234

        $nome     = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $telefone = filter_input(INPUT_POST, "telefone", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $senha   = filter_input(INPUT_POST, "senha1", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        
        try {
            require_once("./conexao/conexao.php");

            $comandoSQL = $conexao->prepare("
                INSERT INTO cliente (
                    nomeCliente, 
                    emailCliente, 
                    foneCliente,
                    fotoCliente,
                    senhaCliente)
                VALUES(
                    :nome,
                    :email,
                    :telefone,
                    :foto,
                    :senha1
                )
            ");

            $comandoSQL->execute(array(
                ":nome"      => $nome,
                ":email"     => $email,
                ":telefone"  => $telefone,
                ":foto"      => $foto,
                ":senha1"    => password_hash($senha, PASSWORD_DEFAULT)
            ));

            if($comandoSQL->rowCount() >= 1){
               $conexao = null; // fechando a conexão aberta 

               move_uploaded_file($_FILES["foto"]["tmp_name"],"./imagens/".$foto);

               header("location: ./cad-login.php");
               exit(); // cancela a execução do script
            }
            else{
                echo("Erro na gravação dos dados!");
            }
        } catch (PDOException $erro) {
            echo ("Erro na abertura da gravação dos dados no banco!");
        }
    }
    else{
        echo("Entre em contato com o suporte!");
    }
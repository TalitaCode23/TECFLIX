<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conexao/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $sinopse = $_POST['sinopse'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $ano = $_POST['ano'] ?? null;
    $atores = $_POST['atores'] ?? null;
    $diretor = $_POST['diretor'] ?? null;
    $diretorio = 'img/';

    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0755, true);
    }

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $nomeTemp = $_FILES['imagem']['tmp_name'];
        $nomeOriginal = basename($_FILES['imagem']['name']);
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));

        $nomeFinal = uniqid() . '.' . $extensao;
        $caminhoImagem = $diretorio . $nomeFinal;

        if (move_uploaded_file($nomeTemp, $caminhoImagem)) {
            try {
                
                $sql = "INSERT INTO filmes (titulo, sinopse, imagem, genero, ano, atores, diretor)
                               VALUES (:titulo, :sinopse, :imagem, :genero, :ano, :atores, :diretor)";
                $stmt = $conexao->prepare($sql);
                $stmt->bindParam(':titulo', $titulo);
                $stmt->bindParam(':sinopse', $sinopse);
                $stmt->bindParam(':imagem', $caminhoImagem);
                $stmt->bindParam(':genero', $genero);
                $stmt->bindParam(':ano', $ano);
                $stmt->bindParam(':atores', $atores);
                $stmt->bindParam(':diretor', $diretor);
                $stmt->execute();
                
                // Redireciona de volta para a página de gênero
                header("Location: genero.php?genero=$genero");
                exit;
            } catch (PDOException $e) {
                echo "Erro ao inserir no banco: " . $e->getMessage();
            }
        } else {
            echo "Erro ao mover a imagem para o diretório.";
        }
    } else {
        echo "Erro no upload da imagem. Verifique o arquivo enviado.";
    }
} else {
    echo "Requisição inválida.";
}
?>

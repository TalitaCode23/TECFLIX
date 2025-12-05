<?php
require_once 'conexao/conexao.php';

$id = $_POST['id'] ?? null;
$genero = $_POST['genero'] ?? '';
$titulo = $_POST['titulo'] ?? '';
$sinopse = $_POST['sinopse'] ?? '';
$ano = $_POST['ano'] ?? null;
$atores = $_POST['atores'] ?? null;
$diretor = $_POST['diretor'] ?? null;
$imagem = $_FILES['imagem'] ?? null;

if (!$id || !$titulo || !$sinopse) {
    echo "Dados incompletos.";
    exit;
}

if ($imagem && $imagem['tmp_name']) {
    $diretorio = 'img/';
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0755, true);
    }

    $extensao = strtolower(pathinfo($imagem['name'], PATHINFO_EXTENSION));
    $nomeImagem = uniqid() . '.' . $extensao;
    $caminho = $diretorio . $nomeImagem;

    if (move_uploaded_file($imagem['tmp_name'], $caminho)) {
        $sql = "UPDATE filmes SET titulo = :titulo, sinopse = :sinopse, genero = :genero, ano = :ano, atores = :atores, diretor = :diretor, imagem = :imagem WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':imagem', $caminho);
    } else {
        echo "Erro ao mover a nova imagem.";
        exit;
    }
} else {
    $sql = "UPDATE filmes SET titulo = :titulo, sinopse = :sinopse, genero = :genero, ano = :ano, atores = :atores, diretor = :diretor WHERE id = :id";
    $stmt = $conexao->prepare($sql);
}

$stmt->bindParam(':titulo', $titulo);
$stmt->bindParam(':sinopse', $sinopse);
$stmt->bindParam(':genero', $genero);
$stmt->bindParam(':ano', $ano);
$stmt->bindParam(':atores', $atores);
$stmt->bindParam(':diretor', $diretor);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);

if ($stmt->execute()) {
    header("Location: genero.php?genero=" . urlencode($genero));
    exit;
} else {
    echo "Erro ao atualizar.";
}
?>

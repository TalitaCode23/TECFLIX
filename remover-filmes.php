<?php
require_once 'conexao/conexao.php';

// Pegando os dados do JSON enviado via fetch
$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? null;

if ($id) {
    // Prepara a query para excluir o filme
    $sql = "DELETE FROM filmes WHERE id = :id";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Verificando se a remoção foi bem-sucedida
    if ($stmt->rowCount()) {
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Filme removido com sucesso!']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Falha ao remover o filme.']);
    }
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'ID inválido.']);
}
?>

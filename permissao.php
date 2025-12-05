<?php
// Diretório para salvar imagens
$diretorio = 'img/';

// Cria o diretório se não existir
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0755, true);  // Cria o diretório com permissões 0755
    echo "Diretório 'img/' criado com sucesso.<br>";  // Mensagem para depuração
} else {
    echo "Diretório 'img/' já existe.<br>";  // Mensagem de confirmação se o diretório já existir
}

// Verifica se um arquivo foi enviado
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    // Exibe detalhes do arquivo para depuração
    echo "Arquivo enviado: " . $_FILES['imagem']['name'] . "<br>";  // Nome do arquivo
    echo "Tipo de arquivo: " . $_FILES['imagem']['type'] . "<br>";  // Tipo de arquivo
    echo "Tamanho do arquivo: " . $_FILES['imagem']['size'] . " bytes<br>";  // Tamanho do arquivo
    
    $nomeTemp = $_FILES['imagem']['tmp_name'];
    $nomeOriginal = basename($_FILES['imagem']['name']);
    $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));

    // Nome único para evitar conflitos
    $nomeFinal = uniqid() . '.' . $extensao;
    $caminhoImagem = $diretorio . $nomeFinal;

    // Exibe o caminho da imagem para depuração
    echo "Caminho final da imagem: " . $caminhoImagem . "<br>";

    // Move o arquivo
    if (move_uploaded_file($nomeTemp, $caminhoImagem)) {
        echo "Imagem movida com sucesso!<br>";  // Mensagem de sucesso
    } else {
        echo "Erro ao mover a imagem para o diretório.<br>";  // Mensagem de erro se o arquivo não for movido
    }
} else {
    echo "Erro no upload da imagem. Verifique o arquivo enviado.<br>";  // Mensagem se o arquivo não foi enviado ou houve erro
}
?>
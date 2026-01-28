<?php
// alterar_imagem.php
session_start();
require __DIR__ . '/conexao.php';

if (!isset($_SESSION['auth_id'])) {
    echo json_encode(['success' => false, 'message' => 'Não autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['imagem_pfp'])) {
    echo json_encode(['success' => false, 'message' => 'Requisição inválida']);
    exit;
}

$id_usuario = $_SESSION['auth_id'];
$extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
$extensao = strtolower(pathinfo($_FILES['imagem_pfp']['name'], PATHINFO_EXTENSION));

if (!in_array($extensao, $extensoes_permitidas)) {
    echo json_encode(['success' => false, 'message' => 'Formato de arquivo não permitido']);
    exit;
}

// Gerar nome único para o arquivo
$nome_arquivo = uniqid() . '.' . $extensao;
$caminho_destino = __DIR__ . '/../uploads/' . $nome_arquivo;

if (move_uploaded_file($_FILES['imagem_pfp']['tmp_name'], $caminho_destino)) {
    // Atualizar no banco de dados
    $sql = "UPDATE logins SET imagem_pfp = ? WHERE id_logins = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param('si', $nome_arquivo, $id_usuario);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'imagem' => $nome_arquivo]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao atualizar banco de dados']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao fazer upload']);
}
exit;
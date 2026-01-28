<?php
// atualizar_perfil.php
session_start();
require __DIR__ . '/conexao.php';

if (!isset($_SESSION['auth_id'])) {
    echo json_encode(['success' => false, 'message' => 'Não autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$id_usuario = $_SESSION['auth_id'];
$nome = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['phone'] ?? '');
$localizacao = trim($_POST['location'] ?? '');

if (empty($nome) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Nome e email são obrigatórios']);
    exit;
}

// Verificar se o email já existe para outro usuário
$sql_check = "SELECT id_logins FROM logins WHERE email = ? AND id_logins != ?";
$stmt_check = $conexao->prepare($sql_check);
$stmt_check->bind_param('si', $email, $id_usuario);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Este email já está em uso por outro usuário']);
    exit;
}

// Atualizar os dados do usuário
$sql = "UPDATE logins SET nome = ?, email = ?, telefone = ?, localizacao = ? WHERE id_logins = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('ssssi', $nome, $email, $telefone, $localizacao, $id_usuario);

if ($stmt->execute()) {
    // Atualizar também a sessão
    $_SESSION['auth_nome'] = $nome;
    
    echo json_encode(['success' => true, 'message' => 'Perfil atualizado com sucesso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar perfil']);
}

exit;
?>
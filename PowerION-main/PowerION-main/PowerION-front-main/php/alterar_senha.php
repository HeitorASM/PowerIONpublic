<?php
// alterar_senha.php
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
$senha_atual = trim($_POST['currentPassword'] ?? '');
$nova_senha = trim($_POST['newPassword'] ?? '');
$confirmar_senha = trim($_POST['confirmPassword'] ?? '');

// Verificar se as senhas coincidem
if ($nova_senha !== $confirmar_senha) {
    echo json_encode(['success' => false, 'message' => 'As novas senhas não coincidem']);
    exit;
}

// Verificar se a senha tem pelo menos 6 caracteres
if (strlen($nova_senha) < 6) {
    echo json_encode(['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres']);
    exit;
}

// Verificar a senha atual
$sql_check = "SELECT senha FROM logins WHERE id_logins = ?";
$stmt_check = $conexao->prepare($sql_check);
$stmt_check->bind_param('i', $id_usuario);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$usuario = $result_check->fetch_assoc();

if ($usuario['senha'] !== $senha_atual) {
    echo json_encode(['success' => false, 'message' => 'Senha atual incorreta']);
    exit;
}

// Atualizar a senha
$sql = "UPDATE logins SET senha = ? WHERE id_logins = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('si', $nova_senha, $id_usuario);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Senha alterada com sucesso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao alterar senha']);
}

exit;
?>
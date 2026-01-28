<?php
// excluir_local.php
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

$input = json_decode(file_get_contents('php://input'), true);
$id_usuario = $_SESSION['auth_id'];
$id_local = intval($input['id_local'] ?? 0);

// Verificar se o local pertence ao usuário
$sql_check = "SELECT id_local FROM locais_usuario WHERE id_local = ? AND id_usuario = ?";
$stmt_check = $conexao->prepare($sql_check);
$stmt_check->bind_param('ii', $id_local, $id_usuario);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Local não encontrado']);
    exit;
}

$sql = "DELETE FROM locais_usuario WHERE id_local = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('i', $id_local);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Local excluído com sucesso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao excluir local']);
}

exit;
?>
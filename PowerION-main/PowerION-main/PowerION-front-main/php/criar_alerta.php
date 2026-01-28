<?php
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

// Ler os dados JSON da requisição
$input = json_decode(file_get_contents('php://input'), true);

$id_usuario = $_SESSION['auth_id'];
$tipo = $input['tipo'] ?? '';
$local = $input['local'] ?? '';
$descricao = $input['descricao'] ?? '';

if (empty($tipo) || empty($local) || empty($descricao)) {
    echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios']);
    exit;
}

// Obter o nome do usuário
$sql_usuario = "SELECT nome FROM logins WHERE id_logins = ?";
$stmt_usuario = $conexao->prepare($sql_usuario);
$stmt_usuario->bind_param('i', $id_usuario);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc();

if (!$usuario) {
    echo json_encode(['success' => false, 'message' => 'Usuário não encontrado']);
    exit;
}

// Inserir o alerta no banco de dados
$sql = "INSERT INTO alertas_usuarios (id_usuario, local, tipo, descricao, nome_usuario) VALUES (?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('issss', $id_usuario, $local, $tipo, $descricao, $usuario['nome']);

if ($stmt->execute()) {
    // Registrar a primeira confirmação (do próprio usuário que criou o alerta)
    $id_alerta = $stmt->insert_id;
    
    $sql_confirmacao = "INSERT INTO alertas_confirmacoes (id_alerta, id_usuario) VALUES (?, ?)";
    $stmt_confirmacao = $conexao->prepare($sql_confirmacao);
    $stmt_confirmacao->bind_param('ii', $id_alerta, $id_usuario);
    $stmt_confirmacao->execute();
    
    echo json_encode(['success' => true, 'message' => 'Alerta criado com sucesso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao criar alerta: ' . $conexao->error]);
}

exit;
?>
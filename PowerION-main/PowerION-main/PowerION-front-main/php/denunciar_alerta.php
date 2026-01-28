<?php
// Inicia a sessão no topo, antes de qualquer saída
session_start();
file_put_contents('sessao_debug.txt', print_r($_SESSION, true));
require __DIR__ . '/conexao.php';

// Verifica se a sessão está ativa e se o usuário está autenticado
if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION['auth_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Usuário não autenticado. Sessão inválida ou expirada.'
    ]);
    exit;
}

// Permite apenas requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido. Use POST.'
    ]);
    exit;
}

// Lê o corpo JSON da requisição
$input = json_decode(file_get_contents('php://input'), true);

// Pega o ID do alerta do JSON
$id_alerta = $input['id_alerta'] ?? 0;

// Pega o ID do usuário da sessão
$id_usuario = $_SESSION['auth_id'];

// Validação
if (empty($id_alerta)) {
    echo json_encode([
        'success' => false,
        'message' => 'ID do alerta é obrigatório.'
    ]);
    exit;
}

// Verifica se o usuário já denunciou esse alerta
$sql_check = "SELECT id FROM alertas_denuncias WHERE id_alerta = ? AND id_usuario = ?";
$stmt_check = $conexao->prepare($sql_check);
$stmt_check->bind_param('ii', $id_alerta, $id_usuario);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Você já denunciou este alerta.'
    ]);
    exit;
}

// Registra a denúncia
$sql_insert = "INSERT INTO alertas_denuncias (id_alerta, id_usuario) VALUES (?, ?)";
$stmt_insert = $conexao->prepare($sql_insert);
$stmt_insert->bind_param('ii', $id_alerta, $id_usuario);

if ($stmt_insert->execute()) {
    // Verifica o total de denúncias para o alerta
    $sql_count = "SELECT COUNT(*) as total FROM alertas_denuncias WHERE id_alerta = ?";
    $stmt_count = $conexao->prepare($sql_count);
    $stmt_count->bind_param('i', $id_alerta);
    $stmt_count->execute();
    $result_count = $stmt_count->get_result();
    $count = $result_count->fetch_assoc();

    // Se tiver 5 ou mais denúncias, remove o alerta
    if ($count['total'] >= 5) {
        $sql_update = "UPDATE alertas_usuarios SET status = 'removido' WHERE id_alerta = ?";
        $stmt_update = $conexao->prepare($sql_update);
        $stmt_update->bind_param('i', $id_alerta);
        $stmt_update->execute();
    }

    echo json_encode([
        'success' => true,
        'message' => 'Alerta denunciado com sucesso.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao registrar denúncia: ' . $conexao->error
    ]);
}

exit;
?>

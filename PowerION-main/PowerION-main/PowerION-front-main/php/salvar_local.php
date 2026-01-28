<?php
// salvar_local.php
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

$nome_local = trim($input['nome_local'] ?? '');
$tipo_local = trim($input['tipo_local'] ?? '');
$endereco = trim($input['endereco'] ?? '');
$latitude = !empty($input['latitude']) ? floatval($input['latitude']) : null;
$longitude = !empty($input['longitude']) ? floatval($input['longitude']) : null;

if (empty($nome_local) || empty($tipo_local)) {
    echo json_encode(['success' => false, 'message' => 'Nome e tipo são obrigatórios']);
    exit;
}

$sql = "INSERT INTO locais_usuario (id_usuario, nome_local, tipo_local, endereco, latitude, longitude) 
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('isssdd', $id_usuario, $nome_local, $tipo_local, $endereco, $latitude, $longitude);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Local salvo com sucesso']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar local: ' . $conexao->error]);
}

exit;
?>
<?php
// carregar_locais.php
session_start();
require __DIR__ . '/conexao.php';

if (!isset($_SESSION['auth_id'])) {
    echo json_encode([]);
    exit;
}

$id_usuario = $_SESSION['auth_id'];

$sql = "SELECT * FROM locais_usuario WHERE id_usuario = ? ORDER BY nome_local";
$stmt = $conexao->prepare($sql);
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

$locais = [];
while ($row = $result->fetch_assoc()) {
    $locais[] = $row;
}

header('Content-Type: application/json');
echo json_encode($locais);

exit;
?>
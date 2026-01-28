<?php
// historico_alertas.php
session_start();
require __DIR__ . '/conexao.php';

if (!isset($_SESSION['auth_id'])) {
    echo json_encode([]);
    exit;
}

$id_usuario = $_SESSION['auth_id'];

$sql = "SELECT 
           a.*,
           COUNT(DISTINCT ac.id_usuario) as confirmacoes,
           COUNT(DISTINCT ad.id) as denuncias
        FROM alertas_usuarios a
        LEFT JOIN alertas_confirmacoes ac ON a.id_alerta = ac.id_alerta
        LEFT JOIN alertas_denuncias ad ON a.id_alerta = ad.id_alerta
        WHERE a.id_usuario = ?
        GROUP BY a.id_alerta
        ORDER BY a.data_alerta DESC
        LIMIT 10";

$stmt = $conexao->prepare($sql);
$stmt->bind_param('i', $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

$historico = [];
while ($row = $result->fetch_assoc()) {
    $historico[] = $row;
}

header('Content-Type: application/json');
echo json_encode($historico);

exit;
?>
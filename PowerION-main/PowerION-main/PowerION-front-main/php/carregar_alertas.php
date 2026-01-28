<?php
session_start();
require __DIR__ . '/conexao.php';

// Carregar todos os alertas ativos
$sql = "SELECT a.*, 
               COUNT(DISTINCT ac.id_usuario) as confirmacoes,
               COUNT(DISTINCT ad.id) as denuncias
        FROM alertas_usuarios a
        LEFT JOIN alertas_confirmacoes ac ON a.id_alerta = ac.id_alerta
        LEFT JOIN alertas_denuncias ad ON a.id_alerta = ad.id_alerta
        WHERE a.status = 'ativo'
        GROUP BY a.id_alerta
        ORDER BY a.data_alerta DESC";

$result = $conexao->query($sql);

$alertas = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $alertas[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($alertas);

exit;
?>
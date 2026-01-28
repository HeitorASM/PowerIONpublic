<?php
// estatisticas_usuario.php
session_start();
require __DIR__ . '/conexao.php';

if (!isset($_SESSION['auth_id'])) {
    echo json_encode([]);
    exit;
}

$id_usuario = $_SESSION['auth_id'];

// Estatísticas básicas
$estatisticas = [
    'tempo_sem_energia' => 0,
    'quedas_registradas' => 0,
    'tempo_medio' => 0,
    'local_mais_afetado' => 'Nenhum'
];

// Contar alertas criados pelo usuário
$sql_alertas = "SELECT COUNT(*) as total FROM alertas_usuarios WHERE id_usuario = ?";
$stmt_alertas = $conexao->prepare($sql_alertas);
$stmt_alertas->bind_param('i', $id_usuario);
$stmt_alertas->execute();
$result_alertas = $stmt_alertas->get_result();
$alertas = $result_alertas->fetch_assoc();
$estatisticas['quedas_registradas'] = $alertas['total'];

// Local mais afetado (com mais alertas)
$sql_local = "SELECT local, COUNT(*) as total 
              FROM alertas_usuarios 
              WHERE id_usuario = ? 
              GROUP BY local 
              ORDER BY total DESC 
              LIMIT 1";
$stmt_local = $conexao->prepare($sql_local);
$stmt_local->bind_param('i', $id_usuario);
$stmt_local->execute();
$result_local = $stmt_local->get_result();

if ($result_local->num_rows > 0) {
    $local = $result_local->fetch_assoc();
    $estatisticas['local_mais_afetado'] = $local['local'];
}

header('Content-Type: application/json');
echo json_encode($estatisticas);

exit;
?>
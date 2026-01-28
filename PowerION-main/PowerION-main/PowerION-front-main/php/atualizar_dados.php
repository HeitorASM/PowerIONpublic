<?php
// atualizar_dados.php
session_start();
require __DIR__ . '/conexao.php';

header('Content-Type: application/json');

// Consulta para dados em tempo real (últimas 24 horas)
$stats_realtime_query = "SELECT 
                       HOUR(data_alerta) as hora,
                       COUNT(*) as quantidade,
                       tipo
                       FROM alertas_usuarios 
                       WHERE data_alerta >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                       AND status = 'ativo'
                       GROUP BY HOUR(data_alerta), tipo
                       ORDER BY hora";

$stats_realtime_result = $conexao->query($stats_realtime_query);
$dados_tempo_real = [];

while($row = $stats_realtime_result->fetch_assoc()) {
    $dados_tempo_real[] = $row;
}

// Preparar dados para o gráfico em tempo real
$horas = range(0, 23);
$dados_queda = array_fill(0, 24, 0);
$dados_manutencao = array_fill(0, 24, 0);
$dados_outros = array_fill(0, 24, 0);

foreach ($dados_tempo_real as $dado) {
    $hora = (int)$dado['hora'];
    switch($dado['tipo']) {
        case 'queda':
            $dados_queda[$hora] = $dado['quantidade'];
            break;
        case 'manutencao':
            $dados_manutencao[$hora] = $dado['quantidade'];
            break;
        default:
            $dados_outros[$hora] = $dado['quantidade'];
    }
}

// Consulta para distribuição por região (últimas 24 horas)
$regioes_query = "SELECT 
                 local as regiao,
                 COUNT(*) as quantidade
                 FROM alertas_usuarios 
                 WHERE data_alerta >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                 AND status = 'ativo'
                 GROUP BY local 
                 ORDER BY quantidade DESC 
                 LIMIT 6";

$regioes_result = $conexao->query($regioes_query);
$regioes = [];
$quantidades = [];

while($row = $regioes_result->fetch_assoc()) {
    $regioes[] = $row['regiao'];
    $quantidades[] = $row['quantidade'];
}

echo json_encode([
    'dados_queda' => $dados_queda,
    'dados_manutencao' => $dados_manutencao,
    'dados_outros' => $dados_outros,
    'regioes' => $regioes,
    'quantidades' => $quantidades
]);

exit;
?>
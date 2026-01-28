<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poweríon - Monitoramento de Energia</title>
    <link rel="icon" type="image/png" href="assets/power.png">
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
</head>
<body>
    <?php
    session_start();
    require 'php/conexao.php';
    
    // Consulta para tipos de alertas
    $alertas_query = "SELECT 
                     tipo,
                     COUNT(*) as quantidade,
                     CASE 
                         WHEN tipo = 'queda' THEN 'critical'
                         WHEN tipo = 'manutencao' THEN 'warning'
                         ELSE 'info'
                     END as classe
                     FROM alertas_usuarios 
                     WHERE status = 'ativo' 
                     GROUP BY tipo";
    
    $alertas_result = $conexao->query($alertas_query);
    $tipos_alertas = [];
    
    while($row = $alertas_result->fetch_assoc()) {
        $tipos_alertas[] = $row;
    }
    
    // Consulta para alertas recentes (últimas 3 horas)
    $alertas_recentes_query = "SELECT a.*, u.nome as usuario_nome 
                              FROM alertas_usuarios a 
                              JOIN logins u ON a.id_usuario = u.id_logins 
                              WHERE a.status = 'ativo' 
                              AND a.data_alerta >= DATE_SUB(NOW(), INTERVAL 3 HOUR)
                              ORDER BY a.data_alerta DESC 
                              LIMIT 3";
    $alertas_recentes_result = $conexao->query($alertas_recentes_query);
    
    // Consulta para estatísticas em tempo real (últimas 24 horas)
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
    
    // Total de alertas ativos
    $total_alertas_query = "SELECT COUNT(*) as total FROM alertas_usuarios WHERE status = 'ativo'";
    $total_alertas_result = $conexao->query($total_alertas_query);
    $total_alertas = $total_alertas_result->fetch_assoc()['total'] ?? 0;
    ?>
    
    <header>
        <div class="logo-placeholder">
            <i class="fas fa-bolt logo-icon"></i>
            <h1>Poweríon</h1>
        </div>
        <div class="date-time">
            <span id="current-date"></span>
            <span id="current-time"></span>
        </div>
        <div class="bem-vindo">
                <h1>Bem Vindo <?php echo htmlspecialchars($_SESSION['auth_nome'] ?? 'Usuário'); ?> a Poweríon</h1>
        </div>
        <nav>
            <ul>
                <li><a href="principal.php" class="active">Início</a></li>
                <li><a href="alertas.html">Alertas</a></li>
                <li><a href="sobre.html">Sobre</a></li>
                <li><a href="configuraçoes.php">Configurações</a></li>
                <li><a href="chat-bot.html">Assistente ION</a></li>
                <li><a href="php/pagina.php">Perfil</a></li>
                <li><a href="mapa.html">Mapa</a></li>
                <li><a href="produtos.php" >Produtos</a></li>
                <li><a href="php/logout.php">Sair</a></li>
            </ul>
        </nav>
    </header>

    <main class="home-container">
        <section class="status-banner">
            <div class="status-content">
                <h2>Status dos Alertas em Tempo Real</h2>
                <div class="status-grid">
                    <?php
                    $icones = [
                        'queda' => 'fa-bolt',
                        'manutencao' => 'fa-tools',
                        'outros' => 'fa-exclamation-triangle'
                    ];
                    
                    $titulos = [
                        'queda' => 'Quedas de Energia',
                        'manutencao' => 'Manutenções',
                        'outros' => 'Outros Alertas'
                    ];
                    
                    // Mostrar os tipos de alertas encontrados
                    foreach ($tipos_alertas as $alerta) {
                        echo '
                        <div class="status-card ' . $alerta['classe'] . '">
                            <i class="fas ' . $icones[$alerta['tipo']] . '"></i>
                            <div>
                                <h3>' . $alerta['quantidade'] . '</h3>
                                <p>' . $titulos[$alerta['tipo']] . '</p>
                            </div>
                        </div>
                        ';
                    }
                    
                    // Card para total de alertas
                    echo '
                    <div class="status-card info">
                        <i class="fas fa-chart-bar"></i>
                        <div>
                            <h3>' . $total_alertas . '</h3>
                            <p>Total de Alertas</p>
                        </div>
                    </div>
                    ';
                    ?>
                </div>
            </div>
        </section>

        <section class="quick-access">
            <h2>Acesso Rápido</h2>
            <div class="quick-grid">
                <a href="alertas.html" class="quick-card">
                    <i class="fas fa-exclamation-circle"></i>
                    <h3>Alertas Ativos</h3>
                    <p>Verifique quedas de energia em sua região</p>
                </a>
                <a href="mapa.html" class="quick-card">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>Mapa Interativo</h3>
                    <p>Visualize o status por localidade</p>
                </a>
                
                <a href="chat-bot.html" class="quick-card">
                    <i class="fas fa-robot"></i>
                    <h3>Assistente</h3>
                    <p>Tire dúvidas sobre energia</p>
                </a>
                <a href="produtos.php" class="quick-card">
                    <i class="fa fa-shopping-cart"></i>
                    <h3>Produtos</h3>
                    <p>Veja nos sisteams fisicos</p>
                </a>
            </div>
        </section>

        <section class="recent-alerts">
            <div class="section-header">
                <h2>Alertas Recentes (Últimas 3 horas)</h2>
                <a href="alertas.html" class="see-all">Ver todos</a>
            </div>
            <div class="alerts-list">
                <?php
                if ($alertas_recentes_result->num_rows > 0) {
                    while($alerta = $alertas_recentes_result->fetch_assoc()) {
                        $tipo_class = '';
                        $icon = '';
                        
                        switch($alerta['tipo']) {
                            case 'queda':
                                $tipo_class = 'critical';
                                $icon = 'fas fa-bolt';
                                break;
                            case 'manutencao':
                                $tipo_class = 'warning';
                                $icon = 'fas fa-tools';
                                break;
                            default:
                                $tipo_class = 'info';
                                $icon = 'fas fa-exclamation-triangle';
                        }
                        
                        $data_alerta = new DateTime($alerta['data_alerta']);
                        $agora = new DateTime();
                        $diferenca = $agora->diff($data_alerta);
                        
                        if ($diferenca->h > 0) {
                            $time_ago = 'Há ' . $diferenca->h . ' hora' . ($diferenca->h > 1 ? 's' : '');
                        } else {
                            $time_ago = 'Há ' . $diferenca->i . ' minuto' . ($diferenca->i > 1 ? 's' : '');
                        }
                        ?>
                        <div class="alert-item <?php echo $tipo_class; ?>">
                            <div class="alert-icon">
                                <i class="<?php echo $icon; ?>"></i>
                            </div>
                            <div class="alert-content">
                                <h3><?php echo htmlspecialchars($alerta['local']); ?></h3>
                                <p><?php echo htmlspecialchars($alerta['descricao'] ?? 'Alerta reportado'); ?></p>
                                <span class="alert-time"><?php echo $time_ago; ?></span>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p>Nenhum alerta nas últimas 3 horas</p>';
                }
                ?>
            </div>
        </section>

        <section class="stats-section">
            <h2>Estatísticas em Tempo Real (Últimas 24 horas)</h2>
            <div class="stats-container">
                <div class="stats-chart">
                    <canvas id="realtimeChart"></canvas>
                </div>
                <div class="stats-chart">
                    <canvas id="regionsChart"></canvas>
                </div>
            </div>
        </section>

        <section class="tips-section">
            <h2>Dicas e Informações</h2>
            <div class="tips-grid">
                <div class="tip-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Economize Energia</h3>
                    <p>Descubra como reduzir seu consumo em até 30% com medidas simples</p>
                    <a href="chat-bot.html" class="tip-link">Saiba mais <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="tip-card">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Emergências</h3>
                    <p>O que fazer em caso de queda prolongada de energia?</p>
                    <a href="chat-bot.html" class="tip-link">Saiba mais <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="tip-card">
                    <i class="fas fa-question-circle"></i>
                    <h3>Perguntas Frequentes</h3>
                    <p>Encontre respostas para as dúvidas mais comuns</p>
                    <a href="chat-bot.html" class="tip-link">Saiba mais <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Poweríon</h3>
                <p>Monitoramento inteligente de energia para a região metropolitana de Pernambuco</p>
            </div>
            <div class="footer-section">
                <h3>Links Úteis</h3>
                <ul>
                    <li><a href="sobre.html">Sobre nós</a></li>
                    <li><a href="configuraçoes.html">Configurações</a></li>
                    <li><a href="perfil.html">Minha conta</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contato</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> 0800 123 4567</li>
                    <li><i class="fas fa-envelope"></i> contato@powerion.com.br</li>
                    <li><i class="fas fa-map-marker-alt"></i> Recife, PE</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p id="ultimaAtualizacao">Última atualização: <span id="update-time"></span></p>
            <p>&copy; <span id="current-year"></span> Poweríon, todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        function updateDateTime() {
            const now = new Date();
            const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('pt-BR', optionsDate);
            document.getElementById('current-time').textContent = now.toLocaleTimeString('pt-BR');
            document.getElementById('update-time').textContent = now.toLocaleString('pt-BR');
            document.getElementById('current-year').textContent = now.getFullYear();
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();

        // Dados para os gráficos (passados do PHP)
        const horas = <?php echo json_encode($horas); ?>;
        const dadosQueda = <?php echo json_encode($dados_queda); ?>;
        const dadosManutencao = <?php echo json_encode($dados_manutencao); ?>;
        const dadosOutros = <?php echo json_encode($dados_outros); ?>;
        const regioes = <?php echo json_encode($regioes); ?>;
        const quantidades = <?php echo json_encode($quantidades); ?>;

        document.addEventListener("DOMContentLoaded", function() {
            // Gráfico em tempo real
            const ctxRealtime = document.getElementById('realtimeChart').getContext('2d');
            const realtimeChart = new Chart(ctxRealtime, {
                type: 'line',
                data: {
                    labels: horas.map(h => h + 'h'),
                    datasets: [
                        {
                            label: 'Quedas de Energia',
                            data: dadosQueda,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Manutenções',
                            data: dadosManutencao,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Outros Alertas',
                            data: dadosOutros,
                            borderColor: 'rgba(255, 206, 86, 1)',
                            backgroundColor: 'rgba(255, 206, 86, 0.2)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Alertas por Hora (Últimas 24h)'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Número de Alertas'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Hora do Dia'
                            }
                        }
                    }
                }
            });

            // Gráfico de regiões
            const ctxRegions = document.getElementById('regionsChart').getContext('2d');
            const regionsChart = new Chart(ctxRegions, {
                type: 'bar',
                data: {
                    labels: regioes,
                    datasets: [{
                        label: 'Alertas por Região',
                        data: quantidades,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 159, 64, 0.7)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Alertas por Região (Últimas 24h)'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Número de Alertas'
                            }
                        }
                    }
                }
            });

            // Atualizar dados a cada 5 minutos
            setInterval(updateCharts, 300000);
        });

        // Função para atualizar os gráficos
        async function updateCharts() {
            try {
                const response = await fetch('php/atualizar_dados.php');
                const data = await response.json();
                
                // Atualizar os gráficos com os novos dados
                realtimeChart.data.datasets[0].data = data.dados_queda;
                realtimeChart.data.datasets[1].data = data.dados_manutencao;
                realtimeChart.data.datasets[2].data = data.dados_outros;
                realtimeChart.update();
                
                regionsChart.data.labels = data.regioes;
                regionsChart.data.datasets[0].data = data.quantidades;
                regionsChart.update();
                
                console.log('Dados atualizados:', new Date().toLocaleTimeString());
            } catch (error) {
                console.error('Erro ao atualizar dados:', error);
            }
        }

        // Inicializar atualização automática
        setTimeout(updateCharts, 300000); // Primeira atualização após 5 minutos
    </script>
</body>
</html>
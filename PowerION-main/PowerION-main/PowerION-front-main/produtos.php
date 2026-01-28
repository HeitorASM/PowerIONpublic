<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - PowerION</title>
    <link rel="icon" type="image/png" href="assets/power.png">
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/produtos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php
    session_start();
    require 'php/conexao.php';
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
            <h1>Bem Vindo <?php echo htmlspecialchars($_SESSION['auth_nome'] ?? 'Usuário'); ?> a area de produtos</h1>
        </div>
        <nav>
            <ul>
                <li><a href="principal.php" >Início</a></li>
                <li><a href="alertas.html">Alertas</a></li>
                <li><a href="sobre.html">Sobre</a></li>
                <li><a href="configuraçoes.php">Configurações</a></li>
                <li><a href="chat-bot.html">Assistente ION</a></li>
                <li><a href="php/pagina.php">Perfil</a></li>
                <li><a href="mapa.html">Mapa</a></li>
                <li><a href="produtos.php" class="active">Produtos</a></li>
                <li><a href="php/logout.php">Sair</a></li>
            </ul>
        </nav>
    </header>

    <main class="produtos-container">
        <section class="page-header">
            <h1>Nossos Produtos</h1>
            <p>Soluções inteligentes para monitoramento e eficiência energética</p>
        </section>

        <section class="product-detail">
            <div class="product-gallery">
                <div class="main-image">
                    <img src="assets/85b7fa1f-a0fd-4126-85c5-ad7c828841f7.png" alt="EnergiSmart Pro" id="main-product-image">
                </div>
                <div class="thumbnail-container">
                    <div class="thumbnail active" data-image="https://via.placeholder.com/600x400/FFC107/FFFFFF?text=EnergiSmart+Pro">
                        <img src="assets/85b7fa1f-a0fd-4126-85c5-ad7c828841f7.png" alt="Visão Geral">
                    </div>
                    <div class="thumbnail" data-image="https://via.placeholder.com/600x400/5D4037/FFFFFF?text=Painel+Traseiro">
                        <img src="assets/85b7fa1f-a0fd-4126-85c5-ad7c828841f7.png" alt="Painel Traseiro">
                    </div>
                    <div class="thumbnail" data-image="https://via.placeholder.com/600x400/2196F3/FFFFFF?text=Instalação">
                        <img src="assets/85b7fa1f-a0fd-4126-85c5-ad7c828841f7.png" alt="Instalação">
                </div>
                </div>
            </div>

            <div class="product-info">
                <h2>EnergiSmart Pro</h2>
                <div class="product-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="rating-value">4.5 (2 avaliações)</span>
                </div>
                
                <p class="product-description">
                    O EnergiSmart Pro é nosso sistema de monitoramento de energia residencial e comercial de última geração. 
                    Com sensores precisos e conectividade inteligente, você pode acompanhar seu consumo em tempo real, 
                    receber alertas de picos de energia e identificar oportunidades de economia.
                </p>
                
                <div class="product-features">
                    <h3>Características Principais</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Monitoramento em tempo real do consumo energético</li>
                        <li><i class="fas fa-check-circle"></i> Alertas personalizados para picos de consumo</li>
                        <li><i class="fas fa-check-circle"></i> Relatórios detalhados de consumo por período</li>
                        <li><i class="fas fa-check-circle"></i> Instalação simplificada sem necessidade de obras</li>
                        <li><i class="fas fa-check-circle"></i> Aplicativo móvel com interface intuitiva</li>
                    </ul>
                </div>
                
                <div class="product-specs">
                    <h3>Especificações Técnicas</h3>
                    <div class="specs-grid">
                        <div class="spec-item">
                            <span class="spec-label">Tensão de Operação</span>
                            <span class="spec-value">110V/220V</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Comunicação</span>
                            <span class="spec-value"> Wi-Fi 2.4GHz, Bluetooth</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Precisão</span>
                            <span class="spec-value">±1%</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Temperatura de Operação</span>
                            <span class="spec-value">-10°C a 50°C</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Garantia</span>
                            <span class="spec-value">3 meses</span>
                        </div>
                    </div>
                </div>
                
                <div class="product-purchase">
                    <div class="price-container">
                        
                        <span class="current-price">produto ainda não desponivel ainda não desponivel :(</span>
                       <!-- <span class="discount-badge">Economize 17%</span> -->
                    </div>
                    
                    <div class="purchase-info">
                        <p class="custom-notice">
                            <i class="fas fa-info-circle"></i> 
                            Nossos produtos são fabricados sob pedido para atender suas necessidades específicas.
                        </p>
                        
                        <div class="contact-option">
                            <h4>Entre em contato para adquirir:</h4>
                            <div class="contact-email">
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:vendas@powerion.com.br">vendas@powerion.com.br</a>
                            </div>
                            <p class="contact-description">
                                Nossa equipe entrará em contato para discutir suas necessidades e preparar uma solução personalizada.
                            </p>
                        </div>
                        
                        <button class="contact-btn" id="contact-btn">
                            <i class="fas fa-envelope"></i> Entrar em Contato
                        </button>
                    </div>
                </div>
            </div>
        </section>

    </main>


    <script src="js/produtos.js"></script>
</body>
</html>
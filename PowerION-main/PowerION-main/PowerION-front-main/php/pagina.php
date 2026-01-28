<?php
// pagina.php
session_start();
require __DIR__ . '/conexao.php';

if (!isset($_SESSION['auth_id'])) {
  header('Location: index.html');
  exit;
}

$id_usuario = $_SESSION['auth_id'];
$nome = $_SESSION['auth_nome'];

// Buscar informações adicionais do usuário
$sql_user = "SELECT email, data_cadastro, imagem_pfp FROM logins WHERE id_logins = ?";
$stmt_user = $conexao->prepare($sql_user);
$stmt_user->bind_param('i', $id_usuario);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_info = $result_user->fetch_assoc();

$email = $user_info['email'] ?? '';
$data_cadastro = $user_info['data_cadastro'] ?? '';
$imagem_pfp = $user_info['imagem_pfp'] ?? 'default.png';

// Formatar data de cadastro
if ($data_cadastro) {
    $data_formatada = date('M/Y', strtotime($data_cadastro));
} else {
    $data_formatada = 'Jan/2023';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - powerION</title>
    <link rel="icon" type="image/png" href="../assets/power.png">
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/perfil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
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
            <h1>Bem Vindo <?php echo htmlspecialchars($_SESSION['auth_nome'] ?? 'Usuário'); ?> seu perfil Poweríon</h1>
        </div>
        <nav>
            <ul>
                <li><a href="../principal.php">Página Inicial</a></li>
                <li><a href="../alertas.html">Alertas Ativos</a></li>
                <li><a href="../sobre.html">Sobre</a></li>
                <li><a href="../configuraçoes.php">Configurações</a></li>
                <li><a href="../chat-bot.html">Chatbot</a></li>
                <li><a href="#" class="active">Perfil</a></li>
                <li><a href="../mapa.html">Mapa</a></li>
                <li><a href="../produtos.php" >Produtos</a></li>
                <li><a href="logout.php">Sair</a></li>
            </ul>
        </nav>
    </header>

    <main class="perfil-container">
        <section class="perfil-header">
            <div class="avatar">
                <img src="../uploads/<?php echo htmlspecialchars($imagem_pfp); ?>" alt="Avatar" style="width: 100px; height: 100px; border-radius: 50%;">
                <button class="edit-avatar" onclick="document.getElementById('uploadImagem').click()">Alterar</button>
                <input type="file" id="uploadImagem" style="display: none;" accept="image/*" onchange="alterarImagem(this)">
            </div>

            <div class="perfil-info">
                <h1 id="nome-usuario"><?php echo htmlspecialchars($nome); ?></h1>
                <p id="email-usuario"><?php echo htmlspecialchars($email); ?></p>
                <p id="localizacao-usuario">Recife, PE</p>
                <div class="status-conta">
                    <span class="status-badge"><i class="fas fa-check-circle"></i> Conta verificada</span>
                    <span class="membro-desde">Membro desde: <span id="data-cadastro"><?php echo $data_formatada; ?></span></span>
                </div>
            </div>
        </section>

        <section class="perfil-content">
            <div class="perfil-card">
                <h2>Minhas Localizações</h2>
                <div class="locais-list" id="locais-cadastrados">
                    <!-- Locais serão carregados via JavaScript -->
                    <div class="loading">Carregando locais...</div>
                </div>
            </div>

            <div class="perfil-card">
                <h2>Minhas Estatísticas</h2>
                <div class="estatisticas-grid" id="estatisticas-container">
                    <!-- Estatísticas serão carregadas via JavaScript -->
                    <div class="loading">Carregando estatísticas...</div>
                </div>
            </div>

            <div class="perfil-card">
                <h2>Histórico Recente</h2>
                <div class="historico-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Local</th>
                                <th>Data</th>
                                <th>Duração</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="historico-body">
                            <!-- Histórico será carregado via JavaScript -->
                            <tr>
                                <td colspan="4" style="text-align: center;">Carregando histórico...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Funções para gerenciar locais
        let locaisCadastrados = [];

        // Carregar locais, estatísticas e histórico ao abrir a página
        document.addEventListener('DOMContentLoaded', function() {
            carregarLocais();
            carregarEstatisticas();
            carregarHistorico();
            updateDateTime();
            setInterval(updateDateTime, 1000);
        });

        async function carregarLocais() {
            try {
                const response = await fetch('carregar_locais.php');
                locaisCadastrados = await response.json();
                exibirLocais();
            } catch (error) {
                console.error('Erro ao carregar locais:', error);
                document.getElementById('locais-cadastrados').innerHTML = 
                    '<div class="error">Erro ao carregar locais. Tente novamente.</div>';
            }
        }

        function exibirLocais() {
            const container = document.getElementById('locais-cadastrados');
            
            if (locaisCadastrados.length === 0) {
                container.innerHTML = `
                    <div class="no-data">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>Nenhum local cadastrado</p>
                    </div>
                `;
            } else {
                container.innerHTML = '';
                locaisCadastrados.forEach(local => {
                    const localItem = document.createElement('div');
                    localItem.className = 'local-item';
                    localItem.innerHTML = `
                        <i class="fas fa-${getIconePorTipo(local.tipo_local)}"></i>
                        <div class="local-info">
                            <h3>${escapeHtml(local.nome_local)}</h3>
                            <p>${escapeHtml(local.endereco || 'Endereço não informado')}</p>
                        </div>
                        <div class="local-actions">
                            <button onclick="editarLocal(${local.id_local})" class="btn-edit" title="Editar">✏️</button>
                            <button onclick="excluirLocal(${local.id_local})" class="btn-delete" title="Excluir">🗑️</button>
                        </div>
                    `;
                    container.appendChild(localItem);
                });
            }

            // Adicionar botão de adicionar local
            const addButton = document.createElement('button');
            addButton.className = 'add-local primary-btn';
            addButton.innerHTML = '<i class="fas fa-plus"></i> Adicionar Local';
            addButton.onclick = mostrarModalLocal;
            container.appendChild(addButton);
        }

        async function excluirLocal(id_local) {
            if (!confirm('Tem certeza que deseja excluir este local?')) {
                return;
            }

            try {
                const response = await fetch('excluir_local.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id_local: id_local })
                });

                const resultado = await response.json();
                
                if (resultado.success) {
                    carregarLocais();
                } else {
                    alert('Erro ao excluir local: ' + resultado.message);
                }
            } catch (error) {
                console.error('Erro:', error);
                alert('Erro ao conectar com o servidor');
            }
        }

        function editarLocal(id_local) {
            const local = locaisCadastrados.find(l => l.id_local === id_local);
            if (!local) return;

            mostrarModalLocal(local);
        }

        function mostrarModalLocal(localExistente = null) {
            const modal = document.createElement('div');
            modal.className = 'modal';
            modal.innerHTML = `
                <div class="modal-content">
                    <h2>${localExistente ? 'Editar' : 'Adicionar'} Local</h2>
                    <form id="formLocal">
                        <input type="hidden" name="id_local" value="${localExistente ? localExistente.id_local : ''}">
                        <div class="input-group">
                            <label>Nome do Local:</label>
                            <input type="text" name="nome_local" value="${localExistente ? escapeHtml(localExistente.nome_local) : ''}" required>
                        </div>
                        <div class="input-group">
                            <label>Tipo:</label>
                            <select name="tipo_local" required>
                                <option value="casa" ${localExistente && localExistente.tipo_local === 'casa' ? 'selected' : ''}>Casa</option>
                                <option value="trabalho" ${localExistente && localExistente.tipo_local === 'trabalho' ? 'selected' : ''}>Trabalho</option>
                                <option value="escola" ${localExistente && localExistente.tipo_local === 'escola' ? 'selected' : ''}>Escola</option>
                                <option value="outro" ${localExistente && localExistente.tipo_local === 'outro' ? 'selected' : ''}>Outro</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Endereço:</label>
                            <textarea name="endereco">${localExistente ? escapeHtml(localExistente.endereco || '') : ''}</textarea>
                        </div>
                        <div class="input-group">
                            <label>Coordenadas (opcional):</label>
                            <input type="text" name="latitude" placeholder="Latitude" value="${localExistente ? localExistente.latitude || '' : ''}">
                            <input type="text" name="longitude" placeholder="Longitude" value="${localExistente ? localExistente.longitude || '' : ''}">
                        </div>
                        <div class="modal-buttons">
                            <button type="button" onclick="fecharModal()">Cancelar</button>
                            <button type="submit">${localExistente ? 'Atualizar' : 'Salvar'}</button>
                        </div>
                    </form>
                </div>
            `;

            document.body.appendChild(modal);

            // Configurar submit do formulário
            document.getElementById('formLocal').onsubmit = (e) => salvarLocal(e, localExistente);
        }

        async function salvarLocal(e, localExistente = null) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const dados = {
                nome_local: formData.get('nome_local'),
                tipo_local: formData.get('tipo_local'),
                endereco: formData.get('endereco'),
                latitude: parseFloat(formData.get('latitude')) || null,
                longitude: parseFloat(formData.get('longitude')) || null
            };

            if (localExistente) {
                dados.id_local = localExistente.id_local;
            }

            try {
                const response = await fetch('salvar_local.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dados)
                });

                const resultado = await response.json();
                
                if (resultado.success) {
                    fecharModal();
                    carregarLocais();
                } else {
                    alert('Erro ao salvar local: ' + resultado.message);
                }
            } catch (error) {
                console.error('Erro:', error);
                alert('Erro ao conectar com o servidor');
            }
        }

        async function carregarEstatisticas() {
            try {
                const response = await fetch('estatisticas_usuario.php');
                const estatisticas = await response.json();
                exibirEstatisticas(estatisticas);
            } catch (error) {
                console.error('Erro ao carregar estatísticas:', error);
                document.getElementById('estatisticas-container').innerHTML = 
                    '<div class="error">Erro ao carregar estatísticas</div>';
            }
        }

        function exibirEstatisticas(estatisticas) {
            const container = document.getElementById('estatisticas-container');
            container.innerHTML = `
                <div class="estatistica-item">
                    <i class="fas fa-bolt"></i>
                    <div>
                        <h3>Tempo sem energia</h3>
                        <div class="valor">${estatisticas.tempo_sem_energia}h</div>
                        <div class="periodo">Total</div>
                    </div>
                </div>
                <div class="estatistica-item">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <h3>Quedas registradas</h3>
                        <div class="valor">${estatisticas.quedas_registradas}</div>
                        <div class="periodo">Alertas criados</div>
                    </div>
                </div>
                <div class="estatistica-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Tempo médio</h3>
                        <div class="valor">${estatisticas.tempo_medio}h</div>
                        <div class="periodo">Por queda</div>
                    </div>
                </div>
                <div class="estatistica-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Local mais afetado</h3>
                        <div class="valor">${escapeHtml(estatisticas.local_mais_afetado)}</div>
                        <div class="periodo">Com mais alertas</div>
                    </div>
                </div>
            `;
        }

        async function carregarHistorico() {
            try {
                const response = await fetch('historico_alertas.php');
                const historico = await response.json();
                exibirHistorico(historico);
            } catch (error) {
                console.error('Erro ao carregar histórico:', error);
                document.getElementById('historico-body').innerHTML = 
                    '<tr><td colspan="4" style="text-align: center;">Erro ao carregar histórico</td></tr>';
            }
        }

        function exibirHistorico(historico) {
            const tbody = document.getElementById('historico-body');
            
            if (historico.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" style="text-align: center;">Nenhum alerta registrado</td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = '';
            historico.forEach(alerta => {
                const data = new Date(alerta.data_alerta);
                const dataFormatada = data.toLocaleDateString('pt-BR');
                const horaFormatada = data.toLocaleTimeString('pt-BR');
                
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${escapeHtml(alerta.local)}</td>
                    <td>${dataFormatada} ${horaFormatada}</td>
                    <td>${alerta.duracao || 'N/A'}</td>
                    <td>
                        <span class="status-badge ${alerta.status === 'ativo' ? 'resolved' : ''}">
                            ${alerta.status === 'ativo' ? 'Ativo' : 'Resolvido'}
                        </span>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function getIconePorTipo(tipo) {
            const icones = {
                'casa': 'home',
                'trabalho': 'briefcase',
                'escola': 'graduation-cap',
                'outro': 'map-marker-alt'
            };
            return icones[tipo.toLowerCase()] || 'map-marker-alt';
        }

        function fecharModal() {
            const modal = document.querySelector('.modal');
            if (modal) {
                modal.remove();
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Função para alterar imagem de perfil
        async function alterarImagem(input) {
            if (input.files && input.files[0]) {
                const formData = new FormData();
                formData.append('imagem_pfp', input.files[0]);

                try {
                    const response = await fetch('alterar_imagem.php', {
                        method: 'POST',
                        body: formData
                    });

                    const resultado = await response.json();
                    
                    if (resultado.success) {
                        // Recarregar a página para mostrar a nova imagem
                        location.reload();
                    } else {
                        alert('Erro ao alterar imagem: ' + resultado.message);
                    }
                } catch (error) {
                    console.error('Erro:', error);
                    alert('Erro ao conectar com o servidor');
                }
            }
        }

        function updateDateTime() {
            const now = new Date();
            const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('pt-BR', optionsDate);
            document.getElementById('current-time').textContent = now.toLocaleTimeString('pt-BR');
        }
    </script>

    <style>
        .loading, .error, .no-data {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .no-data i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 1rem;
        }

        .error {
            color: #d32f2f;
        }

        .local-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-edit, .btn-delete {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.3rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .btn-edit:hover {
            background-color: rgba(76, 175, 80, 0.2);
        }

        .btn-delete:hover {
            background-color: rgba(244, 67, 54, 0.2);
        }

        .estatistica-item .valor {
            margin: 0.2rem 0 0;
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-dark);
        }

        .estatistica-item .periodo {
            margin: 0.2rem 0 0;
            font-size: 0.8rem;
            color: var(--gray-dark);
        }

        .status-badge.resolved {
            background-color: var(--success);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
        }

        .input-group {
            margin-bottom: 1rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .input-group input,
        .input-group select,
        .input-group textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
    </style>
</body>
</html>
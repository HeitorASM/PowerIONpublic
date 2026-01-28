// Atualizar hora do rodapé
document.addEventListener("DOMContentLoaded", () => {
    const atualizacao = document.getElementById("ultimaAtualizacao");
    const agora = new Date().toLocaleString("pt-BR");
    atualizacao.textContent = `Última atualização: ${agora}`;
});

// Lógica de cadastro de local
document.getElementById("formCadastro").addEventListener("submit", function (e) {
    e.preventDefault();
    const local = document.getElementById("local").value;
    const regiao = document.getElementById("regiao").value;
    const tabela = document.getElementById("alerta-tabela");

    const novaLinha = document.createElement("tr");
    novaLinha.innerHTML = `
        <td>${local}</td>
        <td>${new Date().toLocaleString("pt-BR")}</td>
        <td>Indefinido</td>
        <td>Registrado</td>
    `;
    tabela.appendChild(novaLinha);

    document.getElementById("mensagem-sucesso").textContent = `Local "${local}" cadastrado com sucesso!`;
    this.reset();
});

// Gráfico com Chart.js
const ctx = document.getElementById('graficoQuedas').getContext('2d');
const graficoQuedas = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Centro', 'Industrial', 'Jardim', 'Zona Norte', 'Zona Sul'],
        datasets: [{
            label: 'Horas sem energia',
            data: [3.5, 16.75, 2.25, 4, 6],
            backgroundColor: [
                '#F44336',
                '#FFC107',
                '#2196F3',
                '#4CAF50',
                '#9C27B0'
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: context => `${context.parsed.y} horas`
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Duração (h)'
                }
            }
        }
    }
});

// o sistema do mapa e uma simulçao não tem oque faz o o ping Real
document.addEventListener("DOMContentLoaded", () => {
    const mapa = L.map('mapa').setView([-8.047562, -34.877002], 12); // Coordenadas de Recife
    
    // Adicionar camada do mapa
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(mapa);
    
    // Dados mockados para a região metropolitana de PE
    const locaisEnergia = [
        { nome: "Boa Viagem", lat: -8.1198, lng: -34.9050, status: "com-energia" },
        { nome: "Boa Vista", lat: -8.0618, lng: -34.8889, status: "sem-energia" },
        { nome: "Casa Amarela", lat: -8.0339, lng: -34.9188, status: "com-energia" },
        { nome: "Cordeiro", lat: -8.0589, lng: -34.9228, status: "manutencao" },
        { nome: "Pina", lat: -8.0869, lng: -34.8928, status: "com-energia" },
        { nome: "Santo Amaro", lat: -8.0619, lng: -34.8808, status: "sem-energia" },
        { nome: "Várzea", lat: -8.0499, lng: -34.9468, status: "com-energia" },
        { nome: "Olinda Centro", lat: -8.0089, lng: -34.8550, status: "com-energia" },
        { nome: "Jaboatão Centro", lat: -8.1128, lng: -35.0148, status: "manutencao" },
        { nome: "Paulista Norte", lat: -7.9408, lng: -34.8728, status: "sem-energia" }
    ];
    
    // Adicionar marcadores ao mapa
    locaisEnergia.forEach(local => {
        let corIcone;
        let iconeTexto;
        
        switch(local.status) {
            case "com-energia":
                corIcone = "#4CAF50";
                iconeTexto = "✔";
                break;
            case "sem-energia":
                corIcone = "#F44336";
                iconeTexto = "✖";
                break;
            case "manutencao":
                corIcone = "#FFC107";
                iconeTexto = "⚙";
                break;
        }
        
        const icone = L.divIcon({
            className: 'custom-icon',
            html: `<div style="background-color: ${corIcone}; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">${iconeTexto}</div>`,
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });
        
        const marcador = L.marker([local.lat, local.lng], { icon: icone }).addTo(mapa);
        marcador.bindPopup(`<b>${local.nome}</b><br>Status: ${formatarStatus(local.status)}`);
    });
    
    // Atualizar lista de locais afetados
    const locaisAfetados = document.getElementById("locais-afetados");
    const locaisSemEnergia = locaisEnergia.filter(local => local.status !== "com-energia");
    
    if (locaisSemEnergia.length > 0) {
        locaisSemEnergia.forEach(local => {
            const localCard = document.createElement("div");
            localCard.className = `local-card ${local.status === "sem-energia" ? "sem-energia" : "manutencao"}`;
            
            localCard.innerHTML = `
                <h3>${local.nome}</h3>
                <p><strong>Status:</strong> ${formatarStatus(local.status)}</p>
                <p><strong>Última atualização:</strong> ${new Date().toLocaleString("pt-BR")}</p>
            `;
            
            locaisAfetados.appendChild(localCard);
        });
    } else {
        locaisAfetados.innerHTML = '<p class="sem-resultados">Nenhum local afetado no momento.</p>';
    }
    
    // Função para formatar o status
    function formatarStatus(status) {
        switch(status) {
            case "com-energia": return "Com energia";
            case "sem-energia": return "Sem energia";
            case "manutencao": return "Em manutenção";
            default: return status;
        }
    }
    
    // Filtros
    document.getElementById("aplicar-filtro-mapa").addEventListener("click", aplicarFiltrosMapa);
    
    function aplicarFiltrosMapa() {
        const cidade = document.getElementById("cidade-filtro").value;
        const status = document.getElementById("status-filtro").value;

        console.log(`Filtrando por: Cidade=${cidade}, Status=${status}`);
        alert(`Filtros aplicados:\nCidade: ${cidade}\nStatus: ${status}`);
    }
});
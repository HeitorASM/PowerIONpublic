    document.addEventListener("DOMContentLoaded", () => {
            // Atualiza data e hora da última atualização
            const atualizacao = document.getElementById("ultimaAtualizacao");
            const agora = new Date().toLocaleString("pt-BR");
            atualizacao.textContent = `Última atualização: ${agora}`;

            // Animação de entrada para as seções
            const sections = document.querySelectorAll('main section');
            sections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, 200 * (index + 1));
            });

            // Efeito especial no título da equipe
            const teamTitle = document.querySelector('#equipe h2');
            teamTitle.addEventListener('click', () => {
                teamTitle.style.color = '#FFA000';
                setTimeout(() => {
                    teamTitle.style.color = '';
                }, 1000);
            });
            
            // Inicializa os membros da equipe (fechados por padrão)
            const teamMembers = document.querySelectorAll('.team-member');
            teamMembers.forEach(member => {
                member.classList.remove('expanded');
            });
            
            // Destaca a página atual no menu de navegação
            highlightCurrentPage();
        });

        // Função para expandir/recolher informações do membro
        function toggleMember(element) {
            // Fecha todos os outros membros expandidos
            const allMembers = document.querySelectorAll('.team-member');
            allMembers.forEach(member => {
                if (member !== element && member.classList.contains('expanded')) {
                    member.classList.remove('expanded');
                }
            });
            
            // Alterna o estado do membro clicado
            element.classList.toggle('expanded');
        }

        // Destaca a página atual no menu de navegação
        function highlightCurrentPage() {
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage || (currentPage === '' && linkPage === 'principal.php')) {
                    link.classList.add('active');
                    link.style.fontWeight = 'bold';
                }
            });
        }
// produtos.js - Funcionalidades para a página de produtos

document.addEventListener("DOMContentLoaded", function() {
    // Atualizar data e hora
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
    
    // Trocar imagem principal ao clicar nas miniaturas
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.getElementById('main-product-image');
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            const newImageSrc = this.getAttribute('data-image');
            mainImage.src = newImageSrc;
            
            // Atualizar classe ativa
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Botão de contato
    const contactBtn = document.getElementById('contact-btn');
    if (contactBtn) {
        contactBtn.addEventListener('click', function() {
            const email = 'vendas@powerion.com.br';
            const subject = 'Interesse no produto EnergiSmart Pro';
            const body = 'Olá, gostaria de mais informações sobre o EnergiSmart Pro e como adquiri-lo.';
            
            window.location.href = `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        });
    }
    
    // Animações de entrada
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);
    
    // Observar elementos para animação
    document.querySelectorAll('.product-detail, .related-products').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
    
    // Adicionar classe para animação
    const animateIn = function() {
        this.classList.add('animate-in');
    };
    
    // Definir método animate-in
    Element.prototype.animateIn = animateIn;
    NodeList.prototype.animateIn = function() {
        this.forEach(el => el.animateIn());
    };
});

// Efeito de animação quando os elementos entram na viewport
window.addEventListener('load', function() {
    const animatedElements = document.querySelectorAll('.product-detail, .related-card');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
    
    const scrollHandler = function() {
        animatedElements.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }
        });
    };
    
    window.addEventListener('scroll', scrollHandler);
    scrollHandler(); // Executar uma vez ao carregar
});
<footer class="main-footer">
    <div class="footer-container">
        <hr class="footer-divider">
        
        <div class="footer-content">
            <p>Copyright &copy; <?php echo date("Y"); ?> Atman | Criado por <strong>Atman Tecnologia</strong></p>
            
            <div class="footer-social">
                <a href="https://www.instagram.com/atmantecnologia/" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>
</footer>

<a href="https://wa.me/5524981086306" class="whatsapp-float" target="_blank" aria-label="Fale conosco pelo WhatsApp">
    <i class="fab fa-whatsapp"></i>
    <span class="tooltip-whatsapp">Fale Conosco</span>
</a>

<script>
    // Gerenciamento do Menu Mobile
    const btnMobile = document.getElementById('btn-mobile');

    function toggleMenu(event) {
        if (event.type === 'touchstart') event.preventDefault();
        const nav = document.querySelector('.nav-menu'); // Seleciona o container do menu
        const list = document.querySelector('.nav-list');
        list.classList.toggle('active'); // Abre a lista
        
        // Opcional: muda o ícone de barras para um "X"
        const icon = btnMobile.querySelector('i');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-xmark');
    }

    btnMobile.addEventListener('click', toggleMenu);
    btnMobile.addEventListener('touchstart', toggleMenu);

    // Efeito de mudar o header ao rolar a página
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.main-header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
</script>
</body>
</html>
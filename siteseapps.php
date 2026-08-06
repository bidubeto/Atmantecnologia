<?php 
// 1. IMPORTANTE: Não definimos $header_class para manter o padrão das páginas internas.
require 'header.php'; 
?>

<main class="page-content-wrapper">
    
    <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
        <h1 style="color: #1e3a8a; font-size: 2.5rem; font-weight: 700;">Sites e Aplicativos</h1>
        <p style="color: #666; max-width: 600px; margin: 10px auto 0;">Soluções digitais sob medida para o seu negócio.</p>
    </div>

    <div class="about-content-container" style="max-width: 1200px; margin: 60px auto; padding: 0 20px;">
        
        <div class="story-block" style="display: flex; gap: 50px; align-items: center; flex-wrap: wrap;">
            
            <div class="story-text" style="flex: 1; min-width: 300px;">
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    Transforme suas ideias em realidade digital! Nós desenvolvemos <strong>sites e aplicativos personalizados</strong>, modernos e altamente funcionais, projetados para atender às necessidades do seu negócio ou projeto. 
                </p>
                
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    Com um design intuitivo e tecnologias de ponta, garantimos uma experiência excepcional para seus usuários, seja em plataformas web ou mobile. Nosso processo inclui análise de requisitos, prototipagem, desenvolvimento e suporte contínuo.
                </p>
                
                <p style="color: #444; line-height: 1.8; font-size: 1.1rem;">
                    Garantimos que seu site ou app não apenas impressione, mas também entregue resultados reais. Potencialize sua presença online e alcance novos patamares com soluções digitais sob medida!
                </p>

                <div style="margin-top: 30px;">
                    <a href="contato.php" style="display: inline-block; background: #1e3a8a; color: #fff; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s; box-shadow: 0 4px 15px rgba(30, 58, 138, 0.2);">
                        Fazer Orçamento
                    </a>
                </div>
            </div>
            
            <div class="story-image" style="flex: 1; min-width: 300px;">
                <img src="assets/siteseapps.jpg" alt="Desenvolvimento de Sites" style="width: 100%; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
            </div>
            
        </div>
    </div>

    <section class="cta-blue" style="background: #1e3a8a; padding: 80px 0; text-align: center; color: #fff; margin-top: 60px;">
        <div class="cta-inner" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <h2 style="font-size: 2rem; margin-bottom: 20px;">Precisa de uma solução exclusiva?</h2>
            <p style="margin-bottom: 30px; opacity: 0.9;">Estamos prontos para codificar o futuro da sua empresa.</p>
            <a href="contato.php" style="display: inline-block; background: #fff; color: #1e3a8a; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">Entre em Contato</a>
        </div>
    </section>

</main>

<?php 
// 2. Inclui o rodapé padrão com o botão de WhatsApp
require 'footer.php'; 
?>
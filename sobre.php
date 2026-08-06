<?php 
// 1. IMPORTANTE: Não definimos a $header_class como 'header-home'.
// Assim, o header.php assumirá automaticamente o fundo branco e letras azuis.
require 'header.php'; 
?>

<main class="page-content-wrapper">
    
    <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
        <h1 style="color: #1e3a8a; font-size: 2.5rem; font-weight: 700;">Nossa História</h1>
        <p style="color: #666; max-width: 600px; margin: 10px auto 0;">Conheça a trajetória da Atman e nosso compromisso com a inovação.</p>
    </div>

    <div class="about-content-container" style="max-width: 1200px; margin: 60px auto; padding: 0 20px;">
        
        <div class="story-block" style="display: flex; gap: 50px; align-items: center; flex-wrap: wrap;">
            
            <div class="story-text" style="flex: 1; min-width: 300px;">
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    A <strong>Atman</strong> tem sido uma referência em soluções tecnológicas personalizadas, atuando em diversos setores, como comercial, industrial, público, residencial, e de serviços. Nossa trajetória é marcada pela dedicação em transformar ideias em realidade, utilizando a tecnologia como ferramenta estratégica para impulsionar resultados e conectar negócios ao futuro.
                </p>
                
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    Nós acreditamos que cada desafio é uma oportunidade para inovar. Oferecemos consultoria especializada e desenvolvemos ferramentas que não apenas resolvem problemas atuais, mas também preparam nossos clientes para as demandas de amanhã. Nosso compromisso é com a excelência, segurança e resultados mensuráveis.
                </p>
                
                <p style="color: #444; line-height: 1.8; font-size: 1.1rem;">
                    Nossa equipe é formada por especialistas apaixonados por tecnologia e inovação, prontos para oferecer o suporte e as soluções que o seu negócio precisa para se destacar no mercado.
                </p>
            </div>
            
            <div class="story-image" style="flex: 1; min-width: 300px;">
                <img src="assets/sobreimagem.jpg" alt="Equipe Atman" class="story-img" style="width: 100%; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
            </div>
            
        </div>
    </div>

    <section class="cta-blue" style="background: #1e3a8a; padding: 80px 0; text-align: center; color: #fff; margin-top: 60px;">
        <div class="cta-inner" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <h2 style="font-size: 2rem; margin-bottom: 20px;">Pronto para levar sua tecnologia ao próximo nível?</h2>
            <p style="margin-bottom: 30px; opacity: 0.9;">Fale conosco e descubra como a Atman pode transformar seus desafios em vantagens competitivas.</p>
            <a href="contato.php" class="btn-white" style="display: inline-block; background: #fff; color: #1e3a8a; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">Entre em Contato</a>
        </div>
    </section>

</main>

<?php 
// Inclui o rodapé padrão (que já deve ter o botão do WhatsApp)
require 'footer.php'; 
?>
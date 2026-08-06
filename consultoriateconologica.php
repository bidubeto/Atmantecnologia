<?php 
// 1. O segredo: Chamamos o arquivo central que já tem o Menu, Logo e Fontes.
// Como não definimos $header_class, ele puxa o estilo branco (claro) por padrão.
require 'header.php'; 
?>

<main class="page-content-wrapper">
    
    <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
        <h1 style="color: #1e3a8a; font-size: 2.5rem; font-weight: 700;">Consultoria Tecnológica</h1>
        <p style="color: #666; max-width: 600px; margin: 10px auto 0;">Transformação digital e estratégia para o seu negócio decolar.</p>
    </div>

    <div class="about-content-container" style="max-width: 1200px; margin: 60px auto; padding: 0 20px;">
        
        <div class="story-block" style="display: flex; gap: 50px; align-items: center; flex-wrap: wrap;">
            
            <div class="story-text" style="flex: 1; min-width: 300px;">
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    <strong>Inovação e eficiência ao alcance do seu negócio!</strong> Na Atman, oferecemos serviços de consultoria tecnológica para empresas que desejam otimizar processos, integrar novas tecnologias e se destacar no mercado.
                </p>
                
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    Nossa equipe analisa suas necessidades, identifica oportunidades de melhoria e propõe soluções personalizadas, desde a implementação de ferramentas digitais até a transformação de modelos de negócios.
                </p>
                
                <p style="color: #444; line-height: 1.8; font-size: 1.1rem;">
                    Com um olhar estratégico e técnico, ajudamos você a tomar decisões informadas, reduzir custos e aumentar a produtividade. Conte conosco para levar sua empresa ao próximo nível tecnológico!
                </p>

                <div style="margin-top: 30px;">
                    <a href="contato.php" style="display: inline-block; background: #1e3a8a; color: #fff; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s; box-shadow: 0 4px 15px rgba(30, 58, 138, 0.2);">
                        Solicitar Consultoria
                    </a>
                </div>
            </div>
            
            <div class="story-image" style="flex: 1; min-width: 300px;">
                <img src="assets/consultoriatecnologica.jpg" alt="Consultoria Estratégica" style="width: 100%; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
            </div>
            
        </div>
    </div>

    <section style="background: #f0f4f8; padding: 60px 0; text-align: center; margin-top: 60px;">
        <div style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <h2 style="color: #1e3a8a; font-size: 1.8rem; margin-bottom: 15px;">Decisões inteligentes, resultados reais.</h2>
            <p style="color: #555;">Agende uma conversa com nossos especialistas e descubra o potencial oculto da sua empresa.</p>
        </div>
    </section>

</main>

<?php 
// 2. Chamamos o Rodapé central que encerra as tags </body> e </html>
require 'footer.php'; 
?>      
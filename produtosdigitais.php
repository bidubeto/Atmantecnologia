<?php 
// 1. Chama o topo do site (Logo, Menu corrigido com ChatBot e CSS)
require 'header.php'; 
?>

<main class="page-content-wrapper">
    
    <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
        <h1 style="color: #1e3a8a; font-size: 2.5rem; font-weight: 700;">Produtos Digitais</h1>
        <p style="color: #2a61a8; font-size: 1.1rem; margin-top: 10px;">Transforme seu conhecimento em um ativo de alto valor.</p>
    </div>

    <div class="about-content-container" style="max-width: 1200px; margin: 60px auto; padding: 0 20px;">
        
        <div class="story-block" style="display: flex; gap: 50px; align-items: center; flex-wrap: wrap;">
            
            <div class="story-text" style="flex: 1; min-width: 300px;">
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    Seu conhecimento merece ser compartilhado de forma impactante! Na <strong>Atman</strong>, ajudamos você a transformar suas ideias em <strong>produtos digitais de alto valor</strong>, como ebooks, cursos online e infoprodutos.
                </p>
                
                <p style="color: #444; line-height: 1.8; margin-bottom: 20px; font-size: 1.1rem;">
                    Nossa equipe especializada cuida de toda a arquitetura do projeto: desde o planejamento do conteúdo e design até a estruturação da plataforma de venda. Criamos materiais didáticos, envolventes e prontos para gerar receita.
                </p>
                
                <p style="color: #444; line-height: 1.8; font-size: 1.1rem;">
                    Oferecemos soluções completas para você monetizar seu expertise com qualidade técnica e eficiência. Garanta que seu produto se destaque em um mercado competitivo com o suporte da Atman.
                </p>

                <div style="margin-top: 30px;">
                    <a href="contato.php" style="display: inline-block; background: #1e3a8a; color: #fff; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s; box-shadow: 0 4px 15px rgba(30, 58, 138, 0.2);">
                        Fazer Orçamento
                    </a>
                </div>
            </div>
            
            <div class="story-image" style="flex: 1; min-width: 300px;">
                <img src="assets/produtosdigitais.jpg" alt="Criação de Infoprodutos" style="width: 100%; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
            </div>
            
        </div>
    </div>

    <section style="background: #1e3a8a; padding: 70px 0; text-align: center; color: #fff; margin-top: 60px;">
        <div style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <h2 style="font-size: 2.2rem; margin-bottom: 20px;">Pronto para monetizar sua expertise?</h2>
            <p style="margin-bottom: 30px; opacity: 0.9;">Do planejamento à primeira venda, a Atman é sua parceira tecnológica.</p>
            <a href="contato.php" style="display: inline-block; background: #fff; color: #1e3a8a; padding: 15px 40px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">Começar Projeto Agora</a>
        </div>
    </section>

</main>

<?php 
// 2. Chama o rodapé (encerra body, html e inclui botão do WhatsApp)
require 'footer.php'; 
?>
<?php 
// 1. IMPORTANTE: Seguindo o padrão das outras, não definimos $header_class.
// O header.php cuidará do visual branco/azul automaticamente.
require 'header.php'; 

// Configurações de Links (Substitua pelos seus links reais da Kirvano)
$link_ebook_formatar = "https://buy.stripe.com/test_fZueVd7mXbNG56C2OsaR200";
$link_ebook_gestao   = "https://kirvano.com/seu-link-aqui";
?>

<main class="page-content-wrapper">
    
    <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
        <h1 style="color: #1e3a8a; font-size: 2.5rem; font-weight: 700;">Ebook's</h1>
        <p style="color: #2a61a8; font-size: 1.1rem; margin-top: 10px;">
            Conhecimento prático e direto para dominar a tecnologia.
        </p>
    </div>

    <div class="ebooks-content-container" style="max-width: 1200px; margin: 60px auto; padding: 0 20px;">
        
        <div style="display: flex; gap: 40px; flex-wrap: wrap; justify-content: center;">
            
            <div class="ebook-card" style="flex: 1; min-width: 300px; max-width: 500px; background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eee;">
                <div style="background: #f0f4f8; padding: 30px; text-align: center;">
                    <img src="assets/COMO-FORMATAR-O-COMPUTADOR.png" alt="Ebook Formatação" style="max-width: 100%; height: 300px; object-fit: contain; border-radius: 8px; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                </div>
                <div style="padding: 30px;">
                    <h2 style="color: #1e3a8a; font-size: 1.4rem; margin-bottom: 15px;">Como formatar computador rápido e prático</h2>
                    <p style="color: #444; line-height: 1.6; margin-bottom: 20px;">
                        Aprenda a formatar computadores e notebooks em menos de uma hora, com ou sem Pen Drive/CD. Ideal para quem busca rapidez e eficiência.
                    </p>
                    <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #eee; padding-top: 20px;">
                        <span style="font-size: 1.6rem; font-weight: 800; color: #1e3a8a;">R$ 29,90</span>
                        <a href="<?php echo $link_ebook_formatar; ?>" target="_blank" style="background: #1e3a8a; color: #fff; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">Comprar Agora</a>
                    </div>
                </div>
            </div>

           

        </div>
    </div>

    <section class="cta-blue" style="background: #1e3a8a; padding: 80px 0; text-align: center; color: #fff; margin-top: 60px;">
        <div class="cta-inner" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
            <h2 style="font-size: 2rem; margin-bottom: 20px;">Dúvidas sobre nossos materiais?</h2>
            <p style="margin-bottom: 30px; opacity: 0.9;">Nossa equipe técnica está disponível para ajudar você a escolher o melhor conteúdo.</p>
            <a href="contato.php" class="btn-white" style="display: inline-block; background: #fff; color: #1e3a8a; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">Falar com Suporte</a>
        </div>
    </section>

</main>

<?php 
// 3. Finaliza com o rodapé padrão
require 'footer.php'; 
?>
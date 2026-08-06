<?php 
require_once 'db_connection.php';
$header_class = 'header-home'; 
$page_title = 'Atman Tecnologia | Home';
require 'header.php'; 
?>

<main>
    <section class="hero-section">
        <div class="hero-content">
            <h1>Gerando value através da tecnologia</h1>
            <p>Transformamos ideias em soluções tecnológicas que impulsionam o seu negócio.</p>
        </div>
    </section>

    <section class="section-padding clients-section">
        <h2 style="text-align:center; margin-bottom: 40px; color: #1e3a8a;">Nossos clientes e parceiros</h2>
        <div class="container-grid grid-4">
            <div class="card-item">
                <img src="assets/negociolocal.png" alt="Negócio local">
                <h3>Negócio local</h3>
                <p>Aumente o alcance do seu negócio local e melhore o seu faturamento.</p>
            </div>
            <div class="card-item">
                <img src="assets/lojaonline.png" alt="Loja Online">
                <h3>Loja Online</h3>
                <p>Aprimore a experiência dos usuários com uma loja online.</p>
            </div>
            <div class="card-item">
                <img src="assets/prestadorservico.png" alt="Prestador de Serviço">
                <h3>Prestador de Serviço</h3>
                <p>Alcance pessoas do mundo inteiro que precisam do seus serviços.</p>
            </div>
            <div class="card-item">
                <img src="assets/portifolio.png" alt="Portfólio">
                <h3>Portfólio</h3>
                <p>Crie um portfólio único e exclusivo que transborde personalidade.</p>
            </div>
        </div>
    </section>

    <section class="section-padding services-section" style="background-color: #f0f4f8;">
        <h2 style="text-align:center; margin-bottom: 50px; color: #1e3a8a; font-size: 2.5rem; border-bottom: 2px solid #3b82f6; display: table; margin: 0 auto 50px;">Nossos serviços</h2>
        <div class="container-grid grid-3">
            <div class="service-card-modern">
                <img src="assets/siteseaplicativos.png" alt="Sites e Aplicativos">
                <h3>Sites e aplicativos</h3>
                <p>Transforme suas ideias em realidade! Desenvolvemos sites institucionais modernos e apps personalizados.</p>
                <a href="siteseapps.php" class="btn-ver-mais">Ver Mais</a>
            </div>
            <div class="service-card-modern">
                <img src="assets/produtosdigitais.png" alt="Produtos Digitais">
                <h3>Produtos digitais</h3>
                <p>Crie e venda com sucesso! Arquitetamos ebooks e cursos digitais sob medida para o mercado.</p>
                <a href="produtosdigitais.php" class="btn-ver-mais">Ver Mais</a>
            </div>
            <div class="service-card-modern">
                <img src="assets/solucoestecnologicas.png" alt="Soluções Tecnológicas">
                <h3>Soluções Tecnológicas</h3>
                <p>Maximize sua eficiência com inovação! Consultoria para otimizar processos e impulsionar crescimento.</p>
                <a href="consultoriateconologica.php" class="btn-ver-mais">Ver Mais</a>
            </div>
        </div>
    </section>

    <section class="section-padding news-section" style="background-color: #ffffff;">
        <h2 style="text-align:center; margin-bottom: 40px; color: #1e3a8a; font-size: 2.5rem;">Novidades & Lançamentos</h2>
        <p style="text-align:center; max-width: 600px; margin: -20px auto 40px; color: #64748b;">Acompanhe os novos produtos independentes e soluções SaaS desenvolvidos pelo ecossistema Atman Tecnologia.</p>
        
        <div class="container-grid grid-2" style="max-width: 1000px; margin: 0 auto; display: grid; gap: 30px;">
            <div class="news-card" style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); background: #f8fafc; transition: transform 0.2s;">
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <span style="background-color: #10b981; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; margin-right: 10px;">NOVO</span>
                    <h3 style="color: #1e3a8a; margin: 0; font-size: 1.5rem;">DocCerto.com</h3>
                </div>
                <p style="color: #475569; line-height: 1.6; margin-bottom: 20px;">Conheça a nossa mais nova plataforma SaaS. O DocCerto foi projetado para simplificar, organizar e otimizar a gestão de seus documentos digitais com máxima segurança e agilidade.</p>
                <a href="https://doccerto.com" target="_blank" class="btn-ver-mais" style="display: inline-block; background: #1e3a8a; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">Visitar Plataforma</a>
            </div>

            <div class="news-card" style="border: 1px dashed #cbd5e1; border-radius: 12px; padding: 30px; background: #fff; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; min-height: 200px;">
                <div style="color: #94a3b8; font-size: 2rem; margin-bottom: 10px;"><i class="fa-solid fa-rocket"></i></div>
                <h3 style="color: #94a3b8; margin: 0 0 10px 0; font-size: 1.3rem;">Próximo Produto</h3>
                <p style="color: #94a3b8; font-size: 0.95rem; margin: 0;">Novas soluções inteligentes estão sendo moldadas pela nossa equipe de engenharia.</p>
            </div>
        </div>
    </section>

    <section class="section-padding about-home-section">
        <div class="container-flex">
            <div class="about-home-image">
                <img src="assets/sobreimagem.jpg" alt="Equipe Atman">
            </div>
            <div class="about-home-text">
                <h2>Ajudamos empresas a construírem os negócios dos seus sonhos!</h2>
                <div class="blue-line"></div>
                <p>Na Atman, transformamos ideias em realidade, oferecendo consultoria estratégica e ferramentas inovadoras.</p>
                <a href="sobre.php" class="btn-saber-mais">Saber Mais</a>
            </div>
        </div>
    </section>

    <section class="section-padding values-section" style="background-color: #f8fafc;">
        <h2 class="section-title-centered">Nossos Valores</h2>
        <div class="container-grid grid-3">
            <div class="value-card">
                <img src="assets/paixao.png" alt="Paixão">
                <h3>Paixão</h3>
                <p>Movidos pela paixão ao processo de gerar valor através da tecnologia.</p>
            </div>
            <div class="value-card">
                <img src="assets/profissionalismo.png" alt="Profissionalismo">
                <h3>Profissionalismo</h3>
                <p>Excelência e ética em cada etapa do nosso trabalho.</p>
            </div>
            <div class="value-card">
                <img src="assets/inovacao.png" alt="Inovação">
                <h3>Inovação</h3>
                <p>Buscamos constantemente novas formas de resolver desafios.</p>
            </div>
        </div>
    </section>

    <section class="final-cta-section">
        <div class="cta-content">
            <h2>Vamos elaborar o futuro do seu negócio juntos hoje!</h2>
            <a href="contato.php" class="btn-cta-premium">FALE CONOSCO <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>
</main>

<?php require 'footer.php'; ?>
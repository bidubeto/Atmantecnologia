<?php
// Definimos o tipo de cabeçalho ANTES de incluir o arquivo header.php
$header_type = 'white'; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IA: Como aplicar no seu negócio - Atman Tecnologia</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="ia-Como-aplicar-no-seu-negocio.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <?php 
    // Inclui o cabeçalho padronizado
    require 'header.php'; 
    ?>

    <main class="post-detail-wrapper">
        <header class="post-header-hero">
            <div class="container-narrow">
                <span class="category-tag">Tecnologia</span>
                <h1>Inteligência Artificial: Como aplicar no seu negócio</h1>
                <p class="post-meta">Por Atman | 20 de Fevereiro de 2025</p>
            </div>
        </header>

        <div class="post-content-container">
            <div class="post-featured-image">
                <img src="assets/consultoriatecnologica.jpg" alt="IA aplicada aos negócios">
            </div>

            <article class="post-body">
                <p>A Inteligência Artificial (IA) deixou de ser um conceito futurista para se tornar uma ferramenta essencial. Para pequenas empresas, ela significa ganho de tempo e redução de erros humanos.</p>

                <h2>Principais aplicações práticas</h2>
                <ul>
                    <li><strong>Atendimento Automático:</strong> Respostas rápidas via WhatsApp e Chatbots.</li>
                    <li><strong>Geração de Conteúdo:</strong> Criação de textos e imagens para redes sociais.</li>
                    <li><strong>Análise de Clientes:</strong> Entender o que seu público mais compra e quando.</li>
                </ul>

                <blockquote>
                    "A tecnologia só faz sentido quando resolve um problema real do dia a dia."
                </blockquote>

                <div class="cta-box">
                    <h3>Quer implementar tecnologia de ponta na sua empresa?</h3>
                    <p>Nossa equipe está pronta para te ajudar nessa jornada digital.</p>
                    <a href="https://wa.me/5524981086306" class="btn-cta-post">Chamar no WhatsApp</a>
                </div>
            </article>

            <div class="post-footer-navigation">
                <a href="blog.php" class="back-to-blog"><i class="fas fa-arrow-left"></i> Voltar para o Blog</a>
            </div>
        </div>
    </main>

    <?php 
    // AGORA INCLUINDO O FOOTER VIA PHP
    if (file_exists('footer.php')) {
        require 'footer.php'; 
    } else {
        // Fallback caso você ainda não tenha o arquivo footer.php separado
        echo '<footer class="main-footer" style="background: #fff; padding: 40px 0; border-top: 1px solid #eee; text-align: center;">
                <p style="color: #888; font-size: 0.9rem;">Copyright &copy; 2025 Atman | Criado por Atman Tecnologia</p>
              </footer>';
    }
    ?>

    <a href="https://wa.me/5524981086306" class="whatsapp-btn-float" target="_blank">
        <i class="fab fa-whatsapp"></i> 
    </a>
</body>
</html>
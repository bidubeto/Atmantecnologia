<?php
// Arquivo: blog.php
// Definimos o tipo de cabeçalho ANTES de incluir o arquivo header.php
$header_type = 'white'; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Atman Tecnologia</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <?php 
    // Inclui o cabeçalho inteligente (ele já contém o Logo, Menu e Instagram)
    require 'header.php'; 
    ?>

    <main class="page-content-wrapper">
        
        <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
            <h1 style="color: #1e3a8a; font-size: 2.5rem;">Blog</h1>
            <p style="color: #666;">Novidades e insights sobre o mundo da tecnologia</p>
        </div>

        <div class="blog-container" style="max-width: 1200px; margin: 40px auto; display: flex; gap: 40px; padding: 0 20px;">
            
            <div class="blog-main-content" style="flex: 2;">
                
                <article class="post-card" style="margin-bottom: 50px; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <div class="post-thumbnail">
                        <img src="assets/empresa.png" alt="Motivos para criar seu Site" style="width: 100%; height: 300px; object-fit: cover;">
                    </div>
                    <div class="post-content" style="padding: 30px;">
                        <h2 style="margin-bottom: 15px;"><a href="motivos-para-ter-um-site-ou-landingpage.php" style="color: #1e3a8a; text-decoration: none;">Motivos para criar seu Site ou Landpage</a></h2>
                        <p class="post-meta" style="font-size: 0.9rem; color: #888; margin-bottom: 20px;">Por Atman | 11 de Março de 2025 | <strong>Desenvolvimento</strong></p>
                        <p style="color: #444; line-height: 1.7; margin-bottom: 20px;">Ter um Site é essencial para o seu negócio! No mundo digital em que vivemos, ter um site ou uma landing page não é mais um luxo, mas sim uma necessidade.</p>
                        <a href="motivos-para-ter-um-site-ou-landingpage.php" class="btn-read-more" style="color: #3b82f6; font-weight: bold; text-decoration: none;">Continuar Lendo &rarr;</a>
                    </div>
                </article>

                <article class="post-card" style="margin-bottom: 50px; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <div class="post-thumbnail">
                        <img src="assets/consultoriatecnologica.jpg" alt="IA nos negócios" style="width: 100%; height: 300px; object-fit: cover;">
                    </div>
                    <div class="post-content" style="padding: 30px;">
                        <h2 style="margin-bottom: 15px;"><a href="ia-Como-aplicar-no-seu-negocio.php" style="color: #1e3a8a; text-decoration: none;">Inteligência Artificial: Como aplicar no seu negócio</a></h2>
                        <p class="post-meta" style="font-size: 0.9rem; color: #888; margin-bottom: 20px;">Por Atman | 20 de Fevereiro de 2025 | <strong>Tecnologia</strong></p>
                        <p style="color: #444; line-height: 1.7; margin-bottom: 20px;">A IA deixou de ser futurista e se tornou uma ferramenta poderosa para otimizar processos operacionais em pequenas empresas.</p>
                        <a href="ia-Como-aplicar-no-seu-negocio.php" class="btn-read-more" style="color: #3b82f6; font-weight: bold; text-decoration: none;">Continuar Lendo &rarr;</a>
                    </div>
                </article>
                
            </div>
            
            <aside class="blog-sidebar" style="flex: 1; min-width: 300px;">
                <div class="sidebar-widget" style="margin-bottom: 40px; background: #fdfdfd; padding: 25px; border-radius: 8px; border: 1px solid #f0f0f0;">
                    <h3 style="color: #1e3a8a; margin-bottom: 20px; border-left: 4px solid #3b82f6; padding-left: 15px;">Categorias</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="#" style="text-decoration: none; color: #555;">Desenvolvimento de Sites</a></li>
                        <li style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="#" style="text-decoration: none; color: #555;">Tecnologia e Inovação</a></li>
                        <li style="padding: 10px 0;"><a href="#" style="text-decoration: none; color: #555;">Produtos Digitais</a></li>
                    </ul>
                </div>

                <div class="sidebar-widget" style="background: #1e3a8a; padding: 25px; border-radius: 8px; color: #fff; text-align: center;">
                    <h3>Dúvidas?</h3>
                    <p style="margin: 15px 0;">Fale agora com um especialista via WhatsApp.</p>
                    <a href="https://wa.me/SEU_NUMERO" style="display: inline-block; background: #25d366; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">Chamar no Whats</a>
                </div>
            </aside>

        </div>
    </main>

    <footer class="main-footer" style="background: #fff; padding: 40px 0; border-top: 1px solid #eee; text-align: center;">
        <div class="footer-content">
            <p style="color: #888; font-size: 0.9rem;">Copyright &copy; 2025 Atman | Criado por Atman Tecnologia</p>
        </div>
    </footer>

    <a href="https://wa.me/SEU_NUMERO" class="whatsapp-btn" target="_blank" style="position: fixed; bottom: 30px; right: 30px; background: #25d366; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 9999;">
        <i class="fab fa-whatsapp"></i> 
    </a>
</body>
</html>
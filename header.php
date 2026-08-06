<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Atman Soluções Tecnológicas'; ?></title>
    
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="<?php echo $header_class ?? 'header-default'; ?>">

<header class="main-header">
    <div class="header-container">
        <a href="index.php" class="logo">
            <img src="assets/atman-logo.png" alt="Atman Logo">
        </a>

        <nav class="nav-menu">
            <ul class="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="sobre.php">Sobre</a></li>
                <li><a href="https://chatbot.atmantecnologia.com.br/" target="_blank">ChatBot</a></li>

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Serviços <i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="dropdown-content">
                        <li><a href="siteseapps.php">Sites e Apps</a></li>
                        <li><a href="produtosdigitais.php">Produtos Digitais</a></li>
                        <li><a href="consultoriateconologica.php">Consultoria</a></li>
                    </ul>
                </li>
                <li><a href="ebook.php">Ebook's</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="contato.php">Contato</a></li>
            </ul>
        </nav>

        <div class="header-right">
            <a href="https://www.instagram.com/atmantecnologia/" class="social-icon" target="_blank"><i class="fa-brands fa-instagram"></i></a>
            <button class="btn-mobile" id="btn-mobile">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>
</header>
<?php 
// 1. Não definimos a $header_class como 'header-home'.
// Isso garante o cabeçalho branco/azul padrão para páginas internas.
require 'header.php'; 
?>

<main class="page-content-wrapper">
    
    <div class="page-title-container" style="background-color: #f8fafc; padding: 60px 0; text-align: center; border-bottom: 1px solid #eee;">
        <h1 style="color: #1e3a8a; font-size: 2.5rem; font-weight: 700;">Contato</h1>
        <p style="color: #2a61a8; font-size: 1.1rem; margin-top: 10px;">
            Escreva detalhadamente sua mensagem abaixo, e nós entraremos em contato brevemente.
        </p>
    </div>

    <div class="contact-container" style="max-width: 1200px; margin: 60px auto; padding: 0 20px; display: flex; gap: 40px; flex-wrap: wrap;">
        
        <div class="contact-form-area" style="flex: 1.5; min-width: 350px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <form action="processa_contato.php" method="POST" class="contact-form">
                
                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label style="display:block; margin-bottom: 8px; font-weight: 600;">Primeiro Nome <span style="color:red">*</span></label>
                        <input type="text" name="primeiro_nome" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; margin-bottom: 8px; font-weight: 600;">Último Nome</label>
                        <input type="text" name="ultimo_nome" style="width:100%; padding:12px; border:1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom: 8px; font-weight: 600;">E-mail <span style="color:red">*</span></label>
                    <input type="email" name="email" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius: 8px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom: 8px; font-weight: 600;">Assunto <span style="color:red">*</span></label>
                    <input type="text" name="assunto" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius: 8px;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display:block; margin-bottom: 8px; font-weight: 600;">Mensagem <span style="color:red">*</span></label>
                    <textarea name="mensagem" required placeholder="Escreva aqui a sua mensagem..." style="width:100%; padding:12px; border:1px solid #ddd; border-radius: 8px; min-height: 150px;"></textarea>
                </div>

                <button type="submit" style="background: #1e3a8a; color: #fff; padding: 15px 40px; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; transition: 0.3s;">Enviar Mensagem</button>
            </form>
        </div>
        
        <div class="contact-info-area" style="flex: 1; min-width: 300px;">
            
            <div class="map-container" style="border-radius: 15px; overflow: hidden; height: 300px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3685.120609265225!2d-44.1249733!3d-22.537154299999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9e99475b15f345%3A0x85ba06116915175f!2sAtman%20Tecnologia!5e0!3m2!1spt-BR!2sbr!4v1769604549289!5m2!1spt-BR!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="info-details" style="background: #1e3a8a; color: #fff; padding: 30px; border-radius: 15px;">
                <h3 style="margin-bottom: 20px; font-size: 1.5rem;">Nossos Detalhes</h3>
                
                <div style="margin-bottom: 15px; display: flex; gap: 10px;">
                    <i class="fa-solid fa-location-dot" style="margin-top: 5px;"></i>
                    <p>Av. Waldomiro Peres Gonçalves, 1555 - Mangueira, Barra Mansa - RJ, 27333-001</p>
                </div>

                <div style="margin-bottom: 15px; display: flex; gap: 10px;">
                    <i class="fa-solid fa-envelope" style="margin-top: 5px;"></i>
                    <p>contato@atmantecnologia.com.br</p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <i class="fa-brands fa-whatsapp" style="margin-top: 5px;"></i>
                    <p>(24) 98108-6306</p>
                </div>
            </div>

        </div>
    </div>
</main>

<?php 
// O footer.php já contém o encerramento do body e o botão flutuante do WhatsApp
require 'footer.php'; 
?>
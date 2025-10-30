<?php
// ARQUIVO: contato_lado.php
include_once('header.php'); // Inclui o cabeçalho padrão
?>

    <style>
        /* Em telas maiores que 992px (onde o CSS original força 1 coluna) */
        @media (min-width: 993px) {
            .contact-grid {
                grid-template-columns: 1fr 1fr; /* Força duas colunas iguais */
                gap: 50px; /* Adiciona um espaço maior entre as colunas */
                align-items: start; /* Alinha os itens no topo */
            }
        }
        /* Ajuste opcional para telas muito pequenas, garantindo 1 coluna */
         @media (max-width: 992px) {
            .contact-grid {
                grid-template-columns: 1fr; /* Garante uma coluna */
                gap: 30px; /* Espaço padrão */
            }
        }
    </style>

    <main>
        <section class="page-title-section category-title">
            <div class="container" data-aos="fade-up">
                <h1>Fale Conosco</h1>
                <p>Veja nossas informações ou envie sua mensagem diretamente pelo formulário.</p>
            </div>
        </section>

        <section class="contact-section">
            <div class="container">
                <div class="contact-grid">

                    <div class="contact-info" data-aos="fade-right">
                        <h3>Nossas Informações</h3>
                        <div class="info-item">
                            <i class="ph ph-map-pin"></i>
                            <div>
                                <strong>Endereço</strong>
                                <p>Av. Conselheiro Aguiar, 642 - Pina, Recife - PE, 51011-030</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="ph ph-phone"></i>
                            <div>
                                <strong>Telefone / WhatsApp</strong>
                                <a href="https://wa.me/5581989198675" target="_blank"><p>(81) 9 8919-8675</p></a>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="ph ph-envelope"></i>
                            <div>
                                <strong>E-mail</strong>
                                <p>comercial@b3ambientescorporativos.com.br</p>
                            </div>
                        </div>
                         <div class="info-item">
                            <i class="ph ph-clock"></i>
                            <div>
                                <strong>Horário</strong>
                                <p>Segunda a Sexta: 9:00 - 18:00<br>Sábado: 9:00 - 13:00</p>
                            </div>
                        </div>
                        <div class="map-container">
                             <h4>Localização</h4>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.395725734199!2d-34.88795568522013!3d-8.06109919419572!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7ab18a47112095b%3A0x323344de81177861!2sMarco%20Zero%2C%20Recife%20-%20PE%2C%2050030-903!5e0!3m2!1spt-BR!2sbr!4v1668023773010!5m2!1spt-BR!2sbr" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <div class="contact-form" data-aos="fade-left">
                        <h3>Envie sua Mensagem</h3>
                        <p>Preencha os campos abaixo:</p>
                        <form action="https://api.web3forms.com/submit" method="POST">
                            <input type="hidden" name="access_key" value="a0e0246e-d903-4dd8-83d3-6d26b5db243c">

                            <div class="form-group">
                                <label for="name">Nome <span style="color:red;">*</span></label>
                                <input type="text" id="name" name="name" required autocomplete="name">
                            </div>
                            <div class="form-group">
                                <label for="email">E-mail <span style="color:red;">*</span></label>
                                <input type="email" id="email" name="email" required autocomplete="email">
                            </div>
                            <div class="form-group">
                                <label for="phone">Telefone <span style="color:red;">*</span></label>
                                <input type="tel" id="phone" name="phone" required autocomplete="tel">
                            </div>
                            <div class="form-group">
                                <label for="subject">Assunto <span style="color:red;">*</span></label>
                                <input type="text" id="subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Mensagem <span style="color:red;">*</span></label>
                                <textarea id="message" name="message" rows="5" required></textarea> </div>
                            <button type="submit" class="cta-button form-button">Enviar Mensagem</button>
                        </form>
                    </div>

                </div> </div> </section>
    </main>
    <?php
// Chama o rodapé padrão
include_once('footer.php');
?>
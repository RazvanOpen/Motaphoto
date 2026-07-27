<?php
/**
 * Template part : modale de contact
 * Appelée depuis footer.php pour être disponible sur toutes les pages
 *
 * @package Motaphoto
 */
?>
<div class="contact-modal" id="contact-modal">
    <div class="modal-content">
        <button class="modal-close" data-modal-close aria-label="Fermer">&times;</button>

        <div class="modal-body">
            <?php
            // Contact Form 7 
            if ( shortcode_exists( 'contact-form-7' ) ) {
            echo do_shortcode( '[contact-form-7 id="8802378" title="Formulaire de contact 1"]' );
               } else {
                echo '<p>' . esc_html__( 'Le plugin Contact Form 7 doit être installé et activé.', 'motaphoto' ) . '</p>';
            }
            ?>
        </div>
    </div>
</div>
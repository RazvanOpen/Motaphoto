<?php
/**
 * Pied de page du thème Motaphoto
 *
 * @package Motaphoto
 */
?>

<footer class="site-footer">
    <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'mentions-legales' ) ) ); ?>">
        <?php esc_html_e( 'Mentions légales', 'motaphoto' ); ?>
    </a>

    <?php
    $privacy_policy_url = get_privacy_policy_url();
    if ( $privacy_policy_url ) :
        ?>
        <a href="<?php echo esc_url( $privacy_policy_url ); ?>" rel="privacy-policy">
            <?php esc_html_e( 'Vie privée', 'motaphoto' ); ?>
        </a>
        <?php
    endif;
    ?>

    <span><?php esc_html_e( 'Tous droits réservés', 'motaphoto' ); ?></span>
</footer>

<?php
// Modale de contact, appelable depuis n'importe quelle page (header + footer)
get_template_part( 'template-parts/modal-contact' );
?>

<!-- Lightbox globale (utilisée sur toutes les pages contenant des photos) -->
<div class="lightbox" id="lightbox">
    <div class="lightbox-overlay" data-lightbox-close></div>
    <button class="lightbox-close" data-lightbox-close aria-label="Fermer">&times;</button>
    <button class="lightbox-nav lightbox-prev" data-lightbox-prev aria-label="Photo précédente">&larr; Précédente</button>

    <div class="lightbox-content">
        <img src="" alt="" class="lightbox-image">
        <div class="lightbox-info">
            <p class="lightbox-reference"></p>
            <p class="lightbox-category"></p>
        </div>
    </div>

    <button class="lightbox-nav lightbox-next" data-lightbox-next aria-label="Photo suivante">Suivante &rarr;</button>
</div>

<?php wp_footer(); ?>

</body>
</html>

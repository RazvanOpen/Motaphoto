<?php
/**
 * Template part : bloc d'affichage d'une photo (vignette carrée)
 * Réutilisé sur : page d'accueil (catalogue), page single (photos apparentées)
 * Utilise the_post() du contexte appelant (WP_Query en cours)
 *
 * @package Motaphoto
 */

$categories = get_the_terms( get_the_ID(), MOTAPHOTO_TAX_CATEGORY );
$categorie_nom = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
$reference = get_field( 'reference' );
?>

<div class="photo-block">
    <a href="<?php the_permalink(); ?>" class="photo-block-link">
        <?php the_post_thumbnail( 'motaphoto-card', array( 'class' => 'photo-block-img' ) ); ?>

        <div class="photo-block-overlay">
            <!-- Icône œil : va vers la page d'infos de la photo -->
            <span class="photo-block-icon photo-block-icon-eye" aria-label="Voir les infos">👁</span>
        </div>

        <div class="photo-block-caption">
            <span class="photo-block-title"><?php the_title(); ?></span>
            <?php if ( $categorie_nom ) : ?>
                <span class="photo-block-category"><?php echo esc_html( $categorie_nom ); ?></span>
            <?php endif; ?>
        </div>
    </a>

    <!-- Icône plein écran : ouvre la lightbox sans quitter la page -->
    <button
        class="photo-block-icon photo-block-icon-fullscreen"
        data-lightbox-open
        data-lightbox-image="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>"
        data-lightbox-title="<?php the_title_attribute(); ?>"
        data-lightbox-reference="<?php echo esc_attr( $reference ); ?>"
        data-lightbox-category="<?php echo esc_attr( $categorie_nom ); ?>"
        aria-label="Voir en plein écran"
    >
        ⛶
    </button>
</div>

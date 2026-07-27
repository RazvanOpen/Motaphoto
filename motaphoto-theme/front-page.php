<?php
/**
 * Page d'accueil : hero + catalogue photos avec filtres/tri/pagination en Ajax
 *
 * @package Motaphoto
 */

get_header();

// Hero : une photo au hasard parmi le catalogue (n'importe laquelle, comme demandé)
$hero_query = new WP_Query( array(
    'post_type'      => 'photo',
    'posts_per_page' => 1,
    'orderby'        => 'rand',
) );
$hero_photo = $hero_query->have_posts() ? $hero_query->posts[0] : null;
?>

<!-- ============================================
     HERO
============================================= -->
<?php if ( $hero_photo ) : ?>
    <section class="hero" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( $hero_photo->ID, 'motaphoto-hero' ) ); ?>');">
        <h1 class="hero-title">Photographe event</h1>
    </section>
<?php endif; ?>

<!-- ============================================
     FILTRES + TRI
     Remplis dynamiquement depuis les taxonomies (get_terms),
     donc à jour automatiquement si Nathalie ajoute des termes.
============================================= -->
<div class="catalogue-filters">

    <div class="catalogue-filters-left">
        <select id="filter-categorie">
            <option value="">Catégories</option>
            <?php
            $categorie_terms = get_terms( array( 'taxonomy' => MOTAPHOTO_TAX_CATEGORY, 'hide_empty' => false ) );
            foreach ( $categorie_terms as $term ) :
                ?>
                <option value="<?php echo esc_attr( $term->term_id ); ?>"><?php echo esc_html( $term->name ); ?></option>
            <?php endforeach; ?>
        </select>

        <select id="filter-format">
            <option value="">Formats</option>
            <?php
            $format_terms = get_terms( array( 'taxonomy' => MOTAPHOTO_TAX_FORMAT, 'hide_empty' => false ) );
            foreach ( $format_terms as $term ) :
                ?>
                <option value="<?php echo esc_attr( $term->term_id ); ?>"><?php echo esc_html( $term->name ); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <select id="filter-sort">
        <option value="desc">Trier par : plus récentes</option>
        <option value="asc">Trier par : plus anciennes</option>
    </select>

</div>

<!-- ============================================
     GRILLE DE PHOTOS
     Rendu initial en PHP (8 photos, SEO + perf),
     puis complété/rafraîchi en JS via l'API REST WordPress.
============================================= -->
<div class="photo-catalogue-grid" id="photo-grid">
    <?php
    $catalogue_query = new WP_Query( array(
        'post_type'      => 'photo',
        'posts_per_page' => 8,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );

    if ( $catalogue_query->have_posts() ) :
        while ( $catalogue_query->have_posts() ) :
            $catalogue_query->the_post();
            get_template_part( 'template-parts/photo-block' );
        endwhile;
        wp_reset_postdata();
    endif;
    ?>
</div>

<div class="catalogue-load-more">
    <button id="load-more" data-offset="8">Charger plus</button>
</div>

<?php
get_footer();

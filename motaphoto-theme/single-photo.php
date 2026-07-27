<?php
/**
 * Template single pour le CPT "photo"
 * Structure conforme aux spécifications : 3 blocs
 * 1. Infos (50% gauche) — 2. Photo native (50% droite) — 3. Interactions (118px)
 *
 * Les constantes MOTAPHOTO_TAX_CATEGORY / MOTAPHOTO_TAX_FORMAT
 * sont définies dans functions.php (utilisées aussi par photo-block.php)
 *
 * @package Motaphoto
 */

get_header();
?>

<main class="single-photo">

    <?php
    while ( have_posts() ) :
        the_post();

        // Récupération des données une seule fois, pour ne pas répéter les appels
        $reference = get_field( 'reference' );
        $annee     = get_field( 'annee' );
        $type      = get_field( 'type' );

        $categories = get_the_terms( get_the_ID(), MOTAPHOTO_TAX_CATEGORY );
        $formats    = get_the_terms( get_the_ID(), MOTAPHOTO_TAX_FORMAT );

        $categorie_nom = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
        $format_nom    = ( $formats && ! is_wp_error( $formats ) ) ? $formats[0]->name : '';
        ?>

        <!-- ============================================
             BLOC 1 + 2 : infos (50%) + photo native (50%)
        ============================================= -->
        <div class="photo-main">

            <div class="photo-infos">
                <h1><?php the_title(); ?></h1>

                <ul class="photo-meta">
                    <?php if ( $reference ) : ?>
                        <li><span>Référence</span> : <?php echo esc_html( $reference ); ?></li>
                    <?php endif; ?>

                    <?php if ( $categorie_nom ) : ?>
                        <li><span>Catégorie</span> : <?php echo esc_html( $categorie_nom ); ?></li>
                    <?php endif; ?>

                    <?php if ( $format_nom ) : ?>
                        <li><span>Format</span> : <?php echo esc_html( $format_nom ); ?></li>
                    <?php endif; ?>

                    <?php if ( $type ) : ?>
                        <li><span>Type</span> : <?php echo esc_html( $type ); ?></li>
                    <?php endif; ?>

                    <?php if ( $annee ) : ?>
                        <li><span>Année</span> : <?php echo esc_html( $annee ); ?></li>
                    <?php else : ?>
                        <!-- Fallback sur la date native de l'article si le champ "année" custom est vide -->
                        <li><span>Année</span> : <?php echo esc_html( get_the_date( 'Y' ) ); ?></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="photo-visual">
                <?php if ( has_post_thumbnail() ) : ?>
                    <img
                        src="<?php the_post_thumbnail_url( 'full' ); ?>"
                        alt="<?php the_title_attribute(); ?>"
                        class="photo-native"
                    >
                <?php endif; ?>
            </div>

        </div>

        <!-- ============================================
             BLOC 3 : interactions (118px) — contact + navigation
        ============================================= -->
        <div class="photo-interactions">

            <div class="photo-contact">
                <p>Cette photo vous intéresse ?</p>
                <button
                    class="btn-contact-photo"
                    data-modal-open="contact-modal"
                    data-photo-ref="<?php echo esc_attr( $reference ); ?>"
                >
                    Contact
                </button>
            </div>

            <div class="photo-nav">
                <?php
                // Navigation précédent/suivant, triée par date de prise de vue (= date native de l'article)
                $prev_post = get_previous_post( false, '', MOTAPHOTO_TAX_CATEGORY );
                $next_post = get_next_post( false, '', MOTAPHOTO_TAX_CATEGORY );
                ?>

                <?php if ( $prev_post ) : ?>
                    <a
                        href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>"
                        class="photo-nav-link photo-nav-prev"
                        aria-label="Photo précédente"
                    >
                        &larr;
                    </a>
                <?php endif; ?>

                <?php if ( $next_post ) : ?>
                    <a
                        href="<?php echo esc_url( get_permalink( $next_post ) ); ?>"
                        class="photo-nav-link photo-nav-next"
                        aria-label="Photo suivante"
                    >
                        &rarr;
                    </a>
                <?php endif; ?>

                <div class="photo-nav-thumb-fixed">
                    <?php if ( $prev_post ) : ?>
                        <img
                            class="thumb-prev-img"
                            src="<?php echo esc_url( get_the_post_thumbnail_url( $prev_post->ID, 'motaphoto-card' ) ); ?>"
                            alt=""
                        >
                    <?php endif; ?>
                    <?php if ( $next_post ) : ?>
                        <img
                            class="thumb-next-img"
                            src="<?php echo esc_url( get_the_post_thumbnail_url( $next_post->ID, 'motaphoto-card' ) ); ?>"
                            alt=""
                        >
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- ============================================
             PHOTOS APPARENTÉES (même catégorie)
        ============================================= -->
        <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
            <section class="related-photos">
                <h2>Vous aimerez aussi</h2>

                <div class="related-photos-grid">
                    <?php
                    $related_query = new WP_Query( array(
                        'post_type'      => 'photo',
                        'posts_per_page' => 2,
                        'post__not_in'   => array( get_the_ID() ), // on exclut la photo courante
                        'tax_query'      => array(
                            array(
                                'taxonomy' => MOTAPHOTO_TAX_CATEGORY,
                                'field'    => 'term_id',
                                'terms'    => $categories[0]->term_id,
                            ),
                        ),
                    ) );

                    if ( $related_query->have_posts() ) :
                        while ( $related_query->have_posts() ) :
                            $related_query->the_post();
                            get_template_part( 'template-parts/photo-block' );
                        endwhile;
                        wp_reset_postdata(); // ⚠️ indispensable : sans ça, la boucle principale se mélange avec celle-ci
                    endif;
                    ?>
                </div>
            </section>
        <?php endif; ?>

        <?php
    endwhile;
    ?>

</main>

<?php
get_footer();

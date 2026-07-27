<?php
/**
 * Template pour un article standard (WordPress "post")
 * Réservé au futur blog de Nathalie ; les photos utilisent le CPT dédié
 * (voir single-photo.php créé à l'Étape 3)
 *
 * @package Motaphoto
 */

get_header();
?>

<main class="site-content single-content">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <article <?php post_class(); ?> id="post-<?php the_ID(); ?>">

            <h1><?php the_title(); ?></h1>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

        </article>

        <?php
    endwhile;
    ?>

</main>

<?php
get_footer();

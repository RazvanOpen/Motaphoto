<?php
/**
 * Template pour les pages statiques
 * Utilisé notamment pour la page d'accueil (Étape 4)
 *
 * @package Motaphoto
 */

get_header();
?>

<main class="site-content page-content">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <div class="page-body">
            <?php the_content(); ?>
        </div>

        <?php
    endwhile;
    ?>

</main>

<?php
get_footer();

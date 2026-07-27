<?php
/**
 * En-tête du thème Motaphoto
 *
 * @package Motaphoto
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

    <div class="logo">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                //  logo extrait de la maquette Figma
                echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/LOGONAT.png' ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
            }
            ?>
        </a>
    </div>

    <nav class="main-nav" aria-label="Menu principal">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => '',
            'fallback_cb'    => 'wp_page_menu',
        ) );
        ?>
    </nav>

    <button class="burger-menu" aria-label="Ouvrir le menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

</header>

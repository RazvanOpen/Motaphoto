<?php
/**
 * Fonctions et définitions du thème Motaphoto
 *
 * @package Motaphoto
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Sécurité : empêche l'accès direct au fichier.
}

/**
 * Configuration de base du thème
 */
function motaphoto_setup() {
    // Traductions
    load_theme_textdomain( 'motaphoto', get_template_directory() . '/languages' );

    // Balise <title> gérée automatiquement par WordPress
    add_theme_support( 'title-tag' );

    // Image mise en avant
    add_theme_support( 'post-thumbnails' );

    // Formats de contenu HTML5
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

    // Logo personnalisé (utile si vous voulez le gérer via Apparence > Personnaliser)
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Enregistrement du menu principal (obligatoire : le menu doit être gérable depuis le back-office)
    register_nav_menus( array(
        'primary' => __( 'Menu principal', 'motaphoto' ),
        'footer'  => __( 'Menu footer', 'motaphoto' ),
    ) );

    // Tailles d'images personnalisées (Green IT : éviter de charger des images trop grandes)
    add_image_size( 'motaphoto-card', 600, 800, true );
    add_image_size( 'motaphoto-hero', 1920, 1080, true );
}
add_action( 'after_setup_theme', 'motaphoto_setup' );

/**
 * Enqueue des styles et scripts
 * (Green IT : on ne charge le JS de la modale/lightbox que si nécessaire, pas de scripts inutiles)
 */
function motaphoto_enqueue_assets() {
    // Style principal du thème
    wp_enqueue_style(
        'motaphoto-style',
        get_stylesheet_uri(),
        array(),
        filemtime( get_template_directory() . '/style.css' )
    );


    // Script principal (modale de contact, menu burger, etc.)
    wp_enqueue_script(
        'motaphoto-scripts',
        get_template_directory_uri() . '/js/scripts.js',
        array(), // ajouter 'jquery' ici si vous utilisez jQuery
        filemtime( get_template_directory() . '/js/scripts.js' ),
        true // chargement en footer
    );
}
add_action( 'wp_enqueue_scripts', 'motaphoto_enqueue_assets' );

/**
 * Widgets / zones de footer (optionnel, à activer si le footer contient des zones dynamiques)
 */
function motaphoto_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Colonne Footer 1', 'motaphoto' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-col">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'motaphoto_widgets_init' );

function motaphoto_contact_menu_item_attributes( $atts, $item, $args ) {
    if ( 'primary' === $args->theme_location && 'Contact' === $item->title ) {
        $atts['href']            = '#';
        $atts['data-modal-open'] = 'contact-modal';
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'motaphoto_contact_menu_item_attributes', 10, 3 );



/**
 * -----------------------------------------------------------------
 * Emplacement pour les prochaines étapes du projet :
 * - Étape 2 : enregistrement du CPT "photo" et des taxonomies
 *   (idéalement via CPT UI, mais peut aussi être fait ici avec
 *   register_post_type() si vous préférez tout gérer en code)
 * - Étape 4 : hooks Ajax (add_action('wp_ajax_...') /
 *   add_action('wp_ajax_nopriv_...')) pour la pagination infinie
 *   et les filtres
 * -----------------------------------------------------------------
 */

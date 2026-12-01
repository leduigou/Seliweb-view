<?php
/**
 * Seliweb View — functions.php
 *
 * Ce fichier contient uniquement le code de présentation du thème :
 * Customizer, CSS dynamique, setup WordPress, enqueue des assets.
 *
 * Les fonctions métier (pagination, recherche, cartes annonces, menu)
 * sont dans le plugin : includes/class-front.php
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ================================================================
// HELPERS : lecture des réglages du Customizer
// (avec valeurs par défaut si non configuré)
// ================================================================
function swv_opt( $key, $default = null ) {
    $defaults = array(
        'color_primary' => '#1d6a4a',
    );
    $d = $default !== null ? $default : ( $defaults[ $key ] ?? null );
    return get_theme_mod( 'swv_' . $key, $d );
}

// Raccourci utilisé dans les templates
function swv_color() { return swv_opt('color_primary'); }

// ================================================================
// CUSTOMIZER
// ================================================================
function swv_add_color_setting( $wp_customize, $id, $label, $default, $description = '' ) {
    $wp_customize->add_setting( $id, array(
        'default'           => $default,
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $args = array( 'label' => $label, 'section' => 'colors' );
    if ( $description ) $args['description'] = $description;
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
}

function swv_customizer( $wp_customize ) {
    $derive = __( 'Par défaut, dérivée automatiquement de la couleur du bandeau.', 'seliweb-view' );

    swv_add_color_setting( $wp_customize, 'swv_color_primary',   __( 'Couleur du bandeau', 'seliweb-view' ), '#1d6a4a' );
    swv_add_color_setting( $wp_customize, 'swv_color_nav_bg',    __( 'Couleur — Navigation principale', 'seliweb-view' ), '', $derive );
    swv_add_color_setting( $wp_customize, 'swv_color_footer_bg', __( 'Couleur du pied de page', 'seliweb-view' ), '', $derive );
    swv_add_color_setting( $wp_customize, 'swv_color_nav_text',  __( 'Couleur du texte des menus', 'seliweb-view' ), '' );
    swv_add_color_setting( $wp_customize, 'swv_color_h1',        __( 'Couleur des titres H1', 'seliweb-view' ), '' );
    swv_add_color_setting( $wp_customize, 'swv_color_h2',        __( 'Couleur des titres H2', 'seliweb-view' ), '' );
    swv_add_color_setting( $wp_customize, 'swv_color_login_btn',  __( 'Couleur du bouton Connexion', 'seliweb-view' ), '', __( "Utile si une photo d'entête rend le bouton peu visible.", 'seliweb-view' ) );
    swv_add_color_setting( $wp_customize, 'swv_color_login_text', __( 'Couleur du texte du bouton Connexion', 'seliweb-view' ), '', __( 'Texte du bouton et liens Déconnexion / S\'inscrire qui l\'accompagnent.', 'seliweb-view' ) );
}
add_action( 'customize_register', 'swv_customizer' );

// ================================================================
// CSS DYNAMIQUE — injecte la couleur choisie dans des variables CSS
// ================================================================
function swv_dynamic_css() {
    $color  = swv_color();
    $dark   = swv_darken_hex( $color, 20 );

    $nav_bg = get_theme_mod( 'swv_color_nav_bg', '' );
    if ( ! $nav_bg ) $nav_bg = $dark;

    $footer_bg = get_theme_mod( 'swv_color_footer_bg', '' );
    if ( ! $footer_bg ) $footer_bg = $dark;

    $nav_text = get_theme_mod( 'swv_color_nav_text', '' );
    if ( ! $nav_text ) $nav_text = 'rgba(255,255,255,.85)';

    $h1_color = get_theme_mod( 'swv_color_h1', '' );
    if ( ! $h1_color ) $h1_color = $color;

    $h2_color = get_theme_mod( 'swv_color_h2', '' );
    if ( ! $h2_color ) $h2_color = '#222';

    $header_textcolor = get_header_textcolor();
    $header_text = ( $header_textcolor && $header_textcolor !== 'blank' ) ? '#' . $header_textcolor : 'var(--color-white)';

    $login_btn = get_theme_mod( 'swv_color_login_btn', '' );
    if ( ! $login_btn ) $login_btn = 'rgba(255,255,255,.12)';

    $login_text = get_theme_mod( 'swv_color_login_text', '' );
    if ( ! $login_text ) $login_text = 'rgba(255,255,255,.9)';

    echo '<style id="swv-dynamic-css">
    :root {
        --color-primary:     ' . esc_attr($color)       . ';
        --color-primary-dk:  ' . esc_attr($dark)         . ';
        --color-header-bg:   ' . esc_attr($color)        . ';
        --color-footer-bg:   ' . esc_attr($footer_bg)    . ';
        --color-nav-bg:      ' . esc_attr($nav_bg)       . ';
        --color-nav-text:    ' . esc_attr($nav_text)     . ';
        --color-header-text: ' . esc_attr($header_text)  . ';
        --color-h1:          ' . esc_attr($h1_color)     . ';
        --color-h2:          ' . esc_attr($h2_color)     . ';
        --color-login-btn:   ' . esc_attr($login_btn)    . ';
        --color-login-text:  ' . esc_attr($login_text)   . ';
    }
    </style>' . "\n";
}
add_action( 'wp_head', 'swv_dynamic_css' );

// Mise à jour temps réel dans le Customizer (postMessage)
// Attaché en dépendance de 'customize-preview' (plutôt qu'à wp_footer) pour
// garantir que wp.customize existe déjà quand ce code s'exécute.
function swv_customizer_live() {
    $js = "
    function swvBindColor(id, vars){
        wp.customize(id, function(v){
            v.bind(function(color){
                var styleId = 'swv-live-' + id;
                var style = document.getElementById(styleId);
                if (!style) { style = document.createElement('style'); style.id = styleId; document.head.appendChild(style); }
                if (!color) return;
                var css = ':root {';
                vars.forEach(function(name){ css += name + ':' + color + ';'; });
                css += '}';
                style.textContent = css;
            });
        });
    }
    swvBindColor('swv_color_primary',   ['--color-primary', '--color-header-bg']);
    swvBindColor('swv_color_nav_bg',    ['--color-nav-bg']);
    swvBindColor('swv_color_footer_bg', ['--color-footer-bg']);
    swvBindColor('swv_color_nav_text',  ['--color-nav-text']);
    swvBindColor('swv_color_h1',        ['--color-h1']);
    swvBindColor('swv_color_h2',        ['--color-h2']);
    swvBindColor('swv_color_login_btn',  ['--color-login-btn']);
    swvBindColor('swv_color_login_text', ['--color-login-text']);
    ";
    wp_add_inline_script( 'customize-preview', $js );
}
add_action( 'customize_preview_init', 'swv_customizer_live' );

// ================================================================
// HELPER : assombrir une couleur hex
// ================================================================
function swv_darken_hex( $hex, $percent = 20 ) {
    $hex = ltrim( $hex, '#' );
    if ( strlen($hex) === 3 ) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    $r = max( 0, hexdec(substr($hex,0,2)) - round(255*$percent/100) );
    $g = max( 0, hexdec(substr($hex,2,2)) - round(255*$percent/100) );
    $b = max( 0, hexdec(substr($hex,4,2)) - round(255*$percent/100) );
    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

// ================================================================
// SETUP
// ================================================================
function swv_setup() {
    load_theme_textdomain( 'seliweb-view', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 96,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'custom-header', array(
        'default-image'      => '',
        'width'              => 1920,
        'height'             => 200,
        'flex-width'         => true,
        'flex-height'        => true,
        'header-text'        => true,
        'default-text-color' => 'ffffff',
    ) );

    // Les trois colonnes du pied de page acceptent aussi un menu choisi
    // directement dans Apparence → Menus → Gérer les emplacements (ou
    // Personnaliser → Menus), au même endroit que le menu principal :
    // c'est le chemin le plus simple. Une zone de widgets « Pied de page N »
    // non vide reste prioritaire sur l'emplacement N (voir footer.php).
    register_nav_menus( array(
        'primary'  => __( 'Menu principal', 'seliweb-view' ),
        'footer-1' => __( 'Pied de page 1', 'seliweb-view' ),
        'footer-2' => __( 'Pied de page 2', 'seliweb-view' ),
        'footer-3' => __( 'Pied de page 3', 'seliweb-view' ),
    ) );

    // La barre latérale "swv-sidebar" (widgets à côté des annonces) est
    // désormais enregistrée par le plugin (Seliweb::register) afin de
    // fonctionner avec n'importe quel thème, pas seulement seliweb-view.
}
add_action( 'after_setup_theme', 'swv_setup' );

// ================================================================
// PIED DE PAGE : zones de widgets
// ================================================================
// Remplace l'ancien système de colonnes de menus (retiré) : n'importe
// quel widget peut désormais y être placé depuis Apparence → Widgets,
// notamment le widget natif « Menu de navigation » pour reprendre un
// menu créé dans Apparence → Menus. Une colonne n'apparaît que si un
// widget lui est assigné (voir footer.php).
function swv_footer_widgets() {
    for ( $i = 1; $i <= 3; $i++ ) {
        register_sidebar( array(
            /* translators: %d : numéro de la colonne de pied de page */
            'name'          => sprintf( __( 'Pied de page %d', 'seliweb-view' ), $i ),
            'id'            => 'swv-footer-' . $i,
            'description'   => __( "Ajoutez ici les widgets de votre choix (par ex. le widget « Menu de navigation » pour afficher un menu créé dans Apparence → Menus). Colonne masquée si vide.", 'seliweb-view' ),
            'before_widget' => '<div class="swv-footer-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ) );
    }
}
add_action( 'widgets_init', 'swv_footer_widgets' );

// Première activation du thème : WordPress range ses widgets par défaut
// (Rechercher, Articles récents, Commentaires récents, Archives,
// Catégories, Méta) dans la première zone qu'il trouve, souvent une colonne
// du pied de page, où ils n'ont rien à faire sur un site de SEL. On les
// déplace dans les widgets inactifs (Apparence → Widgets, rien n'est
// supprimé). Une seule fois par site ; priorité 11 : après le rangement
// des widgets fait par WordPress au changement de thème (priorité 10).
function swv_nettoyer_pied_de_page() {
    if ( get_option( 'swv_pied_de_page_nettoye' ) ) {
        return;
    }
    update_option( 'swv_pied_de_page_nettoye', 1 );

    // État enregistré (et non la copie en mémoire de wp_get_sidebars_widgets()),
    // pour voir le rangement que WordPress vient de faire.
    $zones = get_option( 'sidebars_widgets', array() );
    if ( ! is_array( $zones ) ) {
        return;
    }
    $blocs   = get_option( 'widget_block', array() );
    $anciens = array( 'search', 'recent-posts', 'recent-comments', 'archives', 'categories', 'meta' );
    $motifs  = '/<!-- wp:(search|latest-posts|latest-comments|archives|categories)\b/';
    $inactifs = isset( $zones['wp_inactive_widgets'] ) ? (array) $zones['wp_inactive_widgets'] : array();
    $change  = false;

    for ( $i = 1; $i <= 3; $i++ ) {
        $zone = 'swv-footer-' . $i;
        if ( empty( $zones[ $zone ] ) ) {
            continue;
        }
        $gardes = array();
        foreach ( (array) $zones[ $zone ] as $id ) {
            $base = preg_replace( '/-\d+$/', '', (string) $id );
            $num  = (int) substr( strrchr( (string) $id, '-' ), 1 );
            $defaut = in_array( $base, $anciens, true )
                || ( 'block' === $base && isset( $blocs[ $num ]['content'] ) && preg_match( $motifs, (string) $blocs[ $num ]['content'] ) );
            if ( $defaut ) {
                $inactifs[] = $id;
                $change     = true;
            } else {
                $gardes[] = $id;
            }
        }
        $zones[ $zone ] = $gardes;
    }
    if ( $change ) {
        $zones['wp_inactive_widgets'] = $inactifs;
        wp_set_sidebars_widgets( $zones );
        global $_wp_sidebars_widgets;
        $_wp_sidebars_widgets = array();
    }
}
add_action( 'after_switch_theme', 'swv_nettoyer_pied_de_page', 11 );

// ================================================================
// SCRIPTS & STYLES
// ================================================================
function swv_enqueue() {
    wp_enqueue_style(
        'swv-fonts',
        'https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Source+Sans+3:wght@400;600&display=swap',
        array(), null
    );
    wp_enqueue_style( 'swv-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'swv_enqueue' );

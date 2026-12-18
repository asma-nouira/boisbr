<?php
/**
 * vsc-theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package vsc-theme
 */

if ( ! function_exists( 'vsc_theme_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function vsc_theme_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on vsc-theme, use a find and replace
		 * to change 'vsc-theme' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'vsc-theme', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'menu-1'      => esc_html__( 'Primary', 'vsc-theme' ),
			'menu-footer' => esc_html__( 'Pied de page', 'vsc-theme' ),
		) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		// Set up the WordPress core custom background feature.
		add_theme_support( 'custom-background', apply_filters( 'vsc_theme_custom_background_args', array(
			'default-color' => 'ffffff',
			'default-image' => '',
		) ) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );
	}
endif;
add_action( 'after_setup_theme', 'vsc_theme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function vsc_theme_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( 'vsc_theme_content_width', 640 );
}
add_action( 'after_setup_theme', 'vsc_theme_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function vsc_theme_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'vsc-theme' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'vsc-theme' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<div class="widget-title">',
		'after_title'   => '</div>',
	) );
}
add_action( 'widgets_init', 'vsc_theme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */

/**
 * Version d'un fichier du thème = sa date de modification.
 * Le navigateur recharge le CSS/JS dès qu'on met en ligne une nouvelle version (plus de vieux cache).
 */
function vsc_version( $fichier ) {
	$chemin = get_template_directory() . $fichier;
	return file_exists( $chemin ) ? (string) filemtime( $chemin ) : null;
}

/**
 * Coordonnées de la clinique — UNE seule source pour le header et le footer.
 * À modifier ici seulement.
 */
function vsc_coordonnees() {
	$en = vsc_est_anglais();
	return array(
		'nom'           => 'Clinique Dentaire Boisbriand',
		'tel_label'     => $en ? '450-437-6446' : '450 437-6446',
		'tel_href'      => 'tel:+14504376446',
		'courriel'      => 'info@dentisteboisbriand.com',
		'adresse'       => $en ? '116 chemin de la Grande-Côte, Boisbriand' : '116, chemin de la Grande-Côte, Boisbriand',
		'adresse_rue'   => $en ? '116 chemin de la Grande-Côte' : '116, chemin de la Grande-Côte',
		'adresse_ville' => $en ? 'Boisbriand, Quebec J7G 1C2' : 'Boisbriand (Québec) J7G 1C2',
		// Pages françaises (ID) : WPML donne la traduction de la langue affichée.
		'rdv_url'       => vsc_page_url( 20, '/nous-joindre/', '#contact' ), // Formulaire de Nous joindre ; à remplacer par le lien de réservation en ligne s'il y en a un.
		'contact_url'   => vsc_page_url( 20, '/nous-joindre/' ),
		'equipe_url'    => vsc_page_url( 14, '/notre-equipe/' ),
		'confidentialite_url' => vsc_page_url( 3, '/politique-de-confidentialite/' ),
		// Heures : valeurs de la maquette Figma (footer).
		'heures'        => $en ? array(
			'Monday – Wednesday'  => '8:30 a.m. to 8 p.m.',
			'Thursday – Friday'   => '8:30 a.m. to 4 p.m.',
			'Saturday and Sunday' => 'Closed',
		) : array(
			'Lundi - mercredi'   => '8 h 30 à 20 h',
			'Jeudi - vendredi'   => '8 h 30 à 16 h 00',
			'Samedi et dimanche' => 'Fermé',
		),
		// Liens gérés dans Apparence → Personnaliser → Réseaux sociaux (inc/customizer.php).
		'reseaux'       => vsc_reseaux_sociaux(),
	);
}

/* =========================================================
   VERSION ANGLAISE (WPML)
   ========================================================= */

/** Vrai quand la page affichée est en anglais. */
function vsc_est_anglais() {
	$langue = apply_filters( 'wpml_current_language', null );
	return is_string( $langue ) && 0 === strpos( $langue, 'en' );
}

/**
 * Lien d'une page dans la langue affichée.
 * $id_fr = ID de la page française ; WPML renvoie sa traduction (ou la page FR s'il n'y en a pas).
 */
function vsc_page_url( $id_fr, $chemin_secours, $ancre = '' ) {
	$id  = apply_filters( 'wpml_object_id', $id_fr, 'page', true );
	$url = $id ? get_permalink( $id ) : false;
	return ( $url ? $url : home_url( $chemin_secours ) ) . $ancre;
}

/**
 * Sur une page traduite, ajoute au <body> les classes de la page française d'origine
 * (page-id-24, parent-pageid-16…) : le CSS du thème cible les ID des pages FR,
 * ce qui donne le même design aux pages EN sans dupliquer les règles.
 */
function vsc_classes_page_fr( $classes ) {
	if ( ! is_page() || ! vsc_est_anglais() ) {
		return $classes;
	}
	$id    = get_queried_object_id();
	// Langue par défaut de WPML (code « fr-ca » sur ce site, pas « fr »).
	$langue_fr = apply_filters( 'wpml_default_language', null );
	$id_fr     = (int) apply_filters( 'wpml_object_id', $id, 'page', false, $langue_fr );
	if ( $id_fr && $id_fr !== $id ) {
		$classes[] = 'page-id-' . $id_fr;
		$parent_fr = (int) wp_get_post_parent_id( $id_fr );
		if ( $parent_fr ) {
			$classes[] = 'parent-pageid-' . $parent_fr;
		}
	}
	return $classes;
}
add_filter( 'body_class', 'vsc_classes_page_fr' );

/**
 * Chaînes du thème (header, footer) en anglais.
 * Le texte source reste en français dans les gabarits ; on le remplace ici quand la page est en anglais.
 */
function vsc_chaines_anglais( $traduction, $texte ) {
	if ( ! vsc_est_anglais() ) {
		return $traduction;
	}
	$en = array(
		'Menu principal'              => 'Main menu',
		'Nous joindre'                => 'Contact us',
		'Prendre rendez-vous'         => 'Book an appointment',
		'Appeler le %s'               => 'Call %s',
		'Appeler la clinique au %s'   => 'Call the clinic at %s',
		'Ouvrir le menu'              => 'Open menu',
		'Accueil'                     => 'Home',
		'Menu du pied de page'        => 'Footer menu',
		'Heures d’ouverture'          => 'Opening hours',
		'Contact'                     => 'Contact',
		'Politique de confidentialité' => 'Privacy Policy',
		'Choisir la langue'           => 'Choose language',
	);
	return isset( $en[ $texte ] ) ? $en[ $texte ] : $traduction;
}
add_filter( 'gettext_vsc-theme', 'vsc_chaines_anglais', 10, 2 );

/**
 * Fil d'Ariane Yoast : « Accueil » devient « Home » en anglais.
 * Priorité 99 : passe après WPML SEO, qui remet le titre de la page d'accueil.
 * Le 2e filtre corrige le lien déjà construit, au cas où le texte arriverait autrement.
 */
add_filter( 'wpseo_breadcrumb_links', function ( $liens ) {
	// Premier lien = page d'accueil (/en/) : on change seulement son texte.
	if ( vsc_est_anglais() && isset( $liens[0]['text'], $liens[0]['url'] )
		&& untrailingslashit( $liens[0]['url'] ) === untrailingslashit( home_url( '/' ) ) ) {
		$liens[0]['text'] = 'Home';
	}
	return $liens;
}, 99 );
add_filter( 'wpseo_breadcrumb_single_link', function ( $lien ) {
	return vsc_est_anglais() ? str_replace( '>Accueil<', '>Home<', $lien ) : $lien;
}, 99 );

/**
 * Sélecteur de langue du header : liens vers les autres langues de la page affichée.
 * $classe = classe CSS du lien (desktop ou menu mobile) ; $libelle = 'code' (EN) ou 'nom' (English).
 */
function vsc_selecteur_langue( $classe, $libelle = 'code' ) {
	$langues = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
	if ( empty( $langues ) || ! is_array( $langues ) ) {
		return;
	}
	foreach ( $langues as $langue ) {
		if ( ! empty( $langue['active'] ) ) {
			continue;
		}
		$code  = substr( $langue['language_code'], 0, 2 );
		$texte = 'nom' === $libelle ? $langue['native_name'] : strtoupper( $code );
		printf(
			'<a class="%1$s" href="%2$s" hreflang="%3$s" lang="%3$s"%4$s>%5$s</a>',
			esc_attr( $classe ),
			esc_url( $langue['url'] ),
			esc_attr( $code ),
			'code' === $libelle ? ' aria-label="' . esc_attr( $langue['native_name'] ) . '"' : '',
			esc_html( $texte )
		);
	}
}

function vsc_theme_scripts() {
	// Polices chargées dans le <head> : le header en a besoin dès l'affichage.
	wp_enqueue_style('vsc-theme-fonts',get_template_directory_uri().'/css/fonts/fonts.css',array(),null);
	wp_enqueue_style('vsc-header-style',get_template_directory_uri().'/css/header.css',array('vsc-theme-fonts'),vsc_version('/css/header.css'));
	wp_enqueue_script( 'vsc-theme-header', get_template_directory_uri() . '/js/header.js', array(), vsc_version( '/js/header.js' ), true );
	}
add_action( 'wp_enqueue_scripts', 'vsc_theme_scripts' );

/*


*/

add_action('wp_footer',function(){
	wp_enqueue_style('vsc-mobile-style',get_template_directory_uri().'/css/mobile.css',array(),vsc_version('/css/mobile.css'));
	wp_enqueue_style('vsc-theme-style',get_template_directory_uri().'/css/style.css',array(),vsc_version('/css/style.css'));
	wp_enqueue_style('vsc-footer-style',get_template_directory_uri().'/css/footer.css',array(),vsc_version('/css/footer.css'));
	//////////////// Slick Slider CSS ///////////////
	// wp_enqueue_style('vsc-theme-slick',get_template_directory_uri().'/slick-slider/slick-theme.css',array(),null);
		


	// navigation.js (_s) remplacé par js/header.js, chargé dans vsc_theme_scripts().

	wp_enqueue_script( 'vsc-theme-skip-link-focus-fix', get_template_directory_uri() . '/js/skip-link-focus-fix.js', array(), null, true );
	
	///////////// slick slider JS ///////////
	// wp_enqueue_script( 'vsc-slick-js', get_template_directory_uri() . '/slick-slider/slick.min.js', array('jquery'), null, true );
    // wp_enqueue_script( 'vsc-slick-run', get_template_directory_uri() . '/slick-slider/run.js', array('jquery'), null, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
});

// remove wp version param from any enqueued scripts
function vc_remove_wp_ver_css_js( $src ) {
    // Fichiers du thème : on garde la version (date du fichier), sinon le navigateur garde le vieux CSS/JS en cache.
    if ( strpos( $src, get_template_directory_uri() ) === 0 )
        return $src;
    if ( strpos( $src, 'ver=' ) )
        $src = remove_query_arg( 'ver', $src );
    return $src;
}
add_filter( 'style_loader_src', 'vc_remove_wp_ver_css_js', 9999 );
add_filter( 'script_loader_src', 'vc_remove_wp_ver_css_js', 9999 );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


include_once "integrated_vc.php";

/**
 * Règle typographique du site : pas d'espace avant « ? » et « ! ».
 * Retire l'espace (normale ou insécable) dans le texte affiché seulement : balises, attributs, scripts et styles ne sont pas touchés.
 */
function vsc_ponctuation_sans_espace( $html ) {
	if ( ! is_string( $html ) || false === strpbrk( $html, '?!' ) ) {
		return $html;
	}
	$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>|<textarea\b[^>]*>.*?</textarea>|<[^>]+>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $parts ) {
		return $html;
	}
	foreach ( $parts as $i => $part ) {
		if ( $i % 2 ) {
			continue; // Balise ou bloc script/style : inchangé.
		}
		$propre = preg_replace( '/(?<=[\p{L}\p{N}»”’)])(?:\s|&nbsp;|&#160;|&#8239;|\x{00A0}|\x{202F})+(?=[?!])/u', '', $part );
		if ( null !== $propre ) {
			$parts[ $i ] = $propre;
		}
	}
	return implode( '', $parts );
}
add_filter( 'the_content', 'vsc_ponctuation_sans_espace', 99 );
<?php
/**
 * vsc-theme Theme Customizer
 *
 * @package vsc-theme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function vsc_theme_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array(
			'selector'        => '.site-title a',
			'render_callback' => 'vsc_theme_customize_partial_blogname',
		) );
		$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
			'selector'        => '.site-description',
			'render_callback' => 'vsc_theme_customize_partial_blogdescription',
		) );
	}
}
add_action( 'customize_register', 'vsc_theme_customize_register' );

/**
 * Réseaux sociaux : liste des réseaux gérés (clé = nom du fichier d'icône dans images/icons/).
 * Pour ajouter un réseau : ajouter une ligne ici + son icône SVG.
 */
function vsc_reseaux_sociaux_liste() {
	return array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'google'    => 'Fiche Google',
	);
}

/**
 * Apparence → Personnaliser → « Réseaux sociaux » : un champ URL par réseau.
 * Un champ laissé vide = l'icône n'est pas affichée (header et footer).
 */
function vsc_reseaux_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'vsc_reseaux', array(
		'title'       => __( 'Réseaux sociaux', 'vsc-theme' ),
		'description' => __( 'Adresse complète de chaque page (https://…). Laisser vide pour masquer l’icône.', 'vsc-theme' ),
		'priority'    => 35,
	) );

	foreach ( vsc_reseaux_sociaux_liste() as $cle => $label ) {
		$wp_customize->add_setting( 'vsc_reseau_' . $cle, array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'vsc_reseau_' . $cle, array(
			'label'   => $label,
			'section' => 'vsc_reseaux',
			'type'    => 'url',
			'input_attrs' => array( 'placeholder' => 'https://' ),
		) );
	}
}
add_action( 'customize_register', 'vsc_reseaux_customize_register' );

/**
 * Réseaux remplis dans le Personnaliser, prêts pour le header et le footer.
 *
 * @return array clé => array( 'url' => …, 'label' => … ) — seulement les réseaux avec une URL.
 */
function vsc_reseaux_sociaux() {
	$reseaux = array();
	foreach ( vsc_reseaux_sociaux_liste() as $cle => $label ) {
		$url = get_theme_mod( 'vsc_reseau_' . $cle, '' );
		if ( $url ) {
			$reseaux[ $cle ] = array( 'url' => $url, 'label' => $label );
		}
	}
	return $reseaux;
}

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function vsc_theme_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function vsc_theme_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function vsc_theme_customize_preview_js() {
	wp_enqueue_script( 'vsc-theme-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), '20151215', true );
}
add_action( 'customize_preview_init', 'vsc_theme_customize_preview_js' );

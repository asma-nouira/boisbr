<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package vsc-theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php $vsc_icons = get_template_directory_uri(); ?>
	<link rel="icon" href="<?php echo esc_url( $vsc_icons . '/favicon.ico' ); ?>" sizes="any">
	<link rel="icon" href="<?php echo esc_url( $vsc_icons . '/favicon.svg' ); ?>" type="image/svg+xml">
	<link rel="apple-touch-icon" href="<?php echo esc_url( $vsc_icons . '/apple-touch-icon.png' ); ?>">
	<link rel="manifest" href="<?php echo esc_url( $vsc_icons . '/site.webmanifest' ); ?>">
	<meta name="theme-color" content="#7897AB">
	<?php // Dans l'éditeur Visual Composer (iframe ?vcv-editable=1), aucune animation : tout est affiché tel quel. ?>
	<script>(function(d){var ed=/[?&]vcv-(editable|action)=/.test(location.search);try{ed=ed||(self!==top&&/[?&]vcv-action=/.test(top.location.search));}catch(e){}if(ed){d.classList.add('vsc-editeur');}else if(!matchMedia('(prefers-reduced-motion: reduce)').matches&&'IntersectionObserver' in window){d.classList.add('js-reveal');}})(document.documentElement);</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">

	<?php
	// Coordonnées : à modifier dans vsc_coordonnees() (functions.php), partagées avec le footer.
	$vsc_infos       = vsc_coordonnees();
	$vsc_icons_dir   = get_template_directory_uri() . '/images/icons';
	$vsc_tel_label   = $vsc_infos['tel_label'];
	$vsc_tel_href    = $vsc_infos['tel_href'];
	$vsc_rdv_url     = $vsc_infos['rdv_url'];
	$vsc_contact_url = $vsc_infos['contact_url'];
	$vsc_adresse     = $vsc_infos['adresse'];
	$vsc_reseaux     = $vsc_infos['reseaux'];
	?>
	<header id="masthead" class="site-header">
		<div class="site-header__inner">

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'vsc-theme' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'main-menu',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => false,
				) );
				?>

				<?php // Contenu affiché seulement dans le menu mobile. ?>
				<div class="mobile-menu-extra">
					<a class="mobile-menu-extra__link" href="<?php echo esc_url( $vsc_contact_url ); ?>"><?php esc_html_e( 'Nous joindre', 'vsc-theme' ); ?></a>
					<?php // Sélecteur de langue (WPML) : « English » / « Français ». ?>
					<?php vsc_selecteur_langue( 'mobile-menu-extra__link mobile-menu-extra__langue', 'nom' ); ?>
					<div class="mobile-menu-extra__buttons">
						<a class="btn btn--primary btn--rdv-mobile" href="<?php echo esc_url( $vsc_rdv_url ); ?>"><?php esc_html_e( 'Prendre rendez-vous', 'vsc-theme' ); ?></a>
						<a class="btn btn--appel" href="<?php echo esc_attr( $vsc_tel_href ); ?>"><?php echo esc_html( sprintf( __( 'Appeler le %s', 'vsc-theme' ), $vsc_tel_label ) ); ?></a>
					</div>
					<?php // Menu mobile : Facebook et Instagram seulement, comme la maquette (si remplis dans le Personnaliser). ?>
					<?php $vsc_reseaux_mobile = array_intersect_key( $vsc_reseaux, array_flip( array( 'facebook', 'instagram' ) ) ); ?>
					<?php if ( $vsc_reseaux_mobile ) : ?>
					<div class="social-links">
						<?php foreach ( $vsc_reseaux_mobile as $vsc_reseau => $vsc_info ) : ?>
							<a class="social-links__item" href="<?php echo esc_url( $vsc_info['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $vsc_info['label'] ); ?>">
								<img src="<?php echo esc_url( $vsc_icons_dir . '/' . $vsc_reseau . '.svg' ); ?>" width="38" height="38" alt="">
							</a>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
					<p class="mobile-menu-extra__address"><?php echo esc_html( $vsc_adresse ); ?></p>
				</div>
			</nav><!-- #site-navigation -->

			<div class="site-branding">
				<?php the_custom_logo(); ?>
			</div><!-- .site-branding -->

			<div class="header-actions">
				<a class="header-actions__link" href="<?php echo esc_url( $vsc_contact_url ); ?>"><?php esc_html_e( 'Nous joindre', 'vsc-theme' ); ?></a>
				<a class="btn btn--tel" href="<?php echo esc_attr( $vsc_tel_href ); ?>"><?php echo esc_html( $vsc_tel_label ); ?></a>
				<a class="btn btn--primary btn--small" href="<?php echo esc_url( $vsc_rdv_url ); ?>"><?php esc_html_e( 'Prendre rendez-vous', 'vsc-theme' ); ?></a>
				<?php if ( $vsc_reseaux ) : ?>
				<div class="social-links">
					<?php foreach ( $vsc_reseaux as $vsc_reseau => $vsc_info ) : ?>
						<a class="social-links__item" href="<?php echo esc_url( $vsc_info['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $vsc_info['label'] ); ?>">
							<img src="<?php echo esc_url( $vsc_icons_dir . '/' . $vsc_reseau . '.svg' ); ?>" width="38" height="38" alt="">
						</a>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
				<?php // Sélecteur de langue (WPML) : « EN » sur le site français, « FR » sur le site anglais. ?>
				<nav class="header-langue" aria-label="<?php esc_attr_e( 'Choisir la langue', 'vsc-theme' ); ?>">
					<?php vsc_selecteur_langue( 'header-langue__lien' ); ?>
				</nav>
			</div><!-- .header-actions -->

			<div class="header-mobile-buttons">
				<a class="round-btn round-btn--call" href="<?php echo esc_attr( $vsc_tel_href ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Appeler la clinique au %s', 'vsc-theme' ), $vsc_tel_label ) ); ?>">
					<img src="<?php echo esc_url( $vsc_icons_dir . '/phone.svg' ); ?>" width="20" height="20" alt="">
				</a>
				<button class="round-btn round-btn--menu menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'vsc-theme' ); ?>">
					<span class="menu-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
				</button>
			</div>

		</div>
	</header><!-- #masthead -->

	<div id="content" class="site-content">

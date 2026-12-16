<?php
/**
 * Page 404 (adresse introuvable).
 *
 * @package vsc-theme
 */

// Titre de l'onglet en français (Yoast affiche « Page not found » par défaut).
add_filter( 'wpseo_title', function () {
	return 'Page introuvable - ' . get_bloginfo( 'name' );
} );

get_header();
?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main">

			<section class="page-404">
				<div class="page-404__chiffre" aria-hidden="true">
					<span>404</span>
					<svg viewBox="0 0 400 135"><path pathLength="100" d="M20 12 A200 200 0 0 0 380 12"/></svg>
				</div>

				<h1 class="h2">Oups, cette page est introuvable</h1>
				<p class="texte">La page a peut-être été déplacée, ou l’adresse contient une erreur. Cherchez ce qu’il vous faut ci-dessous, ou revenez à l’accueil.</p>

				<?php get_search_form(); ?>

				<div class="btn-group">
					<a class="btn btn--lg btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l’accueil</a>
				</div>

				<?php get_template_part( 'template-parts/liens', 'utiles' ); ?>
			</section>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();

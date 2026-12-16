<?php
/**
 * Page des résultats de recherche (adresse : /?s=mot).
 *
 * @package vsc-theme
 */

global $wp_query;
$vsc_terme = trim( get_search_query( false ) );
$vsc_total = (int) $wp_query->found_posts;

// Titre de l'onglet en français (Yoast affiche « You searched for… » par défaut).
add_filter( 'wpseo_title', function () use ( $vsc_terme ) {
	$debut = '' === $vsc_terme ? 'Recherche' : 'Recherche : ' . str_replace( array( '<', '>' ), '', $vsc_terme );
	return $debut . ' - ' . get_bloginfo( 'name' );
} );

/**
 * Résumé d'un résultat : l'extrait ou la méta description Yoast si on en a écrit un,
 * sinon le premier vrai paragraphe de la page. (L'extrait automatique de WordPress
 * commence par le texte du hero et le surtitre, donc il est illisible ici.)
 */
$vsc_resume = function ( $post ) {
	$texte = $post->post_excerpt;
	if ( ! $texte ) {
		$texte = (string) get_post_meta( $post->ID, '_yoast_wpseo_metadesc', true );
		$texte = false === strpos( $texte, '%%' ) ? $texte : ''; // variables Yoast non remplacées
	}
	if ( ! $texte && preg_match_all( '#<p\b[^>]*>(.*?)</p>#is', strip_shortcodes( $post->post_content ), $paragraphes ) ) {
		foreach ( $paragraphes[1] as $p ) {
			$p = trim( html_entity_decode( wp_strip_all_tags( $p ), ENT_QUOTES, 'UTF-8' ) );
			if ( mb_strlen( $p ) >= 70 ) {
				$texte = $p;
				break;
			}
		}
	}
	return wp_trim_words( $texte, 30, '…' );
};

get_header();
?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main page-recherche">

			<header class="page-recherche__entete">
				<p class="surtitre">Recherche</p>
				<h1 class="h2">
					<?php
					if ( '' === $vsc_terme ) {
						echo 'Que cherchez-vous?';
					} elseif ( ! $vsc_total ) {
						echo 'Aucun résultat pour «&nbsp;' . esc_html( $vsc_terme ) . '&nbsp;»';
					} else {
						echo esc_html( number_format_i18n( $vsc_total ) ) . ( $vsc_total > 1 ? ' résultats' : ' résultat' ) . ' pour «&nbsp;' . esc_html( $vsc_terme ) . '&nbsp;»';
					}
					?>
				</h1>
				<?php get_search_form(); ?>
			</header>

			<?php if ( '' !== $vsc_terme && have_posts() ) : ?>

				<div class="page-recherche__resultats">
					<ul class="resultats">
						<?php
						while ( have_posts() ) :
							the_post();
							$vsc_parent = wp_get_post_parent_id( get_the_ID() );
							$vsc_texte  = $vsc_resume( get_post() );
							?>
							<li class="resultat">
								<?php if ( $vsc_parent ) : ?>
									<p class="surtitre"><?php echo esc_html( get_the_title( $vsc_parent ) ); ?></p>
								<?php endif; ?>
								<h2 class="resultat__titre"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<?php if ( $vsc_texte ) : ?>
									<p class="texte"><?php echo esc_html( $vsc_texte ); ?></p>
								<?php endif; ?>
								<span class="resultat__lien" aria-hidden="true">En savoir plus
									<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 8h13M9 3l5 5-5 5"/></svg>
								</span>
							</li>
						<?php endwhile; ?>
					</ul>

					<?php
					the_posts_pagination( array(
						'mid_size'           => 1,
						'prev_text'          => 'Précédent',
						'next_text'          => 'Suivant',
						'screen_reader_text' => 'Pages de résultats',
						'aria_label'         => 'Pages de résultats',
					) );
					?>
				</div>

			<?php else : ?>

				<div class="page-recherche__vide">
					<?php if ( '' !== $vsc_terme ) : ?>
						<p class="texte">Essayez un autre mot, comme «&nbsp;nettoyage&nbsp;» ou «&nbsp;couronne&nbsp;», ou appelez-nous au <a href="tel:+14504376446">450&nbsp;437-6446</a>.</p>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/liens', 'utiles' ); ?>
				</div>

			<?php endif; ?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();

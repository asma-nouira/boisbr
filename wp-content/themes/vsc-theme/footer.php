<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package vsc-theme
 */

?>

	</div><!-- #content -->

	<?php
	// Coordonnées : à modifier dans vsc_coordonnees() (functions.php).
	$vsc_infos     = vsc_coordonnees();
	$vsc_theme_uri = get_template_directory_uri();
	$vsc_privacy   = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/politique-de-confidentialite/' );
	?>
	<footer id="colophon" class="site-footer">
		<div class="site-footer__inner">

			<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $vsc_infos['nom'] . ' — ' . __( 'Accueil', 'vsc-theme' ) ); ?>">
				<img src="<?php echo esc_url( $vsc_theme_uri . '/images/logo-blanc.svg' ); ?>" width="270" height="142" alt="">
			</a>

			<div class="site-footer__col site-footer__adresse">
				<p class="site-footer__titre"><?php echo esc_html( $vsc_infos['nom'] ); ?></p>
				<address>
					<?php echo esc_html( $vsc_infos['adresse_rue'] ); ?><br>
					<?php echo esc_html( $vsc_infos['adresse_ville'] ); ?>
				</address>
			</div>

			<nav class="site-footer__col site-footer__menu" aria-label="<?php esc_attr_e( 'Menu du pied de page', 'vsc-theme' ); ?>">
				<?php
				// Menu « Pied de page » s'il est assigné, sinon les liens principaux du menu du header.
				wp_nav_menu( array(
					'theme_location' => has_nav_menu( 'menu-footer' ) ? 'menu-footer' : 'menu-1',
					'menu_class'     => 'site-footer__liens',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
				?>
			</nav>

			<div class="site-footer__col site-footer__heures">
				<p class="site-footer__titre"><?php esc_html_e( 'Heures d’ouverture', 'vsc-theme' ); ?></p>
				<dl>
					<?php foreach ( $vsc_infos['heures'] as $vsc_jours => $vsc_plage ) : ?>
						<div><dt><?php echo esc_html( $vsc_jours ); ?></dt><dd><?php echo esc_html( $vsc_plage ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php // Liens gérés dans Apparence → Personnaliser → Réseaux sociaux. ?>
				<?php if ( $vsc_infos['reseaux'] ) : ?>
				<div class="social-links site-footer__reseaux">
					<?php foreach ( $vsc_infos['reseaux'] as $vsc_reseau => $vsc_info ) : ?>
						<a class="social-links__item" href="<?php echo esc_url( $vsc_info['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $vsc_info['label'] ); ?>">
							<img src="<?php echo esc_url( $vsc_theme_uri . '/images/icons/' . $vsc_reseau . '.svg' ); ?>" width="38" height="38" alt="">
						</a>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>

			<div class="site-footer__col site-footer__contact">
				<p class="site-footer__titre"><?php esc_html_e( 'Contact', 'vsc-theme' ); ?></p>
				<ul class="site-footer__liens">
					<li><a href="<?php echo esc_attr( $vsc_infos['tel_href'] ); ?>">T.&nbsp;<?php echo esc_html( $vsc_infos['tel_label'] ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( antispambot( $vsc_infos['courriel'] ) ); ?>"><?php echo esc_html( antispambot( $vsc_infos['courriel'] ) ); ?></a></li>
				</ul>
				<p class="site-footer__legal"><a href="<?php echo esc_url( $vsc_privacy ); ?>"><?php esc_html_e( 'Politique de confidentialité', 'vsc-theme' ); ?></a></p>
			</div>

		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
<script>
/* ===== JS DU BLOC ===== */
(function () {
  var blocs = document.querySelectorAll('.hero-clinique');
  var reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches
            || document.documentElement.classList.contains('vsc-editeur');

  function glisserTexte(bloc) {
    var tp = bloc.querySelector('textPath');
    if (!tp || reduit) return;
    var debut = null, duree = 1400, delai = 1100;
    function frame(t) {
      if (!debut) debut = t;
      var p = Math.min(Math.max((t - debut - delai) / duree, 0), 1);
      var e = 1 - Math.pow(1 - p, 3);              // ease-out
      tp.setAttribute('startOffset', (14 * (1 - e)).toFixed(2) + '%');
      if (p < 1) requestAnimationFrame(frame);
    }
    tp.setAttribute('startOffset', '14%');
    requestAnimationFrame(frame);
  }

  function jouer(bloc) { bloc.classList.add('is-visible'); glisserTexte(bloc); }

  if (!('IntersectionObserver' in window)) { blocs.forEach(jouer); return; }
  var io = new IntersectionObserver(function (entrees) {
    entrees.forEach(function (en) {
      if (en.isIntersecting) { jouer(en.target); io.unobserve(en.target); }
    });
  }, { threshold: 0.35 });
  blocs.forEach(function (b) { io.observe(b); });
  window.__jouerHero = jouer;
})();
/* ===== FIN JS ===== */
</script>
</body>
</html>

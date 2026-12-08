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

	<footer id="colophon" class="site-footer">
		<div class="site-info">
		
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
<script>
/* ===== JS DU BLOC ===== */
(function () {
  var blocs = document.querySelectorAll('.hero-clinique');
  var reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

document.querySelector('.replay').addEventListener('click', function () {
  var b = document.querySelector('.hero-clinique');
  b.classList.add('sans-transition');
  b.classList.remove('is-visible');
  void b.offsetWidth;
  b.classList.remove('sans-transition');
  setTimeout(function () { window.__jouerHero(b); }, 50);
});
</script>
</body>
</html>

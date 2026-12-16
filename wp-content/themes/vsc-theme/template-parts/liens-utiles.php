<?php
/**
 * Liens vers les pages principales — page 404 et recherche sans résultat.
 * Pour ajouter une page : ajouter une ligne ici (adresse => texte).
 *
 * @package vsc-theme
 */

$vsc_liens = array(
	'/nos-services/'                  => 'Nos services',
	'/nos-services/urgence-dentaire/' => 'Urgence dentaire',
	'/notre-equipe/'                  => 'Notre équipe',
	'/info-patient/'                  => 'Info patient',
	'/nous-joindre/'                  => 'Nous joindre',
);
?>
<nav class="liens-utiles" aria-label="Pages utiles">
	<p class="surtitre">Pages utiles</p>
	<ul>
		<?php foreach ( $vsc_liens as $vsc_adresse => $vsc_texte ) : ?>
			<li><a href="<?php echo esc_url( home_url( $vsc_adresse ) ); ?>"><?php echo esc_html( $vsc_texte ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>

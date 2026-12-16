<?php
/**
 * Champ de recherche du site — utilisé par get_search_form() (page de recherche et page 404).
 *
 * @package vsc-theme
 */

$vsc_champ_id = wp_unique_id( 'recherche-' );
?>
<form role="search" method="get" class="recherche-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visuellement-cache" for="<?php echo esc_attr( $vsc_champ_id ); ?>">Rechercher sur le site</label>
	<input type="search" id="<?php echo esc_attr( $vsc_champ_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="Un soin, une question…" required>
	<button type="submit" class="btn btn--lg btn--beige">Rechercher</button>
</form>

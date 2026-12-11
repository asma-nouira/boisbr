<?php
/**
 * Shortcode [vsc_map] : carte personnalisée de la clinique (page Nous joindre).
 *
 * Carte Leaflet (aucune clé d’API requise), tuiles OpenStreetMap teintées aux couleurs du site (filtre CSS),
 * repère personnalisé (images/icons/repere-clinique.svg) et étiquette « Obtenir l'itinéraire ».
 * Leaflet est fourni dans le thème (js/leaflet/) et n'est chargé que sur les pages qui utilisent le shortcode.
 *
 * Attributs (facultatifs) :
 *   [vsc_map lat="45.6158047" lng="-73.8180164" zoom="16"]
 */
function vsc_map( $atts ) {
	$a = shortcode_atts(
		array(
			'lat'     => '45.6158047',
			'lng'     => '-73.8180164',
			'zoom'    => '16',
			'nom'     => 'Clinique dentaire Boisbriand',
			'adresse' => '116, chemin de la Grande-Côte',
			'lien'    => 'https://www.google.com/maps/place/Clinique+dentaire+Boisbriand/@45.6158084,-73.8205913,17z/data=!4m14!1m7!3m6!1s0x4cc9265b710cc7d9:0xba6978faa4e3e69c!2sClinique+dentaire+Boisbriand!8m2!3d45.6158047!4d-73.8180164!16s%2Fg%2F1wk6zcwx!3m5!1s0x4cc9265b710cc7d9:0xba6978faa4e3e69c!8m2!3d45.6158047!4d-73.8180164!16s%2Fg%2F1wk6zcwx?entry=ttu',
		),
		$atts,
		'vsc_map'
	);

	$dir = get_template_directory_uri();
	wp_enqueue_style( 'leaflet', $dir . '/js/leaflet/leaflet.css', array(), '1.9.4' );
	wp_enqueue_script( 'leaflet', $dir . '/js/leaflet/leaflet.js', array(), '1.9.4', true );

	static $n = 0;
	$id = 'vsc-map-' . ( ++$n );

	$etiquette = '<div class="carte-clinique__etiquette">'
		. '<p class="carte-clinique__nom">' . esc_html( $a['nom'] ) . '</p>'
		. '<p class="carte-clinique__adresse">' . esc_html( $a['adresse'] ) . '</p>'
		. '<a class="carte-clinique__lien" href="' . esc_url( $a['lien'] ) . '" target="_blank" rel="noopener">Obtenir l’itinéraire →</a>'
		. '</div>';
	$repere = '<img class="carte-clinique__repere" src="' . esc_url( $dir . '/images/icons/repere-clinique.svg' ) . '" width="56" height="72" alt="">';

	$config = array(
		'id'     => $id,
		'lat'    => (float) $a['lat'],
		'lng'    => (float) $a['lng'],
		'zoom'   => (int) $a['zoom'],
		'marque' => $repere . $etiquette,
	);

	// Initialisation : la carte n'est créée qu'à l'approche de l'écran (tuiles chargées au besoin).
	$js = '(function(c){var el=document.getElementById(c.id);if(!el||!window.L)return;'
		. 'function init(){var mobile=window.matchMedia("(max-width: 1023px)").matches;'
		. 'var map=L.map(el,{center:[c.lat,c.lng],zoom:c.zoom,scrollWheelZoom:false,dragging:!L.Browser.mobile,tap:false,zoomControl:true,attributionControl:true});'
		. 'map.zoomControl.setPosition("bottomright");'
		. 'L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png",{maxZoom:19,attribution:"&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a>"}).addTo(map);'
		. 'var icone=L.divIcon({className:"carte-clinique__marque",html:c.marque,iconSize:[56,72],iconAnchor:[28,72]});'
		. 'L.marker([c.lat,c.lng],{icon:icone,keyboard:false,interactive:false}).addTo(map);'
		// Desktop : repère à gauche du centre et plus bas pour laisser la place à l’étiquette (maquette) ; mobile : centré, plus bas
		. 'var dx=mobile?0:Math.round(124*el.offsetWidth/1920),dy=mobile?-70:Math.round(-100*el.offsetWidth/1920);map.panBy([dx,dy],{animate:false});}'
		. 'if("IntersectionObserver" in window){var io=new IntersectionObserver(function(e){if(e[0].isIntersecting){io.disconnect();init();}},{rootMargin:"300px"});io.observe(el);}else{init();}'
		. '})(' . wp_json_encode( $config ) . ');';
	wp_add_inline_script( 'leaflet', $js );

	return '<div class="carte-clinique"><div id="' . esc_attr( $id ) . '" class="carte-clinique__carte" role="region" aria-label="' . esc_attr( 'Carte : ' . $a['nom'] . ', ' . $a['adresse'] . ', Boisbriand' ) . '"></div></div>';
}

add_shortcode( 'vsc_map', 'vsc_map' );

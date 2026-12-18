/**
 * Header — menu mobile (burger) et sous-menus (desktop + mobile).
 */
( function () {
	var header = document.getElementById( 'masthead' );
	var nav = document.getElementById( 'site-navigation' );
	var toggle = header ? header.querySelector( '.menu-toggle' ) : null;
	if ( ! header || ! nav ) {
		return;
	}

	var desktop = window.matchMedia( '(min-width: 1280px)' );

	// Version anglaise (WPML met lang="en-US" sur <html>) : libellés d'accessibilité en anglais.
	var TXT = /^en/i.test( document.documentElement.lang ) ?
		{ ouvrir: 'Open menu', fermer: 'Close menu', sousMenu: 'Show submenu ' } :
		{ ouvrir: 'Ouvrir le menu', fermer: 'Fermer le menu', sousMenu: 'Afficher le sous-menu ' };

	/* ---------- Sticky : état « défilé » (header compact + ombre) ---------- */
	var ticking = false;
	// Desktop : le header ne se compacte qu'une fois les 52 px qu'il perd (sur 1920) passés sous lui,
	// pour qu'aucun vide n'apparaisse entre le header et la page (voir la marge dans header.scss).
	function updateScrolled() {
		var seuil = desktop.matches ? Math.ceil( 52 * window.innerWidth / 1920 ) + 1 : 10;
		header.classList.toggle( 'is-scrolled', window.scrollY > seuil );
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( updateScrolled );
		}
	}, { passive: true } );
	updateScrolled();

	/* ---------- Burger ---------- */
	function setMenuOpen( open ) {
		header.classList.toggle( 'is-menu-open', open );
		document.body.classList.toggle( 'menu-mobile-ouvert', open );
		if ( toggle ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			toggle.setAttribute( 'aria-label', open ? TXT.fermer : TXT.ouvrir );
		}
	}

	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			setMenuOpen( ! header.classList.contains( 'is-menu-open' ) );
		} );
	}

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) {
			return;
		}
		closeAllSubmenus();
		if ( header.classList.contains( 'is-menu-open' ) ) {
			setMenuOpen( false );
			toggle && toggle.focus();
		}
	} );

	desktop.addEventListener( 'change', function () {
		setMenuOpen( false );
		closeAllSubmenus();
	} );

	/* ---------- Sous-menus : bouton chevron ajouté à chaque parent ---------- */
	var parents = nav.querySelectorAll( '.menu-item-has-children' );

	function closeAllSubmenus( except ) {
		parents.forEach( function ( item ) {
			if ( item !== except ) {
				item.classList.remove( 'is-open' );
				var btn = item.querySelector( ':scope > .submenu-toggle' );
				btn && btn.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	parents.forEach( function ( item, i ) {
		var link = item.querySelector( ':scope > a' );
		var sub = item.querySelector( ':scope > .sub-menu' );
		if ( ! link || ! sub ) {
			return;
		}
		sub.id = sub.id || 'sous-menu-' + ( i + 1 );

		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'submenu-toggle';
		btn.setAttribute( 'aria-expanded', 'false' );
		btn.setAttribute( 'aria-controls', sub.id );
		btn.setAttribute( 'aria-label', TXT.sousMenu + link.textContent.trim() );
		btn.innerHTML = '<svg width="12" height="8" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		link.insertAdjacentElement( 'afterend', btn );

		btn.addEventListener( 'click', function () {
			var open = ! item.classList.contains( 'is-open' );
			if ( desktop.matches ) {
				closeAllSubmenus( item );
			}
			item.classList.toggle( 'is-open', open );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );

		// Desktop : fermer quand le focus ou la souris quitte le parent.
		item.addEventListener( 'focusout', function ( e ) {
			if ( desktop.matches && ! item.contains( e.relatedTarget ) ) {
				item.classList.remove( 'is-open' );
				btn.setAttribute( 'aria-expanded', 'false' );
			}
		} );
		item.addEventListener( 'mouseleave', function () {
			if ( desktop.matches ) {
				item.classList.remove( 'is-open' );
				btn.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		// Mobile : la rubrique courante est ouverte par défaut.
		if ( ! desktop.matches && item.matches( '.current-menu-item, .current-menu-ancestor, .current-menu-parent' ) ) {
			item.classList.add( 'is-open' );
			btn.setAttribute( 'aria-expanded', 'true' );
		}
	} );
}() );
( function () {
	if ( ! document.documentElement.classList.contains( 'js-reveal' ) ) {
		return;
	}
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( e.isIntersecting ) {
				e.target.classList.add( 'is-visible' );
				io.unobserve( e.target );
			}
		} );
	}, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 } );

	/* Blocs des pages de soins (montés dans VC sans classes reveal) :
	   même animation que l'accueil, ajoutée ici pour ne rien avoir à cocher dans l'éditeur.
	   Titre puis texte puis bouton, en cascade ; la photo s'ouvre à part. */
	function anime( el, delai ) {
		if ( el && ! el.classList.contains( 'reveal' ) ) {
			el.classList.add( 'reveal' );
			if ( delai ) {
				el.classList.add( 'reveal--d' + Math.min( delai, 4 ) );
			}
		}
	}
	document.querySelectorAll( '.bloc-image-texte__texte .vce-col-content, .bloc-formulaire__texte .vce-col-content, .bloc-formulaire__form .vce-col-content' ).forEach( function ( col ) {
		var d = 0;
		Array.prototype.forEach.call( col.querySelectorAll( 'h2, .sous-titre, .texte, .accroche, .formulaire-rdv__intro, .btn-group, .wpcf7' ), function ( el ) {
			// Un élément déjà dans un autre élément animé ne s'anime pas une 2e fois
			if ( el.parentElement.closest( '.reveal' ) ) {
				return;
			}
			anime( el, d );
			d++;
		} );
	} );
	document.querySelectorAll( '.bloc-citation .citation' ).forEach( function ( el ) { anime( el, 0 ); } );
	document.querySelectorAll( '.bloc-image-texte__photo' ).forEach( function ( photo ) {
		photo.classList.add( 'reveal', 'reveal--photo' );
	} );
	// Carrousel : les cartes hors écran (à droite) ne seraient jamais « vues » ;
	// toutes les cartes apparaissent donc ensemble quand le carrousel arrive à l'écran.
	var carrousels = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( e.isIntersecting ) {
				e.target.querySelectorAll( '.carte-soin' ).forEach( function ( c ) { c.classList.add( 'is-visible' ); } );
				carrousels.unobserve( e.target );
			}
		} );
	}, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 } );
	document.querySelectorAll( '.services-carrousel' ).forEach( function ( rangee ) {
		rangee.querySelectorAll( '.carte-soin' ).forEach( function ( carte, i ) {
			anime( carte, i % 3 );
		} );
		carrousels.observe( rangee );
	} );

	document.querySelectorAll( '.reveal' ).forEach( function ( el ) {
		if ( ! el.closest( '.services-carrousel' ) ) {
			io.observe( el );
		}
	} );
}() );
/* Galerie qui défile vers le haut (bloc « Notre clinique »).
   - Répète les photos de chaque colonne pour une boucle sans fin et sans trou,
     même s'il y a peu de photos.
   - Durée calculée selon la vitesse (data-vitesse, en px/s).
   - Bouton pause (accessibilité), pause au survol (souris seulement) et hors écran.
   Rien ne bouge dans l'éditeur Visual Composer ni si l'utilisateur a réduit les animations. */
( function () {
	var html = document.documentElement;
	if ( html.classList.contains( 'vsc-editeur' ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	function copier( item, piste ) {
		var copie = item.cloneNode( true );
		copie.setAttribute( 'aria-hidden', 'true' );
		copie.querySelectorAll( 'img' ).forEach( function ( img ) { img.alt = ''; img.loading = 'eager'; } );
		piste.appendChild( copie );
	}

	document.querySelectorAll( '.galerie-defilante' ).forEach( function ( galerie ) {
		var pistes = Array.prototype.slice.call( galerie.querySelectorAll( '.galerie-defilante__piste' ) );
		var zone = galerie.closest( '.notre-clinique' );
		var originaux = pistes.map( function ( piste ) { return Array.prototype.slice.call( piste.children ); } );
		if ( ! originaux.some( function ( o ) { return o.length; } ) ) {
			return;
		}

		// Construit la piste : une « série » au moins aussi haute que la colonne, puis une 2e série identique.
		// L'animation remonte d'exactement une série, donc la boucle est invisible.
		function construire() {
			pistes.forEach( function ( piste, i ) {
				var items = originaux[ i ];
				if ( ! items.length ) {
					return;
				}
				while ( piste.children.length > items.length ) {
					piste.removeChild( piste.lastElementChild );
				}
				// Hauteur réellement visible : du haut de la colonne jusqu'au bas du bloc qui coupe
				// (.notre-clinique). Fonctionne aussi quand la galerie est montée avec des colonnes VC,
				// qui grandissent avec leur contenu au lieu de suivre la hauteur du bloc.
				var hauteurCol = zone
					? zone.getBoundingClientRect().bottom - piste.parentNode.getBoundingClientRect().top
					: piste.parentNode.clientHeight;
				var garde = 0;
				while ( piste.scrollHeight < hauteurCol && garde++ < 10 ) {
					items.forEach( function ( item ) { copier( item, piste ); } );
				}
				Array.prototype.slice.call( piste.children ).forEach( function ( item ) { copier( item, piste ); } );

				var vitesse = parseFloat( piste.getAttribute( 'data-vitesse' ) ) || 30;
				var distance = piste.scrollHeight / 2;
				piste.style.setProperty( '--duree', Math.max( distance / vitesse, 5 ).toFixed( 2 ) + 's' );
			} );
		}

		// Ne reconstruit que si la largeur change (évite les sauts quand la barre d'adresse mobile bouge).
		var largeur = window.innerWidth;
		var minuterie;
		window.addEventListener( 'resize', function () {
			if ( window.innerWidth === largeur ) {
				return;
			}
			largeur = window.innerWidth;
			clearTimeout( minuterie );
			minuterie = setTimeout( construire, 200 );
		} );

		construire();
		galerie.classList.add( 'est-anime' );

		// Le CSS du thème est chargé dans le footer : on remesure une fois la page chargée,
		// et si la hauteur du bloc change (police, CSS en retard, contenu VC…).
		window.addEventListener( 'load', construire );
		if ( zone && 'ResizeObserver' in window ) {
			var hauteurZone = zone.clientHeight;
			new ResizeObserver( function () {
				if ( zone.clientHeight === hauteurZone ) {
					return;
				}
				hauteurZone = zone.clientHeight;
				clearTimeout( minuterie );
				minuterie = setTimeout( construire, 200 );
			} ).observe( zone );
		}

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entrees ) {
				galerie.classList.toggle( 'est-pause', ! entrees[ 0 ].isIntersecting );
			} ).observe( galerie );
		}
	} );
}() );

/* Diaporama en fondu (photo d'équipe) : une photo toutes les 5-6 s */
( function () {
	var html = document.documentElement;
	if ( html.classList.contains( 'vsc-editeur' ) || matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	document.querySelectorAll( '.diaporama' ).forEach( function ( diapo ) {
		var photos = diapo.querySelectorAll( ':scope > img' );
		if ( photos.length < 2 ) {
			return;
		}
		var delai = parseInt( diapo.dataset.delai, 10 ) || 5500;
		var index = 0;
		var minuterie = null;
		var visible = true;
		var arrete = false;

		photos[ 0 ].classList.add( 'est-active' );
		diapo.classList.add( 'est-pret' );

		function suivante() {
			var prochaine = photos[ ( index + 1 ) % photos.length ];
			// On attend que la prochaine photo soit chargée pour éviter un fondu vers du vide
			if ( ! prochaine.complete ) {
				prochaine.loading = 'eager';
				prochaine.addEventListener( 'load', planifier, { once: true } );
				return;
			}
			photos[ index ].classList.remove( 'est-active' );
			index = ( index + 1 ) % photos.length;
			photos[ index ].classList.add( 'est-active' );
			planifier();
		}
		function planifier() {
			clearTimeout( minuterie );
			if ( visible && ! arrete ) {
				minuterie = setTimeout( suivante, delai );
			}
		}

		// Pause au survol de la photo
		diapo.addEventListener( 'mouseenter', function () { arrete = true; planifier(); } );
		diapo.addEventListener( 'mouseleave', function () { arrete = false; planifier(); } );

		// Arrêt quand le bloc est hors écran
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entrees ) {
				visible = entrees[ 0 ].isIntersecting;
				planifier();
			} ).observe( diapo );
		} else {
			planifier();
		}
	} );
}() );

/* Carrousel « Nos soins » (mobile / tablette) : points de navigation sous les cartes.
   Le défilement lui-même est en CSS (scroll-snap) ; les points sont cachés en desktop. */
( function () {
	document.querySelectorAll( '.nos-soins__cartes' ).forEach( function ( rangee ) {
		var piste = rangee.querySelector( '.vce-row-content' );
		var cartes = piste ? Array.prototype.slice.call( piste.querySelectorAll( '.carte-soin' ) ) : [];
		// Visual Composer peut enregistrer les points ajoutés dans l'éditeur : on retire ces copies,
		// et on n'en ajoute pas dans l'éditeur pour qu'elles ne soient plus enregistrées.
		rangee.querySelectorAll( '.carrousel-points' ).forEach( function ( vieux ) { vieux.remove(); } );
		if ( cartes.length < 2 || document.documentElement.classList.contains( 'vsc-editeur' ) ) {
			return;
		}
		var points = document.createElement( 'div' );
		points.className = 'carrousel-points';
		points.setAttribute( 'role', 'group' );
		points.setAttribute( 'aria-label', /^en/i.test( document.documentElement.lang ) ? 'Choose a service' : 'Choisir un service' );
		var boutons = cartes.map( function ( carte, i ) {
			var titre = carte.querySelector( 'h2, h3, h4' );
			var bouton = document.createElement( 'button' );
			bouton.type = 'button';
			bouton.className = 'carrousel-points__point';
			bouton.setAttribute( 'aria-label', titre ? titre.textContent.trim() : 'Service ' + ( i + 1 ) );
			bouton.addEventListener( 'click', function () {
				var decalage = carte.getBoundingClientRect().left - piste.getBoundingClientRect().left - parseFloat( getComputedStyle( piste ).paddingLeft );
				piste.scrollBy( { left: decalage, behavior: 'smooth' } );
			} );
			points.appendChild( bouton );
			return bouton;
		} );
		rangee.appendChild( points );

		// Point actif = carte la plus proche du bord gauche
		var attente;
		function majPoints() {
			var gauche = piste.getBoundingClientRect().left + parseFloat( getComputedStyle( piste ).paddingLeft );
			var actif = 0, min = Infinity;
			cartes.forEach( function ( carte, i ) {
				var d = Math.abs( carte.getBoundingClientRect().left - gauche );
				if ( d < min ) { min = d; actif = i; }
			} );
			// Tout au bout du défilement : la dernière carte est active
			if ( piste.scrollLeft + piste.clientWidth >= piste.scrollWidth - 2 ) {
				actif = cartes.length - 1;
			}
			boutons.forEach( function ( b, i ) { b.setAttribute( 'aria-current', i === actif ? 'true' : 'false' ); } );
		}
		piste.addEventListener( 'scroll', function () {
			cancelAnimationFrame( attente );
			attente = requestAnimationFrame( majPoints );
		}, { passive: true } );
		window.addEventListener( 'resize', majPoints );
		majPoints();
	} );
}() );

/* Page « Nos services » : flèches ← → du carrousel des familles de soins.
   Le défilement est en CSS (scroll-snap) ; chaque flèche avance d'une carte. */
( function () {
	var fleche = function ( d ) {
		return '<svg viewBox="0 0 40 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="' + d + '"/></svg>';
	};
	document.querySelectorAll( '.services-carrousel' ).forEach( function ( rangee ) {
		var piste = rangee.querySelector( ':scope > .vce-row-content' );
		var cartes = piste ? piste.querySelectorAll( ':scope > .carte-soin' ) : [];
		// Visual Composer peut enregistrer les flèches ajoutées dans l'éditeur (flèches en double) :
		// on retire ces copies, et on n'en ajoute pas dans l'éditeur pour qu'elles ne soient plus enregistrées.
		rangee.querySelectorAll( '.carrousel-fleches' ).forEach( function ( vieux ) { vieux.remove(); } );
		if ( cartes.length < 2 || document.documentElement.classList.contains( 'vsc-editeur' ) ) {
			return;
		}
		var zone = document.createElement( 'div' );
		zone.className = 'carrousel-fleches';
		zone.innerHTML =
			'<button type="button" aria-label="Services précédents">' + fleche( 'M39 12H2M12 2 2 12l10 10' ) + '</button>' +
			'<button type="button" aria-label="Services suivants">' + fleche( 'M1 12h37M28 2l10 10-10 10' ) + '</button>';
		rangee.appendChild( zone );
		var prec = zone.children[ 0 ], suiv = zone.children[ 1 ];

		function pas() {
			var gap = parseFloat( getComputedStyle( piste ).columnGap ) || 0;
			return cartes[ 0 ].getBoundingClientRect().width + gap;
		}
		prec.addEventListener( 'click', function () { piste.scrollBy( { left: -pas(), behavior: 'smooth' } ); } );
		suiv.addEventListener( 'click', function () { piste.scrollBy( { left: pas(), behavior: 'smooth' } ); } );

		function maj() {
			prec.disabled = piste.scrollLeft <= 2;
			suiv.disabled = piste.scrollLeft + piste.clientWidth >= piste.scrollWidth - 2;
			// Dégradé à droite (CSS) : seulement quand il reste des services à voir
			rangee.classList.toggle( 'a-une-suite', ! suiv.disabled );
		}
		var attente;
		piste.addEventListener( 'scroll', function () {
			cancelAnimationFrame( attente );
			attente = requestAnimationFrame( maj );
		}, { passive: true } );
		window.addEventListener( 'resize', maj );
		maj();
	} );
}() );

/* Arc « Une clinique qui vous ressemble » du bloc .cta-arc : se dessine à l'arrivée à l'écran */
( function () {
	var blocs = document.querySelectorAll( '.cta-arc' );
	if ( ! blocs.length ) {
		return;
	}
	if ( ! ( 'IntersectionObserver' in window ) ) {
		blocs.forEach( function ( b ) { b.classList.add( 'is-visible' ); } );
		return;
	}
	var io = new IntersectionObserver( function ( entrees ) {
		entrees.forEach( function ( e ) {
			if ( e.isIntersecting ) {
				e.target.classList.add( 'is-visible' );
				io.unobserve( e.target );
			}
		} );
	}, { threshold: 0.3 } );
	blocs.forEach( function ( b ) { io.observe( b ); } );
}() );

/* ---------- Nous joindre : carte « Merci! » à la place du formulaire après l'envoi ---------- */
document.addEventListener( 'wpcf7mailsent', function ( e ) {
	var rangee = e.target.closest( '.bloc-formulaire' );
	var merci = rangee ? rangee.querySelector( '.carte-merci' ) : null;
	if ( ! merci ) {
		return;
	}
	rangee.classList.add( 'est-envoye' );
	merci.setAttribute( 'tabindex', '-1' );
	merci.focus( { preventScroll: true } );
	merci.scrollIntoView( { behavior: 'smooth', block: 'center' } );
} );

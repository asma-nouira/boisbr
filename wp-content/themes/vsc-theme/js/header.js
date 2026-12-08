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

	/* ---------- Sticky : état « défilé » (header compact + ombre) ---------- */
	var ticking = false;
	function updateScrolled() {
		header.classList.toggle( 'is-scrolled', window.scrollY > 10 );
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
			toggle.setAttribute( 'aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu' );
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
		btn.setAttribute( 'aria-label', 'Afficher le sous-menu ' + link.textContent.trim() );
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
	document.querySelectorAll( '.reveal' ).forEach( function ( el ) { io.observe( el ); } );
}() );
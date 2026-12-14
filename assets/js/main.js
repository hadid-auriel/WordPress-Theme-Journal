/**
 * JIS UIN Palopo — minimal vanilla JS. No dependencies, no heavy library.
 * Progressive enhancement only: every feature here degrades gracefully if
 * JS fails to load (nav links, forms and content all work without it).
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		initMobileMenu();
		initSearchToggle();
		initRevealOnScroll();
	} );

	function initMobileMenu() {
		var toggle = document.querySelector( '.jis-menu-toggle' );
		var nav = document.getElementById( 'jis-mobile-nav' );
		if ( ! toggle || ! nav ) {
			return;
		}
		toggle.addEventListener( 'click', function () {
			var isOpen = toggle.getAttribute( 'aria-expanded' ) === 'true';
			toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );
			if ( isOpen ) {
				nav.classList.remove( 'is-open' );
				nav.hidden = true;
			} else {
				nav.hidden = false;
				nav.classList.add( 'is-open' );
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
				nav.classList.remove( 'is-open' );
				nav.hidden = true;
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.focus();
			}
		} );
	}

	function initSearchToggle() {
		var toggle = document.querySelector( '.jis-search-toggle' );
		var panel = document.getElementById( 'jis-header-search' );
		if ( ! toggle || ! panel ) {
			return;
		}
		toggle.addEventListener( 'click', function () {
			var isOpen = toggle.getAttribute( 'aria-expanded' ) === 'true';
			toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );
			panel.hidden = isOpen;
			if ( ! isOpen ) {
				var input = panel.querySelector( 'input[type="search"]' );
				if ( input ) {
					input.focus();
				}
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && ! panel.hidden ) {
				panel.hidden = true;
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	function initRevealOnScroll() {
		var targets = document.querySelectorAll( '.jis-journal-card, .jis-pub-card, .jis-category-tile' );
		if ( ! targets.length ) {
			return;
		}
		if ( ! ( 'IntersectionObserver' in window ) ) {
			targets.forEach( function ( el ) {
				el.classList.add( 'is-visible' );
			} );
			return;
		}
		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -40px 0px', threshold: 0.05 } );

		targets.forEach( function ( el ) {
			el.classList.add( 'jis-reveal' );
			observer.observe( el );
		} );
	}
} )();

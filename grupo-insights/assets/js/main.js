/**
 * Grupo Insights - interações do front-end.
 * Vanilla JS, sem dependências.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		initMobileMenu();
		initSearchPanel();
		initLangSwitcher();
		initThemeToggle();
		initReadingProgress();
	} );

	function initMobileMenu() {
		var toggle = document.querySelector( '.menu-toggle' );
		var nav = document.getElementById( 'site-navigation' );
		if ( ! toggle || ! nav ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			document.body.style.overflow = isOpen ? 'hidden' : '';
		} );

		nav.querySelectorAll( 'a' ).forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				document.body.style.overflow = '';
			} );
		} );
	}

	function initSearchPanel() {
		var toggle = document.querySelector( '.search-toggle' );
		var panel = document.getElementById( 'header-search' );
		if ( ! toggle || ! panel ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = panel.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			if ( isOpen ) {
				var field = panel.querySelector( 'input[type="search"]' );
				if ( field ) {
					field.focus();
				}
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				panel.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	function initLangSwitcher() {
		var wrapper = document.querySelector( '.lang-switcher' );
		var toggle = wrapper && wrapper.querySelector( '.lang-switcher__toggle' );
		if ( ! wrapper || ! toggle ) {
			return;
		}

		var close = function () {
			wrapper.classList.remove( 'is-open' );
			toggle.setAttribute( 'aria-expanded', 'false' );
		};

		toggle.addEventListener( 'click', function ( event ) {
			event.stopPropagation();
			var isOpen = wrapper.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! wrapper.contains( event.target ) ) {
				close();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				close();
			}
		} );
	}

	function initThemeToggle() {
		var toggle = document.querySelector( '.theme-toggle' );
		var root = document.documentElement;
		if ( ! toggle ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var current = root.getAttribute( 'data-theme' );
			var isDark = 'dark' === current || ( ! current && window.matchMedia( '(prefers-color-scheme: dark)' ).matches );
			var next = isDark ? 'light' : 'dark';

			root.setAttribute( 'data-theme', next );
			try {
				localStorage.setItem( 'grupo-insights-theme', next );
			} catch ( e ) {
				/* localStorage indisponível: segue sem persistir a preferência */
			}
		} );
	}

	function initReadingProgress() {
		var bar = document.getElementById( 'reading-progress' );
		if ( ! bar || ! window.grupoInsights || ! window.grupoInsights.isSingle ) {
			return;
		}

		var article = document.querySelector( 'article.post' ) || document.querySelector( 'article' );
		if ( ! article ) {
			return;
		}

		var onScroll = function () {
			var rect = article.getBoundingClientRect();
			var articleHeight = rect.height - window.innerHeight;
			var scrolled = Math.min( Math.max( -rect.top, 0 ), Math.max( articleHeight, 1 ) );
			var percent = ( scrolled / Math.max( articleHeight, 1 ) ) * 100;
			bar.style.width = percent + '%';
		};

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll );
		onScroll();
	}
} )();

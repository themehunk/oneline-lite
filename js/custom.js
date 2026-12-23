/**
 * Oneline Lite front-end behaviour.
 *
 * Every feature checks that its library and markup exist, because the slider,
 * animation and parallax libraries are only loaded on pages that use them.
 */
( function( $ ) {
	'use strict';

	var DESKTOP_MIN = 1025;
	var reducedMotion = !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );
	var isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test( navigator.userAgent );
	var l10n = window.onelineLite || {};

	function isDesktop() {
		return window.matchMedia ? window.matchMedia( '(min-width: ' + DESKTOP_MIN + 'px)' ).matches : $( window ).width() >= DESKTOP_MIN;
	}

	/**
	 * Return the element a link points to on the current page, or null.
	 *
	 * @param {HTMLAnchorElement} link Link element.
	 * @return {?HTMLElement} Target element.
	 */
	function samePageTarget( link ) {
		var id;
		if ( ! link.hash || link.hash.length < 2 || link.host !== window.location.host || link.pathname !== window.location.pathname ) {
			return null;
		}
		try {
			id = decodeURIComponent( link.hash.slice( 1 ) );
		} catch ( e ) {
			id = link.hash.slice( 1 );
		}
		return document.getElementById( id );
	}

	function scrollToTarget( target ) {
		$( 'html, body' ).animate( { scrollTop: $( target ).offset().top }, reducedMotion ? 0 : 500 );
	}

	/* Drop-down menus. */
	function initDropdowns() {
		var $nav = $( '.navigation' );
		var submenus = 'ul.sub-menu, ul.children';
		var timer;

		$nav.on( 'mouseenter', 'li', function() {
			var $item = $( this );
			if ( ! isDesktop() ) {
				return;
			}
			clearTimeout( timer );
			timer = setTimeout( function() {
				$item.parentsUntil( $nav, 'li' ).addBack().children( submenus ).stop( true, true ).slideDown( 'fast' );
			}, 100 );
		} );

		$nav.on( 'mouseleave', 'li', function() {
			if ( ! isDesktop() ) {
				return;
			}
			clearTimeout( timer );
			$( this ).children( submenus ).stop( true, true ).hide();
		} );

		// Keyboard: open the submenus on the focused path and close all others.
		$nav.on( 'focusin', 'a', function() {
			var $path;
			if ( ! isDesktop() ) {
				return;
			}
			$path = $( this ).parentsUntil( $nav, 'li' );
			$nav.find( submenus ).not( $path.children( submenus ) ).hide();
			$path.children( submenus ).show();
		} );

		$nav.on( 'focusout', function( event ) {
			if ( isDesktop() && event.relatedTarget && ! $nav[ 0 ].contains( event.relatedTarget ) ) {
				$nav.find( submenus ).hide();
			}
		} );

		// Drop inline display values when crossing the breakpoint.
		var wasDesktop = isDesktop();
		$( window ).on( 'resize', function() {
			if ( wasDesktop !== isDesktop() ) {
				wasDesktop = ! wasDesktop;
				$nav.find( submenus ).css( 'display', '' );
				$nav.find( 'li' ).removeClass( 'active' ).children( '.toggle-caret' ).attr( 'aria-expanded', 'false' );
				closeMobileMenu();
			}
		} );
	}

	/* Expand/collapse buttons used by the mobile menu and vertical menu widgets. */
	function initSubmenuToggles() {
		var $menus = $( '.widget .menu-menu-1-container, .navigation .menu' ).addClass( 'toggle-menu' );

		$menus.find( 'ul.sub-menu, ul.children' ).addClass( 'toggle-submenu' ).parent().addClass( 'toggle-menu-item-parent' )
			.prepend( $( '<span class="toggle-caret" role="button" tabindex="0" aria-expanded="false"><i class="fa fa-plus" aria-hidden="true"></i></span>' ).attr( 'aria-label', l10n.expandMenu || 'Toggle submenu' ) );

		$( document ).on( 'click keydown', '.toggle-caret', function( event ) {
			var $item;
			if ( 'keydown' === event.type && 'Enter' !== event.key && ' ' !== event.key ) {
				return;
			}
			event.preventDefault();
			event.stopPropagation();
			$item = $( this ).parent().toggleClass( 'active' );
			$( this ).attr( 'aria-expanded', $item.hasClass( 'active' ) ? 'true' : 'false' );
			$item.children( '.toggle-submenu' ).stop( true, true ).slideToggle( 'fast' );
		} );
	}

	/* Off-canvas mobile menu. */
	function closeMobileMenu() {
		$( 'body' ).removeClass( 'mobile-menu-active' );
		$( '#pull' ).attr( 'aria-expanded', 'false' );
	}

	function initMobileMenu() {
		var $toggle = $( '.toggle-mobile-menu' );

		$toggle.on( 'click keydown', function( event ) {
			var open;
			if ( 'keydown' === event.type && ' ' !== event.key ) {
				return;
			}
			event.preventDefault();
			event.stopPropagation();
			open = $( 'body' ).toggleClass( 'mobile-menu-active' ).hasClass( 'mobile-menu-active' );
			$toggle.attr( 'aria-expanded', open ? 'true' : 'false' );
		} );

		$( document ).on( 'click', function( event ) {
			if ( ! $( event.target ).closest( '.toggle-caret' ).length ) {
				closeMobileMenu();
			}
		} );

		$( document ).on( 'keydown', function( event ) {
			if ( 'Escape' !== event.key ) {
				return;
			}
			if ( $( 'body' ).hasClass( 'mobile-menu-active' ) ) {
				closeMobileMenu();
				$toggle.trigger( 'focus' );
			}
			$( 'body' ).removeClass( 'mobile-above-menu-active mobile-bottom-menu-active' );
			if ( isDesktop() ) {
				$( '.navigation' ).find( 'ul.sub-menu, ul.children' ).hide();
			}
		} );

		// Close once keyboard focus leaves the open menu.
		$( '.mobile-menu-wrapper' ).on( 'focusout', function( event ) {
			if ( event.relatedTarget && ! this.contains( event.relatedTarget ) && ! $( event.relatedTarget ).is( $toggle ) ) {
				closeMobileMenu();
			}
		} );
	}

	/* One-page navigation: smooth scroll and active section on the front page. */
	function initOnePageNav() {
		var $nav = $( '.home nav.navigation' );
		var $links, $sections, ticking = false;

		if ( $nav.length ) {
			$links = $nav.find( 'a' );
			$sections = $( 'section[id], .wrap[id]' );
			$links.first().addClass( 'active' );

			$nav.on( 'click', 'a', function( event ) {
				var target = samePageTarget( this );
				closeMobileMenu();
				if ( target ) {
					event.preventDefault();
					scrollToTarget( target );
				}
			} );

			$( window ).on( 'scroll', function() {
				if ( ticking ) {
					return;
				}
				ticking = true;
				window.requestAnimationFrame( function() {
					var position = $( window ).scrollTop();
					ticking = false;
					$sections.each( function() {
						var id = this.id;
						var top = $( this ).offset().top - 150;
						var $match;
						if ( position < top || position > top + $( this ).outerHeight() ) {
							return;
						}
						$sections.removeClass( 'active' );
						$( this ).addClass( 'active' );
						$match = $links.filter( function() {
							return this.hash === '#' + id;
						} );
						if ( $match.length ) {
							$links.removeClass( 'active' );
							$match.addClass( 'active' );
						}
					} );
				} );
			} );
		}

		$( '.hero-scroll' ).on( 'click', 'a[href^="#"]', function( event ) {
			var target = samePageTarget( this );
			if ( target ) {
				event.preventDefault();
				scrollToTarget( target );
			}
		} );
	}

	/* Header shrink and back-to-top button. */
	function initScrollState() {
		var $header = $( '.header' );
		var $top = $( '#scroll' );

		function update() {
			var scrolled = $( window ).scrollTop();
			$header.toggleClass( 'smaller', scrolled >= 100 );
			if ( scrolled > 100 ) {
				$top.stop( true, true ).fadeIn();
			} else {
				$top.stop( true, true ).fadeOut();
			}
		}

		$( window ).on( 'scroll', update );
		if ( $( window ).scrollTop() > 0 ) {
			update();
		}

		$top.on( 'click', function( event ) {
			event.preventDefault();
			$( 'html, body' ).animate( { scrollTop: 0 }, reducedMotion ? 0 : 600 );
		} );
	}

	/* Slider, testimonials, scroll animation and parallax. */
	function initMedia() {
		var $slider = $( '.flexslider' );
		var $testimonials = $( '.bxslider' );

		if ( $slider.length && $.fn.flexslider ) {
			$slider.flexslider( {
				slideshow: ! reducedMotion,
				slideshowSpeed: parseInt( $( '#txt_slidespeed' ).val(), 10 ) || 3000,
				animationSpeed: 1000,
				prevText: l10n.previous || 'Previous',
				nextText: l10n.next || 'Next',
				pauseOnHover: true
			} );
		}

		if ( $testimonials.length && $.fn.bxSlider ) {
			$testimonials.bxSlider( {
				mode: 'fade',
				auto: ! reducedMotion,
				pause: parseInt( $( '#testimonial_slidespeed' ).val(), 10 ) || 4000,
				autoControls: true,
				adaptiveHeight: false
			} );
		}

		if ( window.WOW && ! reducedMotion ) {
			window.wow = new window.WOW( { animateClass: 'animated', offset: 100 } );
			window.wow.init();
		}

		$( 'body' ).removeClass( 'loading' ).addClass( 'loaded' );
		if ( window.skrollr && ! isMobileDevice && ! reducedMotion ) {
			window.skrollr.init();
		}
	}

	function hideLoader() {
		var $loader = $( '.overlayloader' ).css( 'pointer-events', 'none' ).fadeOut( 300 );
		// Browsers pause animation frames in background tabs, so do not rely on the fade alone.
		setTimeout( function() {
			$loader.stop( true ).hide();
		}, 400 );
	}

	$( function() {
		initSubmenuToggles();
		initDropdowns();
		initMobileMenu();
		initOnePageNav();
		initScrollState();
	} );

	if ( 'complete' === document.readyState ) {
		initMedia();
		hideLoader();
	} else {
		$( window ).on( 'load', function() {
			hideLoader();
			initMedia();
		} );
		// Do not hold the page behind the loader while slow third-party assets load.
		$( function() {
			setTimeout( hideLoader, 2000 );
		} );
	}
}( jQuery ) );

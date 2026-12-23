/**
 * Oneline Lite options page: tabs, plugin installation and home page setup.
 */
( function( $, admin ) {
	'use strict';

	var i18n = admin.i18n;

	/* Tabs. The open tab is kept in the URL hash, so a reload returns to it. */
	function openTab( $tab ) {
		$( '.tablinks' ).removeClass( 'active' ).attr( { 'aria-selected': 'false', tabindex: '-1' } );
		$tab.addClass( 'active' ).attr( { 'aria-selected': 'true', tabindex: '0' } );
		$( '.tabcontent' ).hide();
		$( '#' + $tab.attr( 'aria-controls' ) ).show();
	}

	function initTabs() {
		var $tabs = $( '.tablinks' );
		var $current = $tabs.filter( function() {
			return '#' + $( this ).attr( 'aria-controls' ) === window.location.hash;
		} );

		openTab( $current.length ? $current : $tabs.first() );

		$tabs.on( 'click', function() {
			openTab( $( this ) );
			window.history.replaceState( null, '', '#' + $( this ).attr( 'aria-controls' ) );
		} ).on( 'keydown', function( event ) {
			var step = { ArrowRight: 1, ArrowLeft: -1 }[ event.key ];
			if ( step ) {
				event.preventDefault();
				$tabs.eq( ( $tabs.index( this ) + step + $tabs.length ) % $tabs.length ).trigger( 'focus' ).trigger( 'click' );
			}
		} );
	}

	/* The demo import button works once the ThemeHunk Customizer plugin is active. */
	function enableImport() {
		if ( $( '.actbtn.disabled[data-slug="themehunk-customizer"]' ).length ) {
			$( '.importdemo' ).removeClass( 'disabled' ).addClass( 'ztabtn' ).attr( 'href', admin.oneClickDemo );
		}
	}

	function buttons( slug ) {
		return $( '.actbtn' ).filter( function() {
			return $( this ).data( 'slug' ) === slug;
		} );
	}

	function setBusy( $button, text ) {
		$button.addClass( 'updating-message' ).prop( 'disabled', true ).text( text );
	}

	function setFailed( $button, message ) {
		$button.removeClass( 'updating-message' ).prop( 'disabled', false ).text( i18n.failed );
		if ( message ) {
			$button.attr( 'title', message );
			window.wp.a11y.speak( message, 'assertive' );
		}
	}

	function activatePlugin( slug ) {
		var $button = buttons( slug );
		setBusy( $button, i18n.activating );
		$.post( admin.ajaxurl, {
			action: 'oneline_lite_activate_plugin',
			init: $button.data( 'init' ),
			nonce: admin.nonce
		} ).done( function( response ) {
			if ( ! response || ! response.success ) {
				setFailed( $button, response && response.data && response.data.message );
				return;
			}
			$button.removeClass( 'updating-message install-now activate-now button-primary' ).addClass( 'disabled' ).text( i18n.activated );
			enableImport();
		} ).fail( function() {
			setFailed( $button );
		} );
	}

	function installPlugin( event ) {
		var slug = $( this ).data( 'slug' );
		var updates = window.wp.updates;

		event.preventDefault();
		if ( updates.shouldRequestFilesystemCredentials && ! updates.ajaxLocked ) {
			updates.requestFilesystemCredentials( event );
		}
		setBusy( buttons( slug ), i18n.installing );
		updates.installPlugin( {
			slug: slug,
			success: function() {
				buttons( slug ).removeClass( 'install-now' ).addClass( 'activate-now' );
				activatePlugin( slug );
			},
			error: function( response ) {
				setFailed( buttons( slug ), response.errorMessage );
			}
		} );
	}

	function setupHomePage() {
		var $button = $( this );
		setBusy( $button, i18n.homeSetup );
		$.post( admin.ajaxurl, { action: 'oneline_lite_default_home', nonce: admin.nonce } ).done( function( response ) {
			if ( response && response.success ) {
				$button.removeClass( 'updating-message default-home' ).text( i18n.homeDone );
			} else {
				setFailed( $button, response && response.data && response.data.message );
			}
		} ).fail( function() {
			setFailed( $button );
		} );
	}

	$( function() {
		initTabs();
		enableImport();
		$( document ).on( 'click', '.default-home', setupHomePage );
		$( document ).on( 'click', '.actbtn.install-now', installPlugin );
		$( document ).on( 'click', '.actbtn.activate-now', function() {
			activatePlugin( $( this ).data( 'slug' ) );
		} );
	} );
}( jQuery, window.THAdmin ) );

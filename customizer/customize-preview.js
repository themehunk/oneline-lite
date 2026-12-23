/**
 * Live preview of the "Layout & Typography" options.
 *
 * Each option has a CSS template from PHP. One <style> element per option is
 * appended after the saved styles and holds the value being edited.
 */
( function( api, options ) {
	'use strict';

	Object.keys( options ).forEach( function( id ) {
		var option = options[ id ];
		var style = document.createElement( 'style' );
		style.id = 'preview-' + id;

		api( id, function( setting ) {
			setting.bind( function( value ) {
				if ( option.map ) {
					// An empty choice restores the theme default ("initial" clears the variable).
					value = option.map[ value ] || 'initial';
				} else if ( undefined !== option.min ) {
					value = '' === value || isNaN( value ) ? '' : Math.min( option.max, Math.max( option.min, parseInt( value, 10 ) ) );
				} else {
					value = value || 'initial';
				}
				if ( '' === value ) {
					// The saved value is part of the page styles, so a reset needs a reload.
					style.textContent = '';
					api.preview.send( 'refresh' );
					return;
				}
				style.textContent = option.css.split( '%s' ).join( value );
				document.head.appendChild( style );
			} );
		} );
	} );
}( wp.customize, window.onelineLiteOptions || {} ) );

;( function ( $ ) {
	$( window ).on( 'elementor:init', function () {
		elementor?.hooks.addAction(
			'panel/open_editor/widget/owl-carousel-elementor',
			function ( panel ) {
				// A short delay is needed because Elementor renders the select options
				// asynchronously after the panel open event fires.
				setTimeout( function () {
					panel.$el
						.find( '[data-setting="carousel_layout"] option' )
						.filter( function () {
							return $( this ).text().toLowerCase().includes( 'pro' );
						} )
						.prop( 'disabled', true );
				}, 300 );
			}
		);
	} )

} )( jQuery );
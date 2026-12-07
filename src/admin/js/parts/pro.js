;( function ( $ ) {
	$( window ).on( 'elementor:init', function () {
		elementor?.hooks.addAction(
			'panel/open_editor/widget/owl-carousel-elementor',
			function ( panel ) {
				// A short delay is needed because Elementor renders the select options
				// asynchronously after the panel open event fires.
				// setTimeout( function () {
					const DISABLED_KEYWORDS = [ 'pro only', 'coming soon' ];
					panel.$el
						.find( '.js_may_contain_disabled_options option' )
						.filter( function () {
							// const value = this.value;
							// return value.endsWith( '__pro' ) || value.endsWith( '__coming' );
							const text = this.textContent.toLowerCase();
							return DISABLED_KEYWORDS.some( ( keyword ) => text.includes( keyword ) ) ; // Todo: improve
						} )
						.prop( 'disabled', true );
				// }, 300 );
			}
		);
	} )

} )( jQuery );

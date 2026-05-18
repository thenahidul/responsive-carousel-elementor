;( function ( $ ) {
	/**
	 * Owl Carousel Handler
	 *
	 * @param {jQuery} $scope Widget wrapper element.
	 */
	const WidgetOwlCarouselHandler = ( $scope ) => {
		const $carouselContainer = $scope.find( '.js-rce-carousel-container' );
		const $carousel          = $carouselContainer.find( '.js-rce-carousel' );

		if ( ! $carousel.length ) {
			return;
		}

		const options = $carousel.data( 'options' ) || {};

		const {
			rtl,
			items_count,
			items_count_tablet,
			items_count_mobile,
			items_slideby = 1,
			items_slideby_tablet,
			items_slideby_mobile,
			margin,
			lazyLoad,
			auto_height,
			autoplay,
			autoplay_timeout,
			autoplay_hover_pause,
			mouse_drag,
			touch_drag,
			rewind,
			smart_speed,
			animate_in,
			animate_out,
			nav_mobile,
			dots_mobile,
			loop_mobile,
			margin_mobile,
			nav_tablet,
			dots_tablet,
			loop_tablet,
			margin_tablet,
			nav,
			dots,
			loop,
		} = options;

		const isYes = ( val ) => val === 'yes';

		$carousel.owlCarousel( {
			rtl: isYes( rtl ),
			margin: margin ?? 0,
			lazyLoad: !! lazyLoad,
			autoHeight: !! auto_height,
			autoplay: !! autoplay,
			autoplayTimeout: autoplay_timeout ?? 5000,
			autoplayHoverPause: !! autoplay_hover_pause,
			mouseDrag: !! mouse_drag,
			touchDrag: !! touch_drag,
			rewind: !! rewind,
			smartSpeed: smart_speed ?? 250,
			slideTransition: 'ease',
			animateIn: animate_in || false,
			animateOut: animate_out || false,
			navText: [
				'<i class="eicon-chevron-left" aria-hidden="true"></i>',
				'<i class="eicon-chevron-right" aria-hidden="true"></i>',
			],
			responsiveClass: true,
			responsive: {
				0: {
					items: items_count_mobile ?? 1,
					slideBy: items_slideby_mobile ?? items_slideby,
					margin: margin_mobile ?? margin ?? 0,
					nav: !! nav_mobile,
					dots: dots_mobile === null || isYes( dots_mobile ),
					loop: !! loop_mobile,
				},
				768: {
					items: items_count_tablet ?? 2,
					slideBy: items_slideby_tablet ?? items_slideby,
					margin: margin_tablet ?? margin ?? 0,
					nav: !! nav_tablet,
					dots: dots_tablet === null || isYes( dots_tablet ),
					loop: !! loop_tablet,
				},
				1024: {
					items: items_count ?? 3,
					slideBy: items_slideby,
					margin: margin ?? 0,
					nav: !! nav,
					dots: !! dots,
					loop: !! loop,
				},
			},
		} );

		// Scope-safe clickable fix.
		$scope
			.find( '.js-elementor-not-clickable' )
			.parent( '.owl-thumb' )
			.addClass( 'js-elementor-not-clickable' );
	};

	// Run under Elementor frontend.
	$( window ).on( 'elementor/frontend/init', () => {
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/owl-carousel-elementor.default',
			WidgetOwlCarouselHandler
		);
	} );

} )( jQuery );
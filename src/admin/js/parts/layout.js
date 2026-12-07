;( function ( $ ) {
	$( window ).on( 'elementor:init', function () {
		if ( typeof elementor === 'undefined' ) {
			return;
		}

		elementor?.hooks.addAction(
			'panel/open_editor/widget/owl-carousel-elementor',
			function ( panel, model, view ) {
				const $panelEl = panel.$el;
				const $viewEl  = view.$el;

				if ( ! $panelEl.length ) {
					return;
				}

				// Hide repeater fields based on the current layout when the panel first loads.
				hideRepeaterFieldsByLayout( $panelEl );

				// Handle live input changes for textarea, input, and select fields.
				$panelEl.on(
					'input change',
					'textarea, input, select',
					function ( e ) {
						handleFieldChange( $( this ), $panelEl, $viewEl, e );
					}
				);

				// Elementor re-renders panel/repeater fields when switching between tabs
				// (e.g. Style, Advanced), so we need to re-apply visibility on every click.
				$panelEl.on( 'click', function () {
					hideRepeaterFieldsByLayout( $panelEl );
				} );
			}
		);
	} );

	/**
	 * Handles any input or change event fired inside the panel.
	 * Routes to the appropriate handler based on the changed field.
	 *
	 * @param {jQuery} $field    The field that triggered the event.
	 * @param {jQuery} $panelEl  The panel root element.
	 * @param {jQuery} $viewEl   The widget preview element.
	 * @param {Event}  event     The original DOM event.
	 */
	function handleFieldChange( $field, $panelEl, $viewEl, event ) {
		const dataSetting = $field.attr( 'data-setting' );
		const val         = $field.val();

		if ( $field.is( 'select' ) ) {
			if ( dataSetting === 'carousel_layout' ) {
				if ( event.type === 'change' ) {
					hideRepeaterFieldsByLayout( $panelEl );
				}
				syncLayoutDependentSettings( $panelEl, val );
			}
		}

		if ( $field.closest( '.js_repeater_single' ).length ) {
			updateCarouselItemPreview( $field, $viewEl, dataSetting, val, event );
		}
	}

	/**
	 * Shows or hides repeater row fields depending on the currently selected layout.
	 * Uses CSS display (not Elementor's hidden class) because Elementor removes
	 * 'elementor-hidden-control' when another field in the same repeater is focused.
	 *
	 * @param {jQuery} $panel The panel root element.
	 */
	function hideRepeaterFieldsByLayout( $panel ) {
		const $repeater    = $panel.find( '.js_items_list_repeater' );
		const currentLayout = findByDataSetting( $panel, 'carousel_layout' ).val();

		$repeater.find( '.js_repeater_single' ).each( function () {
			const $row       = $( this );
			const shouldHide = $row.hasClass( `js_hide_on_layout_${ currentLayout }` );
			$row.css( 'display', shouldHide ? 'none' : 'block' );
		} );
	}

	/**
	 * Updates the live preview for a single carousel item when its repeater field changes.
	 *
	 * @param {jQuery} $field          The changed repeater field.
	 * @param {jQuery} $viewEl         The widget preview element.
	 * @param {string} currentSetting  The data-setting attribute value.
	 * @param {string} currentVal      The new field value.
	 * @param {Event}  event           The original DOM event.
	 */
	function updateCarouselItemPreview( $field, $viewEl, currentSetting, currentVal, event ) {
		// Each repeater item has a unique hidden _id field — use it to target the right preview element.
		const repeaterItemId  = $field
			.closest( '.elementor-repeater-row-controls' )
			.find( '.elementor-control-_id input' )
			.val();

		const $currentViewItem = $viewEl.find( `.carousel-item-${ repeaterItemId }` );

		if ( currentSetting !== 'url' ) {
			findByDataSetting( $currentViewItem, currentSetting ).html( currentVal );
		}

		// For URL fields, Elementor only fires 'change' (on blur), not 'input'.
		// Re-trigger 'input' so any live-preview listeners are notified.
		if ( event.type === 'change' && currentSetting === 'url' ) {
			$field.trigger( 'input' );
		}
	}

	/**
	 * Syncs the thumbnail size setting to a sensible default for the selected layout.
	 * Only triggers a 'change' event when the value actually needs to update,
	 * to avoid unnecessary re-renders.
	 *
	 * @param {jQuery} $panel      The panel root element.
	 * @param {string} layoutVal   The newly selected layout value.
	 */
	function syncLayoutDependentSettings( $panel, layoutVal ) {
		const $imgSize = findByDataSetting( $panel, 'carousel_thumbnail_size' );

		const layoutSizeMap = {
			testimonial: 'owl_elementor_testimonial',
			team:        'owl_elementor_team',
		};

		const targetSize = layoutSizeMap[ layoutVal ] || 'owl_elementor_thumbnail';

		// Bail early if the value is already correct to avoid a redundant change event.
		if ( $imgSize.val() === targetSize ) {
			return;
		}

		$imgSize.val( targetSize ).trigger( 'change' );
	}

	/**
	 * Finds a child element by its data-setting (or any data-*) attribute value.
	 * Returns an empty jQuery object instead of null/undefined when nothing matches,
	 * so callers can safely chain jQuery methods without null checks.
	 *
	 * @param  {jQuery|Element} $context  The element to search within.
	 * @param  {string}         val       The attribute value to match.
	 * @param  {string}         attr      The data-* attribute name (default: 'setting').
	 * @return {jQuery}
	 */
	function findByDataSetting( $context, val, attr = 'setting' ) {
		const selector = `[data-${ attr }="${ val }"]`;
		const $result  = $( $context ).find( selector );
		return $result.length ? $result : $();
	}
} )( jQuery );

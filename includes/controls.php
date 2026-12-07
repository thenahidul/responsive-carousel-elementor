<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Existing function prefix is intentionally retained.

defined( 'ABSPATH' ) || exit;

use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

/**
 * Wrapper for generating various kinds of Elementor control
 *
 * @param        $widget
 * @param        $field
 * @param        $label
 * @param        $selector
 * @param array  $options
 * @param string $tab
 */
function rce_common_controls_section( $widget, $field, $label, $selector, $options = array(), $tab = '' ) {
	$defaults = array(
		'hide'                    => true,
		'hide_default'            => '',
		'align'                   => false,
		'align_default'           => '',
		'tag'                     => true,
		'default_tag'             => 'div',
		'color'                   => true,
		'hover_color'             => false,
		'background'              => false,
		'hover_background'        => false,
		// 'background_type'    => array( 'classic', 'gradient', 'video' ),
		// 'background_exclude' => array(),
		'gap'                     => false,
		'font_size'               => false,
		'margin'                  => true,
		'margin_default'          => array(),
		'padding'                 => false,
		'padding_default'         => array(),
		'typography'              => true,
		'border'                  => false,
		'border_default'          => array(),
		'box_shadow'              => false,
		'box_shadow_default'      => array(),
		'border_radius'           => false,
		'border_radius_default'   => array(),
		'icon'                    => false,
		'size'                    => false,
		'unit_default'            => 'px',
		'width_default'           => null,
		'height_default'          => null,
		'hover_animation'         => false,
		'hover_animation_default' => '',
		'condition'               => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$field_prefix = rce_get_field_prefix( $widget );
	$condition    = $options['condition'];

	$tab_section = ( $tab === 'tab' ) ? Controls_Manager::TAB_CONTENT : Controls_Manager::TAB_STYLE;

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->start_controls_section(
		$field_prefix . 'style_' . $field,
		array(
			'label'     => esc_html( $label ),
			'tab'       => $tab_section,
			'condition' => $condition,
		)
	);

	/* -------------------------
	 * Hide
	 * ------------------------- */
	if ( $options['hide'] ) {
		$_label = rce_array_get( $options, 'hide_label', esc_html__( 'Hide', 'responsive-owl-carousel-elementor' ) );

		rce_switcher_control(
			$widget,
			$field . '_hide',
			$_label,
			array(
				'default'   => $options['hide_default'],
				'condition' => $options['show_hide_button'] ?? '',
			)
		);
	}

	/* -------------------------
	 * Icon
	 * ------------------------- */
	if ( $options['icon'] ) {
		$_label = rce_array_get( $options, 'icon_label', esc_html__( 'Icon', 'responsive-owl-carousel-elementor' ) );

		rce_icons_control( $widget, $field, $_label, $options, $selector );
	}

	/* -------------------------
	 * HTML Tag
	 * ------------------------- */
	if ( $options['tag'] ) {
		$_label = rce_array_get( $options, 'tag_label', esc_html__( 'HTML Tag', 'responsive-owl-carousel-elementor' ) );

		rce_select_control(
			$widget,
			$field . '_tag',
			$_label,
			array(
				'options' => rce_get_allowed_html_tags(),
				'default' => $options['default_tag'],
			)
		);
	}

	/* -------------------------
	 * Background
	 * ------------------------- */
	if ( $options['background'] ) {
		$bg_label = rce_array_get( $options, 'background_label', esc_html__( 'Background', 'responsive-owl-carousel-elementor' ) );

		rce_background_control(
			$widget,
			$field . '_background',
			array(
				'selector'  => $selector,
				'condition' => $condition,
				'fields_options'   => array(
					'background' => array(
						'label' => $bg_label,
					),
					'color' => array(
						'label' => '',
					),
				)
			)
		);
	}

	if ( $options['hover_background'] ) {
		$bg_label = rce_array_get( $options, 'hover_background_label', esc_html__( 'Background hover', 'responsive-owl-carousel-elementor' ) );

		rce_background_control(
			$widget,
			$field . '_hover_background',
			array(
				'hover'        => true,
				'selector'      => $selector,
				'condition'     => $condition,
				'fields_options' => array(
					'background' => array(
						'label' => $bg_label,
					),
					'color' => array(
						'label' => '',
					),
				)
			)
		);
	}

	/* -------------------------
	 * Color
	 * ------------------------- */
	if ( $options['color'] ) {
		$_label = rce_array_get( $options, 'color_label', esc_html__( 'Color', 'responsive-owl-carousel-elementor' ) );

		rce_color_control( $widget, $field . '_color', $_label, $selector );
	}

	if ( $options['hover_color'] ) {
		$_label = rce_array_get( $options, 'hover_color_label', esc_html__( 'Color hover', 'responsive-owl-carousel-elementor' ) );

		rce_color_control( $widget, $field . '_hover_color', $_label, $selector, true );
	}

	/* -------------------------
	 * Typography
	 * ------------------------- */
	if ( $options['typography'] ) {
		$_label = rce_array_get( $options, 'typography_label', esc_html__( 'Typography', 'responsive-owl-carousel-elementor' ) );

		rce_typography_control(
			$widget,
			$field . '_typography',
			$_label,
			array(
				'selector' => $selector,
			)
		);
	}

	/* -------------------------
	 * Gap
	 * ------------------------- */
	if ( $options['gap'] ) {
		$_label = rce_array_get( $options, 'gap_label', esc_html__( 'Gap', 'responsive-owl-carousel-elementor' ) );

		rce_slider_control(
			$widget,
			$field . '_gap',
			$_label,
			array(
				'responsive'     => true,
				'property'       => 'no-selector',
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'max' => 100 ) ),
				'default'        => array( 'size' => $options['gap'] ),
				'tablet_default' => array( 'size' => 10 ),
				'mobile_default' => array( 'size' => 0 ),
			)
		);
	}

	/* -------------------------
	* Font Size
	* ------------------------- */
	if ( $options['font_size'] ) {
		$_label = rce_array_get( $options, 'font_size_label', esc_html__( 'Size', 'responsive-owl-carousel-elementor' ) );

		rce_slider_control(
			$widget,
			$field . '_font_size',
			$_label,
			array(
				'property' => 'font-size',
				'selector' => $selector,
			)
		);
	}

	/* -------------------------
	* Align
	* ------------------------- */
	if ( $options['align'] ) {
		$_label = rce_array_get( $options, 'align_label', esc_html__( 'Align', 'responsive-owl-carousel-elementor' ) );

		rce_choose_control(
			$widget,
			$field . '_align',
			$_label,
			array(
				'selector' => $selector,
				'default'  => $options['align_default'],
			)
		);
	}

	/* -------------------------
	 * Margin
	 * ------------------------- */
	if ( $options['margin'] ) {
		$_label = rce_array_get( $options, 'margin_label', esc_html__( 'Margin', 'responsive-owl-carousel-elementor' ) );

		rce_dimension_control(
			$widget,
			$field . '_margin',
			$_label,
			array(
				'selector' => $selector,
				'default'  => $options['margin_default'],
			)
		);
	}

	/* -------------------------
	 * Padding
	 * ------------------------- */
	if ( $options['padding'] ) {
		$_label = rce_array_get( $options, 'padding_label', esc_html__( 'Padding', 'responsive-owl-carousel-elementor' ) );

		rce_dimension_control(
			$widget,
			$field . '_padding',
			$_label,
			array(
				'type'     => 'padding',
				'selector' => $selector,
				'default'  => $options['padding_default'],
			)
		);
	}

	/* -------------------------
	* Size
	* ------------------------- */
	if ( $options['size'] ) {
		// Width
		$_label = rce_array_get( $options, 'width_label', esc_html__( 'Width', 'responsive-owl-carousel-elementor' ) );

		rce_slider_control(
			$widget,
			$field . '_width',
			$_label,
			array(
				'default'  => array(
					'unit' => $options['unit_default'],
					'size' => $options['width_default'],
				),
				'selector' => $selector,
			)
		);

		// Height
		$_label = rce_array_get( $options, 'height_label', esc_html__( 'Height', 'responsive-owl-carousel-elementor' ) );

		rce_slider_control(
			$widget,
			$field . '_height',
			$_label,
			array(
				'property'    => 'height',
				// 'size_units'  => array( 'px' ),
				'default'     => array(
					'unit' => $options['unit_default'],
					'size' => $options['height_default'],
				),
				'selector'    => $selector,
			)
		);
	}

	/* -------------------------
	 * Border
	 * ------------------------- */
	if ( $options['border'] ) {
		$_label = rce_array_get( $options, 'border_label', esc_html__( 'Border', 'responsive-owl-carousel-elementor' ) );

		rce_border_control(
			$widget,
			$field . '_border',
			$_label,
			array(
				'default'  => $options['border_default'],
				'selector' => $selector,
			)
		);
	}

	/* -------------------------
	 * Box Shadow
	 * ------------------------- */
	if ( $options['box_shadow'] ) {
		$_label = rce_array_get( $options, 'box_shadow_label', esc_html__( 'Box Shadow', 'responsive-owl-carousel-elementor' ) );

		rce_box_shadow_control(
			$widget,
			$field . '_box_shadow',
			$_label,
			array(
				'default'  => $options['box_shadow_default'],
				'selector' => $selector,
			)
		);
	}

	/* -------------------------
	 * Border Radius
	 * ------------------------- */
	if ( $options['border_radius'] ) {
		$_label = rce_array_get( $options, 'border_radius_label', esc_html__( 'Border Radius', 'responsive-owl-carousel-elementor' ) );

		rce_dimension_control(
			$widget,
			$field . '_border_radius',
			$_label,
			array(
				'type'     => 'border-radius',
				'selector' => $selector,
				'default'  => $options['border_radius_default'],
			)
		);
	}

	/* -------------------------
	 * Hover Animation
	 * ------------------------- */
	if ( $options['hover_animation'] ) {
		$_label = rce_array_get( $options, 'hover_animation_label', esc_html__( 'Hover Animation', 'responsive-owl-carousel-elementor' ) );

		rce_animation_control(
			$widget,
			$field . '_hover_animation',
			$_label,
			array(
				'default' => $options['hover_animation_default'],
			)
		);
	}

	$widget->end_controls_section();
}

/**
 * Get elementor background control
 *
 * @param       $widget
 * @param       $field
 * @param array $options
 */
function rce_background_control( $widget, $field, $options = array() ) {
	$defaults = array(
		'hover'              => false,
		'background_type'    => array( 'classic' ),
		'background_exclude' => array( 'image' ),
		'selector'           => '',
		'condition'          => '',
		'description'        => '',
		'fields_options'      => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$hover              = (bool) $options['hover'];
	$background_type    = $options['background_type'];
	$background_exclude = $options['background_exclude'];
	$selector           = $options['selector'];
	$condition          = $options['condition'];
	$fields_options      = $options['fields_options'];

	if ( $selector ) {
		$selector = '{{WRAPPER}} ' . $selector;
	}

	if ( $hover ) {
		$selector .= ':hover, {{WRAPPER}} ' . $options['selector'] . ':focus';
		// $selector .= ':hover, ' . $selector . ':focus';
	}

	$field_prefix = rce_get_field_prefix( $widget );

	$args = array(
		'name'          => $field_prefix . $field,
		'exclude'       => $background_exclude, // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Elementor uses this argument to exclude background control types, not database query results.
		'types'         => $background_type,
		'selector'      => $selector,
		'condition'     => $condition,
		'fields_options' => $fields_options
	);

	$widget->add_group_control(
		Group_Control_Background::get_type(),
		$args
	);
}

/**
 * Get elementor text control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_text_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'type'        => 'text',
		'input_type'  => 'text',
		'description' => '',
		'show_label'  => true,
		'label_block' => true,
		'default'     => '',
		'placeholder' => '',
		'classes'     => '',
		'selectors'   => array(),
		'condition'   => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$type        = $options['type'];
	$input_type  = $options['input_type'];
	$default     = $options['default'];
	$show_label  = $options['show_label'];
	$label_block = $options['label_block'];
	$placeholder = $options['placeholder'];
	$classes     = $options['classes'];
	$selectors   = $options['selectors'];
	$condition   = $options['condition'];
	$description = $options['description'];

	$type_map = array(
		'text'     => Controls_Manager::TEXT,
		'textarea' => Controls_Manager::TEXTAREA,
		'wysiwyg'  => Controls_Manager::WYSIWYG,
	);

	$args = array(
		'label'       => esc_html( $label ),
		'type'        => $type_map[ $type ] ?? Controls_Manager::TEXT,
		'default'     => $default,
		'description' => $description,
		'show_label'  => $show_label,
		'label_block' => $label_block,
		'placeholder' => esc_attr( $placeholder ),
		'classes'     => $classes,
		'selectors'   => $selectors,
		'condition'   => $condition,
	);

	if ( $type == 'text' ) {
		$args['input_type'] = $input_type;
	}

	$field_prefix = rce_get_field_prefix( $widget );
	
	$widget->add_control(
		$field_prefix . $field,
		$args
	);
}

/**
 * Get elementor image control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_image_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'description' => '',
		'classes'     => '',
		'condition'   => array(),
		'default'     => array(
			'url' => Utils::get_placeholder_image_src(),
		),
	);

	$options = wp_parse_args( $options, $defaults );

	$description = $options['description'];
	$classes     = $options['classes'];
	$condition   = $options['condition'];
	$default     = $options['default'];

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_control(
		$field_prefix . $field,
		array(
			'label'       => esc_html( $label ),
			'description' => esc_html( $description ),
			'type'        => Controls_Manager::MEDIA,
			'classes'     => $classes,
			'condition'   => $condition,
			'default'     => $default,
		)
	);
}

/**
 * Get elementor dimension control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_dimension_control( $widget, $field, $label, $options = [] ) {
	$defaults = array(
		'type'               => 'margin',
		'responsive'         => true,
		'description'        => '',
		'size_units'         => array( 'px', '%', 'em' ),
		'default'            => array(
			'top'      => '',
			'right'    => '',
			'bottom'   => '',
			'left'     => '',
			'isLinked' => true,
		),
		'allowed_dimensions' => 'all',
		'classes'            => '',
		'selector'           => '',
		'condition'          => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$type               = $options['type'];
	$responsive         = (bool) $options['responsive'];
	$description        = $options['description'];
	$size_units         = (array) $options['size_units'];
	$default            = (array) $options['default'];
	$allowed_dimensions = $options['allowed_dimensions'];
	$classes            = $options['classes'];
	$selector           = $options['selector'];
	$condition          = $options['condition'];

	$args = array(
		'label'              => esc_html( $label ),
		'description'        => esc_html( $description ),
		'type'               => Controls_Manager::DIMENSIONS,
		'size_units'         => $size_units,
		'allowed_dimensions' => $allowed_dimensions,
		'default'            => $default,
		'classes'            => $classes,
		'condition'          => $condition,
	);

	if ( ! empty( $selector ) ) {
		$args['selectors'] = array(
			'{{WRAPPER}} ' . $selector => $type . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		);
	}

	$field_prefix = rce_get_field_prefix( $widget );

	if ( $responsive ) {
		$widget->add_responsive_control(
			$field_prefix . $field,
			$args
		);
	} else {
		$widget->add_control(
			$field_prefix . $field,
			$args
		);
	}
}

/**
 * Get elementor switcher control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_switcher_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'responsive'     => false,
		'description'    => '',
		'label_on'       => 'Yes',
		'label_off'      => 'No',
		'return_value'   => 'yes',
		'default'        => 'yes',
		'tablet_default' => '',
		'mobile_default' => '',
		'condition'      => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$responsive     = $options['responsive'];
	$description    = $options['description'];
	$label_on       = $options['label_on'];
	$label_off      = $options['label_off'];
	$return_value   = $options['return_value'];
	$default        = $options['default'];
	$tablet_default = $options['tablet_default'];
	$mobile_default = $options['mobile_default'];
	$condition      = $options['condition'];

	$args = array(
		'label'        => esc_html( $label ),
		'description'  => wp_kses_post( $description ),
		'type'         => Controls_Manager::SWITCHER,
		'label_on'     => esc_html( $label_on ),
		'label_off'    => esc_html( $label_off ),
		'return_value' => $return_value,
		'default'      => $default,
		'condition'    => $condition,
	);

	$field_prefix = rce_get_field_prefix( $widget );


	if ( $responsive ) {
		if ( ! empty( $tablet_default ) ) {
			$args['tablet_default'] = $tablet_default;
		}

		if ( ! empty( $mobile_default )  ) {
			$args['mobile_default'] = $mobile_default;
		}

		$widget->add_responsive_control(
			$field_prefix . $field,
			$args
		);
	} else {
		$widget->add_control(
			$field_prefix . $field,
			$args
		);
	}
}

/**
 * Get elementor number control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_number_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'responsive'     => false,
		'description'    => '',
		'min'            => 1,
		'max'            => null,
		'step'           => 1,
		'default'        => null,
		'tablet_default' => '',
		'mobile_default' => '',
		'condition'      => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$responsive     = $options['responsive'];
	$description    = $options['description'];
	$min            = $options['min'];
	$max            = $options['max'];
	$step           = $options['step'];
	$default        = $options['default'];
	$tablet_default = $options['tablet_default'];
	$mobile_default = $options['mobile_default'];
	$condition      = $options['condition'];

	$args = array(
		'label'       => esc_html( $label ),
		'description' => esc_html( $description ),
		'type'        => Controls_Manager::NUMBER,
		'min'         => $min,
		'max'         => $max,
		'step'        => $step,
		'default'     => $default,
		'condition'   => $condition,
	);

	$field_prefix = rce_get_field_prefix( $widget );

	if ( $responsive ) {
		if ( ! empty( $tablet_default ) ) {
			$args['tablet_default'] = $tablet_default;
		}

		if ( empty( $mobile_default ) ) {
			$args['mobile_default'] = $mobile_default;
		}

		$widget->add_responsive_control(
			$field_prefix . $field,
			$args
		);
	} else {
		$widget->add_control(
			$field_prefix . $field,
			$args
		);
	}
}

/**
 * Get elementor color control
 *
 * @param      $widget
 * @param      $field
 * @param      $label
 * @param      $selector
 * @param bool $hover
 */
function rce_color_control( $widget, $field, $label, $selector, $hover = false ) {
	if ( $hover ) {
		$selector .= ':hover';
	}

	$field_prefix = rce_get_field_prefix( $widget );

	// Detect svg selector safely
	$is_svg   = ( false !== strpos( $selector, 'svg' ) );
	$property = $is_svg ? 'fill' : 'color';

	$widget->add_control(
		$field_prefix . $field,
		array(
			'label'     => esc_html( $label ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} ' . $selector => $property . ': {{VALUE}};',
			)
		)
	);
}

/**
 * Elementor Typography control
 *
 * @param $widget
 * @param $field
 * @param $label
 * @param $options
 *
 * @return void
 */
function rce_typography_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'selector'  => '',
		'condition' => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$selector  = $options['selector'];
	$condition = $options['condition'];

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_group_control(
		Group_Control_Typography::get_type(),
		array(
			'name'      => $field_prefix . $field,
			'label'     => esc_html( $label ),
			'selector'  => '{{WRAPPER}} ' . $selector,
			'condition' => $condition,
		)
	);
}

/**
 * Elementor Border control
 *
 * @param $widget
 * @param $field
 * @param $label
 * @param $options
 *
 * @return void
 */
function rce_border_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'hover'     => false,
		'selector'  => '',
		'condition' => '',
		'default'   => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$hover     = (bool) $options['hover'];
	$selector  = $options['selector'];
	$condition = $options['condition'];
	$default   = $options['default'];

	if ( $hover ) {
		$selector = sprintf(
			'{{WRAPPER}} %1$s:hover, {{WRAPPER}} %1$s:focus',
			$selector
		);
	} else {
		$selector = '{{WRAPPER}} ' . $selector;
	}

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_group_control(
		Group_Control_Border::get_type(),
		array(
			'name'           => $field_prefix . $field,
			'label'          => esc_html( $label ),
			'selector'       => $selector,
			'condition'      => $condition,
			'fields_options'  => $default,
		)
	);
}

/**
 * Elementor Box Shadow control
 *
 * @param $widget
 * @param $field
 * @param $label
 * @param $options
 *
 * @return void
 */
function rce_box_shadow_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'hover'         => false,
		'selector'      => '',
		'condition'     => '',
		'fields_options' => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$hover         = (bool) $options['hover'];
	$selector      = $options['selector'];
	$condition     = $options['condition'];
	$fields_options = $options['fields_options'];

	if ( $hover ) {
		$selector = sprintf(
			'{{WRAPPER}} %1$s:hover, {{WRAPPER}} %1$s:focus',
			$selector
		);
	} else {
		$selector = '{{WRAPPER}} ' . $selector;
	}

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_group_control(
		Group_Control_Box_Shadow::get_type(),
		array(
			'name'           => $field_prefix . $field,
			'label'          => esc_html( $label ),
			'selector'       => $selector,
			'condition'      => $condition,
			'fields_options'  => $fields_options,
		)
	);
}

/**
 * Get elementor slider control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_slider_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'responsive'     => false,
		'description'    => '',
		'property'       => 'width',
		'size_units'     => array( 'px', '%' ),
		'range'          => array(
			'px' => array(
				'min'  => 0,
				'max'  => 1920,
				'step' => 1,
			),
			'%'  => array(
				'min' => 0,
				'max' => 100,
			),
		),
		'default'        => array(
			'unit' => 'px',
			'size' => '',
		),
		'classes'        => '',
		'selector'       => '',
		'tablet_default' => '',
		'mobile_default' => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$responsive     = $options['responsive'];
	$description    = $options['description'];
	$property       = $options['property'];
	$size_units     = $options['size_units'];
	$range          = $options['range'];
	$default        = $options['default'];
	$classes        = $options['classes'];
	$selector       = $options['selector'];
	$tablet_default = $options['tablet_default'];
	$mobile_default = $options['mobile_default'];

	$args = array(
		'label'       => esc_html( $label ),
		'description' => esc_html( $description ),
		'type'        => Controls_Manager::SLIDER,
		'size_units'  => $size_units,
		'range'       => $range,
		'default'     => $default,
		'classes'     => $classes,
	);

	// Map allowed properties to CSS output.
	$allowed_properties = array(
		'width'         => 'width',
		'height'        => 'height',
		'font-size'     => 'font-size',
		'border-radius' => 'border-radius',
	);

	if ( isset( $allowed_properties[ $property ] ) && ! empty( $selector ) ) {
		$args['selectors'] = array(
			'{{WRAPPER}} ' . $selector => sprintf(
				'%s: {{SIZE}}{{UNIT}};',
				$allowed_properties[ $property ]
			),
		);
	}

	if ( $property == 'no-selector' ) {
		unset( $args['selectors'] );
	}

	if ( ! empty( $tablet_default ) ) {
		$args['tablet_default'] = $tablet_default;
	}

	if ( ! empty( $mobile_default ) ) {
		$args['mobile_default'] = $mobile_default;
	}

	$field_prefix = rce_get_field_prefix( $widget );

	if ( $responsive ) {
		$widget->add_responsive_control( $field_prefix . $field, $args );
	} else {
		$widget->add_control( $field_prefix . $field, $args );
	}
}

/**
 * Choose control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_choose_control( $widget, $field, $label, $options = [] ) {
	$defaults = array(
		'description' => '',
		'options'     => array(
			'left'   => array(
				'title' => esc_html__( 'Left', 'responsive-owl-carousel-elementor' ),
				'icon'  => 'fa fa-align-left',
			),
			'center' => array(
				'title' => esc_html__( 'Center', 'responsive-owl-carousel-elementor' ),
				'icon'  => 'fa fa-align-center',
			),
			'right'  => array(
				'title' => esc_html__( 'Right', 'responsive-owl-carousel-elementor' ),
				'icon'  => 'fa fa-align-right',
			),
		),
		'default'     => '',
		'toggle'      => true,
		'classes'     => '',
		'selector'    => '',
		'condition'   => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$description   = $options['description'];
	$field_options = $options['options'];
	$default       = $options['default'];
	$toggle        = (bool) $options['toggle'];
	$classes       = $options['classes'];
	$selector      = $options['selector'];
	$condition     = $options['condition'];

	$args = array(
		'label'       => esc_html( $label ),
		'description' => esc_html( $description ),
		'type'        => Controls_Manager::CHOOSE,
		'options'     => $field_options,
		'default'     => $default,
		'toggle'      => $toggle,
		'classes'     => $classes,
		'condition'   => $condition,
	);

	if ( ! empty( $selector ) ) {
		$args['selectors'] = array(
			'{{WRAPPER}} ' . $selector => 'text-align: {{VALUE}};',
		);
	}

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_control(
		$field_prefix . $field,
		$args
	);
}

/**
 * Get elementor select control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $_options
 */
function rce_select_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'description' => '',
		'options'     => array(),
		'default'     => '',
		'classes'     => '',
		'selector'    => '',
		'condition'   => array(),
		'multiple'    => false,
		'select_type' => 'select', // select | select2
		'attributes'  => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$description   = $options['description'];
	$field_options = $options['options'];
	$default       = $options['default'];
	$classes       = $options['classes'];
	$condition     = $options['condition'];
	$multiple      = (bool) $options['multiple'];
	$select_type   = $options['select_type'];
	$selector      = $options['selector'];
	$attributes    = $options['attributes'];

	$type = ( $select_type === 'select2' ) ? Controls_Manager::SELECT2 : Controls_Manager::SELECT;

	$args = array(
		'label'       => esc_html( $label ),
		'description' => esc_html( $description ),
		'type'        => $type,
		'options'     => $field_options,
		'default'     => $default,
		'classes'     => $classes,
		'condition'   => $condition,
	);

	if ( $multiple ) {
		$args['multiple'] = true;
	}

	if ( ! empty( $attributes ) ) {
		$args['attributes'] = $attributes;
	}

	// Prevent live preview refresh.
	if ( $selector == 'no-refresh' ) {
		$args['render_type'] = 'none';
		// $args['selectors'] = [ '{{WRAPPER}} ' . $selector => '' ];
	}

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_control(
		$field_prefix . $field,
		$args
	);
}

/**
 * Elementor URL control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_url_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'description' => '',
		'show_label'  => true,
		'label_block' => true,
		'default'     => array(
			'url'         => '#',
			'is_external' => true,
			'nofollow'    => true,
		),
		'url_options' => array( 'is_external', 'nofollow' ),
		'placeholder' => 'https://your-link.com',
		'classes'     => '',
		'selector'    => '',
		'condition'   => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$description = $options['description'];
	$show_label  = (bool) $options['show_label'];
	$label_block = (bool) $options['label_block'];
	$default     = is_array( $options['default'] ) ? $options['default'] : array();
	$url_options = (array) $options['url_options'];
	$placeholder = $options['placeholder'];
	$classes     = $options['classes'];
	$selector    = $options['selector'];
	$condition   = $options['condition'];

	$args = array(
		'label'       => esc_html( $label ),
		'type'        => Controls_Manager::URL,
		'description' => esc_html( $description ),
		'placeholder' => esc_attr( $placeholder ),
		'show_label'  => $show_label,
		'label_block' => $label_block,
		'options'     => $url_options,
		'default'     => $default,
		'classes'     => $classes,
		'selectors'   => array( // selectors just to prevent refreshing page while typing the URL
			'{{WRAPPER}} ' . $selector => '',
		),
		'condition'   => $condition,
	);

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_control(
		$field_prefix . $field,
		$args
	);
}

/**
 * Get elementor icons control
 *
 * @param       $widget
 * @param       $field
 * @param       $label
 * @param array $options
 */
function rce_icons_control( $widget, $field, $label, $options = array(), $selector = '' ) {
	$defaults = array(
		'default'   => array(
			'library' => 'eicons',
			'value'   => 'eicon-star',
		),
		'classes'   => '',
		'condition' => array(),
	);

	$options = wp_parse_args( $options, $defaults );

	$default   = $options['default'];
	$classes   = $options['classes'];
	$condition = $options['condition'];

	$args = array(
		'label'     => esc_html( $label ),
		'type'      => Controls_Manager::ICONS,
		'default'   => $default,
		'classes'   => $classes,
		'condition' => $condition,
	);

	// Only add selector if provided
	if ( ! empty( $selector ) ) {
		$args['selector'] = '{{WRAPPER}} ' . $selector;

		// $args['selectors'] = array(
		// 	'{{WRAPPER}} ' . $selector => '',
		// );
	}

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_control(
		$field_prefix . $field,
		$args
	);
}

/**
 * Get custom social icons control
 *
 * @param       $widget
 * @param       $fields
 * @param array $options
 */
function rce_social_icons_control( $widget, $fields, $options = [] ) {
	$default_icons = [
		'fa-facebook-f',
		'fa-twitter',
		'fa-instagram',
		'fa-linkedin-in'
	];

	$icons_options                       = $options;
	$icons_options['default']['library'] = 'fa-brands';

	$index = 0;

	$existing_classes = $options['classes'] . ' ';

	foreach ( $fields as $key => $label ) {
		$icons_options['default']['value'] = 'fab ' . $default_icons[ $index ];
		rce_icons_control( $widget, $key, $label, $icons_options );

		$options['classes'] = $existing_classes . $key . '_link_url';

		rce_url_control( $widget, $key . '_link', $label . ' Link', $options );

		$index++;
	}
}

/**
 * Elementor Hover Animation control
 *
 * @param $widget
 * @param $field
 * @param $label
 * @param $options
 *
 * @return void
 */
function rce_animation_control( $widget, $field, $label, $options = array() ) {
	$defaults = array(
		'default'   => '',
		'condition' => '',
	);

	$options = wp_parse_args( $options, $defaults );

	$default   = $options['default'];
	$condition = $options['condition'];

	$field_prefix = rce_get_field_prefix( $widget );

	$widget->add_control(
		$field_prefix . $field,
		array(
			'label'     => esc_html( $label ),
			'type'      => Controls_Manager::HOVER_ANIMATION,
			'default'   => $default,
			'condition' => $condition,
		)
	);
}

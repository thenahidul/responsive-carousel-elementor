<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Existing function prefix is intentionally retained.

defined( 'ABSPATH' ) || exit;

use Elementor\Plugin;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Image_Size;

if ( ! function_exists( 'rce_get_template_part' ) ) {
	/**
	 * Load template file(s) from theme, Pro, or Free plugin.
	 *
	 * Order:
	 * 1. Theme override: rce/{folder}/{file}.php
	 * 2. Pro templates
	 * 3. Free templates
	 *
	 * @param string       $folder_path   Optional subfolder inside templates.
	 * @param string|array $files         Template name(s) without .php.
	 * @param array        $args          Variables passed to template.
	 * @param bool         $return_output Whether to return instead of echo.
	 *
	 * @return string|void
	 */
	function rce_get_template_part( $folder_path = '', $files = '', $args = array(), $return_output = false ) {
		if ( empty( $files ) ) {
			return;
		}

		$files = (array) $files;

		$folder_path = ! empty( $folder_path )
			? '/' . trim( $folder_path, '/' ) . '/'
			: '/';

		if ( rce_is_pro_active() && ! defined( 'RCE_TEMPLATES_PRO' ) ) {
			_doing_it_wrong( __FUNCTION__, 'Pro plugin must define RCE_TEMPLATES_PRO.', '1.2.4' );
		}

		$output = '';

		foreach ( $files as $file ) {
			$file = sanitize_file_name( $file );

			// Find in Theme.
			$template = locate_template(
				array( 'rce' . $folder_path . $file . '.php' )
			);

			// If not on theme, Find Pro template.
			if ( ! $template && defined( 'RCE_TEMPLATES_PRO' ) ) {
				$pro_template = RCE_TEMPLATES_PRO . ltrim( $folder_path, '/' ) . $file . '.php';
				if ( file_exists( $pro_template ) ) {
					$template = $pro_template;
				}
			}

			// None exist, load Free template.
			if ( ! $template ) {
				$free_template = RCE_TEMPLATES . ltrim( $folder_path, '/' ) . $file . '.php';
				if ( file_exists( $free_template ) ) {
					$template = $free_template;
				}
			}

			$template = apply_filters(
				'rce_get_template_part',
				$template,
				$folder_path,
				$file,
				$args
			);

			if ( ! $template ) {
				continue;
			}

			if ( ! empty( $args ) && is_array( $args ) ) {
				extract( $args, EXTR_SKIP );
			}

			if ( $return_output ) {
				ob_start();
				include $template;
				$output .= ob_get_clean();
			} else {
				include $template;
			}
		}

		if ( $return_output ) {
			return $output;
		}
	}
}

if ( ! function_exists( 'rce_get_carousel_layouts' ) ) {
	/**
	 * Get carousel layouts
	 *
	 * @return array
	 */
	function rce_get_carousel_layouts() {
		$base_layouts = array(
			'basic'       => esc_html__( 'Basic', 'responsive-owl-carousel-elementor' ),
			'image'       => esc_html__( 'Image Only', 'responsive-owl-carousel-elementor' ),
			'testimonial' => esc_html__( 'Testimonial', 'responsive-owl-carousel-elementor' ),
			'team'        => esc_html__( 'Team', 'responsive-owl-carousel-elementor' ),
		);

		/**
		 * Filter carousel layouts.
		 *
		 * @since 1.2.4
		 */
		$layouts = apply_filters( 'rce_layouts', $base_layouts );

		// Deprecated filter.
		$layouts = apply_filters_deprecated(
			'owce_layouts',
			array( $layouts ),
			'1.2.4',
			'rce_layouts',
			__( 'The "owce_layouts" filter is deprecated. Use "rce_layouts" instead.', 'responsive-owl-carousel-elementor' )
		);

		if ( ! is_array( $layouts ) ) {
			$layouts = $base_layouts;
		}

		// Always pro layout exists
		if ( ! rce_is_pro_active() ) {
			/**
			 * Filter pro-only layout stubs shown in free plugin.
			 * Pro plugin can hook this to return [] to suppress stubs,
			 * or free can be extended without touching pro.
			 *
			 * @since 1.2.4
			 */
			$pro_stubs = apply_filters( 'rce_pro_layout_stubs', array(
				'dynamic' => esc_html__( 'Dynamic - Pro Only -', 'responsive-owl-carousel-elementor' ),
			) );

			$layouts = array_merge( $layouts, $pro_stubs );
		}

		return $layouts;
	}
}

if ( ! function_exists( 'rce_get_carousel_layout_styles' ) ) {
	/**
	 * Generating styles for carousel layouts
	 *
	 * @param string $layout
	 *
	 * @return array
	 */
	function rce_get_carousel_layout_styles( $layout = 'basic' ) {
		$styles = array(
			'basic'       => array(
				'one' => esc_html__( 'One', 'responsive-owl-carousel-elementor' ),
			),
			'image'       => array(
				'one' => esc_html__( 'One', 'responsive-owl-carousel-elementor' ),
			),
			'testimonial' => array(
				'one'   => esc_html__( 'One', 'responsive-owl-carousel-elementor' ),
				'two'   => esc_html__( 'Two', 'responsive-owl-carousel-elementor' ),
				'three' => esc_html__( 'Three', 'responsive-owl-carousel-elementor' ),
				'four'  => esc_html__( 'Four', 'responsive-owl-carousel-elementor' ),
			),
			'team'        => array(
				'one' => esc_html__( 'One', 'responsive-owl-carousel-elementor' ),
				'two' => esc_html__( 'Two', 'responsive-owl-carousel-elementor' ),
			),
		);

		/**
		 * Filter carousel layout styles.
		 *
		 * @since 1.2.4
		 *
		 * @param array  $styles Full styles array.
		 * @param string $layout Current layout.
		 */
		$styles = apply_filters( 'rce_carousel_layout_styles', $styles, $layout );

		// Merge pro-only style stubs into free so the upgrade path is visible.
		if ( ! rce_is_pro_active() ) {
			/**
			 * Filter pro-only style stubs shown in free plugin, keyed by layout.
			 * Pro plugin can hook this to suppress or extend stubs without a free release.
			 *
			 * @since 1.2.4
			 *
			 * @param array  $stubs  Default stubs array, keyed by layout slug.
			 * @param string $layout Current layout being queried.
			 */
			$pro_style_stubs = apply_filters( 'rce_pro_layout_style_stubs', array(
				'basic' => array(
					'wave' => esc_html__( 'Wave - Pro Only -', 'responsive-owl-carousel-elementor' ),
				),
				'image' => array(
					'wave' => esc_html__( 'Wave - Pro Only -', 'responsive-owl-carousel-elementor' ),
				),
				'testimonial' => array(
					'bubble' => esc_html__( 'Bubble - Pro Only -', 'responsive-owl-carousel-elementor' ),
					'split'  => esc_html__( 'Split - Pro Only -', 'responsive-owl-carousel-elementor' ),
					'card'   => esc_html__( 'Card - Pro Only -', 'responsive-owl-carousel-elementor' ),
				),
				'team' => array(
					'circle'     => esc_html__( 'Circle - Pro Only -', 'responsive-owl-carousel-elementor' ),
					'horizontal' => esc_html__( 'Horizontal - Pro Only -', 'responsive-owl-carousel-elementor' ),
					'card'       => esc_html__( 'Card - Pro Only -', 'responsive-owl-carousel-elementor' ),
				),
			), $layout );

			foreach ( $pro_style_stubs as $layout_key => $stub_styles ) {
				$styles[ $layout_key ] = array_merge( $styles[ $layout_key ] ?? array(), $stub_styles );
			}
		}

		return isset( $styles[ $layout ] ) && is_array( $styles[ $layout ] ) ? $styles[ $layout ] : array();
	}
}

if ( ! function_exists( 'rce_get_social_icon_fields' ) ) {
	/**
	 * Get social icons list
	 *
	 * @return array
	 */
	function rce_get_social_icon_fields() {
		$social_icons = [];
		$total        = 4;
		for ( $i = 1; $i <= $total; $i ++ ) {
			$social_icons[ 'item_social_icon_' . $i ] = esc_html__( 'Icon', 'responsive-owl-carousel-elementor' );
		}

		// New filter.
		$social_icons = apply_filters( 'rce_social_icons', $social_icons );

		// Deprecated filter.
		$social_icons = apply_filters_deprecated(
			'owce_social_icons',
			array( $social_icons ),
			'1.2.4',
			'rce_social_icons',
			__( 'The "owce_social_icons" filter is deprecated. Use "rce_social_icons" instead.', 'responsive-owl-carousel-elementor' )
		);

		return $social_icons;
	}
}

if ( ! function_exists( 'rce_get_social_icons' ) ) {
	/**
	 * Get social icons.
	 *
	 * @param $widget
	 * @param $settings
	 * @param $attrs
	 *
	 * @return false|string
	 */
	function rce_get_social_icons( $widget, $settings, $attrs = array() ) {
		$social_icons = rce_get_social_icon_fields();
		if ( empty( $social_icons ) ) {
			return '';
		}

		$class = $attrs['class'] ?? '';

		ob_start();
		foreach ( $social_icons as $icon_key => $label ) {
			$link_key = $icon_key . '_link';

			$icon = $settings[ $icon_key ] ?? array();
			$link = $settings[ $link_key ] ?? array();

			if ( empty( $icon['value'] ) ) {
				continue;
			}

			$attr_key = 'rce_social_' . $icon_key . '_' . $widget->get_id();

			if ( ! empty( $link['url'] ) ) {
				$widget->add_link_attributes( $attr_key, $link );
			}

			if ( ! empty( $class ) ) {
				$widget->add_render_attribute( $attr_key, 'class', $class );
			}

			$attr_string = $widget->get_render_attribute_string( $attr_key );

			echo sprintf(
				'<a %1$s>%2$s</a>',
				wp_kses_data( $attr_string ?? '' ),
				rce_kses_allowed_html( rce_get_rendered_icons( $icon ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML is sanitized using rce_kses_allowed_html().
			);
		}

		return ob_get_clean();
	}
}

if ( ! function_exists( 'rce_get_text_with_tag' ) ) {
	/**
	 * Get html tag with passed attributes
	 *
	 * @param       $widget
	 * @param       $html_tag
	 * @param       $text
	 * @param array $attrs
	 *
	 * @return string
	 */
	function rce_get_text_with_tag( $html_tag, $text, $attrs = array(), $widget = null ) {
		$allowed_tags = array_unique(
			array_merge(
				array_keys( rce_get_allowed_html_tags() ),
				array( 'a' )
			)
		);

		if ( ! in_array( $html_tag, $allowed_tags, true ) ) {
			$html_tag = 'p';
		}

		$html_attrs = '';

		foreach ( $attrs as $key => $value ) {
			$value = 'href' === $key ? esc_url( $value ) : esc_attr( $value );

			$html_attrs .= sprintf(
				' %1$s="%2$s"',
				esc_attr( $key ),
				$value
			);
		}

		return sprintf(
			'<%1$s%2$s>%3$s</%1$s>',
			esc_html( $html_tag ),
			$html_attrs,
			wp_kses_post( $text )
		);
	}
}

if ( ! function_exists( 'rce_get_img_with_size' ) ) {
	/**
	 * Get image with size
	 *
	 * @param       $settings
	 * @param       $image_size_key
	 * @param       $img_key
	 * @param null  $widget
	 * @param array $lightbox
	 *
	 * @return string
	 */
	function rce_get_img_with_size( $settings, $image_size_key, $img_key, $widget = null, $lightbox = array() ) {
		$image = $settings[ $img_key ] ?? array();

		if ( empty( $image['id'] ) ) {
			if ( ! empty( $image['url'] ) ) {
				return '<img src="' . esc_url( $image['url'] ) . '" alt="">';
			}
			return '';
		}

		$show_lightbox                = ! empty( $settings[ RCE_FIELD_PREFIX . 'lightbox' ] );
		$show_lightbox_title          = $settings[ RCE_FIELD_PREFIX . 'lightbox_title' ] ?? 'yes';
		$show_lightbox_description    = $settings[ RCE_FIELD_PREFIX . 'lightbox_description' ] ?? '';
		$disable_lightbox_editor_mode = $settings[ RCE_FIELD_PREFIX . 'lightbox_editor_mode' ] ?? 'yes';

		if ( $widget && $show_lightbox ) {
			$key = 'rce_lightbox_' . $widget->get_id() . '_' . $image['id'];

			$widget->add_link_attributes(
				$key,
				array(
					'url' => $image['url'] ?? '',
					'id'  => $image['id'],
				)
			);

			$widget->add_lightbox_data_attributes(
				$key,
				$image['id'],
				'yes',
				$widget->get_id()
			);

			if ( Plugin::$instance->editor->is_edit_mode() ) {
				$class = $disable_lightbox_editor_mode ? 'js-elementor-not-clickable' : 'elementor-clickable';

				$widget->add_render_attribute( $key, 'class', $class );
			}

			if ( ! $show_lightbox_title ) {
				$widget->add_render_attribute(
					$key,
					'data-elementor-lightbox-title',
					'',
					true
				);
			}

			if ( ! $show_lightbox_description ) {
				$widget->add_render_attribute(
					$key,
					'data-elementor-lightbox-description',
					'',
					true
				);
			}

			$html  = '<a ' . $widget->get_render_attribute_string( $key ) . '>';
			$html .= Group_Control_Image_Size::get_attachment_image_html(
				$settings,
				$image_size_key,
				$img_key
			);
			$html .= '</a>';

			return $html;
		}

		return Group_Control_Image_Size::get_attachment_image_html(
			$settings,
			$image_size_key,
			$img_key
		);
	}
}

if ( ! function_exists( 'rce_array_get' ) ) {
	/**
	 * Check if key exists and return it
	 *
	 * @param $arr
	 * @param $key
	 * @param $default
	 *
	 * @return mixed
	 */
	function rce_array_get( $array, $key, $default = null ) {
		if ( ! is_array( $array ) || ! array_key_exists( $key, $array ) ) {
			return $default;
		}

		return $array[ $key ];
	}
}

if ( ! function_exists( 'rce_get_rendered_icons' ) ) {
	/**
	 * Get rendered icon for icons control
	 *
	 * @param     $icon
	 * @param int $length
	 *
	 * @return false|string
	 */
	function rce_get_rendered_icons( $icon, $length = 1 ) {
		ob_start();
		for ( $i = 1; $i <= $length; $i++ ) {
			Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
		}

		return ob_get_clean();
	}
}

if ( ! function_exists( 'rce_get_allowed_html_tags' ) ) {
	/**
	 * Supported html tags.
	 *
	 * @return string[]
	 */
	function rce_get_allowed_html_tags() {
		return array(
			'h1'   => 'H1',
			'h2'   => 'H2',
			'h3'   => 'H3',
			'h4'   => 'H4',
			'h5'   => 'H5',
			'h6'   => 'H6',
			'div'  => 'div',
			'span' => 'span',
			'p'    => 'p',
		);
	}
}

if ( ! function_exists( 'rce_get_field_prefix' ) ) {
	/**
	 * Get field prefix.
	 *
	 * @param $widget
	 *
	 * @since 1.2.4
	 *
	 * @return string
	 */
	function rce_get_field_prefix( $widget = null ) {
		$prefix = defined( 'RCE_FIELD_PREFIX' ) ? RCE_FIELD_PREFIX : 'carousel_';

		return ( $widget instanceof \Elementor\Repeater ) ? '' : $prefix;
	}
}

if ( ! function_exists( 'rce_get_item_link' ) ) {
	/**
	 * Generate item link HTML
	 *
	 * @param $widget
	 * @param $item
	 * @param $index
	 * @param $class
	 * @return string[]
	 */
	function rce_get_item_link( $widget, $item, $index = null, $class = '' ) {
		$link_start = '';
		$link_end   = '';

		if ( empty( $item['item_url']['url'] ) ) {
			return array( $link_start, $link_end );
		}

		$key = 'item_url' . (string) $index;

		$widget->add_link_attributes( $key, $item['item_url'] );

		$link_attrs = $widget->get_render_attribute_string( $key );

		if ( empty( $link_attrs ) ) {
			return array( $link_start, $link_end );
		}

		$classes = 'owl-link';

		if ( ! empty( $class ) ) {
			$classes .= ' ' . $class;
		}

		$link_start = '<a class="' . esc_attr( $classes ) . '" ' . $link_attrs . '>';
		$link_end   = '</a>';

		return array( $link_start, $link_end );
	}
}

if ( ! function_exists( 'rce_inline_style' ) ) {
	/**
	 * Inline CSS once per request.
	 *
	 * @param string $name CSS file name without extension.
	 * @param bool   $echo Whether to echo or return.
	 *
	 * @return string
	 */
	function rce_inline_style( string $name, bool $echo = true ): string {
		static $used_inline_styles = array();

		// Prevent duplicate output (unless AJAX)
		$is_added = in_array( $name, $used_inline_styles, true );

		if ( $is_added && ! wp_doing_ajax() ) {
			return '';
		}

		$used_inline_styles[] = $name;

		global $wp_filesystem;

		if ( ! $wp_filesystem ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			WP_Filesystem();
		}

		$path = RCE_PATH . 'build/frontend/css/' . $name . '.css';

		if ( ! $wp_filesystem || ! $wp_filesystem->exists( $path ) ) {
			return '';
		}

		$css_content = $wp_filesystem->get_contents( $path );

		if ( false === $css_content || empty( $css_content ) ) {
			return '';
		}

		// Remove charset to avoid WP Rocket conflicts
		$css_content = str_replace( '@charset "UTF-8";', '', $css_content );

		// If only returning CSS
		if ( ! $echo ) {
			return trim( $css_content );
		}

		// Build unique ID
		$id = 'rce-' . sanitize_key( $name ) . '-inline-css';

		if ( $is_added && wp_doing_ajax() ) {
			$id = uniqid( $id . '-' );
		}

		printf(
			'<style id="%s">%s</style>',
			esc_attr( $id ),
			$css_content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);

		return '';
	}
}

if ( ! function_exists( 'rce_is_pro_active' ) ) {
	/**
	 * Check if Pro addon plugin is active, optionally requiring a minimum free plugin version.
	 *
	 * @param string $min_free_version Optional minimum free plugin version required.
	 *
	 * @return bool
	 */
	function rce_is_pro_active( string $min_free_version = '' ): bool {
		if ( ! defined( 'RCE_VERSION_PRO' ) ) {
			return false;
		}

		if ( $min_free_version ) {
			return version_compare( RCE_VERSION, $min_free_version, '>=' );
		}

		return true;
	}
}

if ( ! function_exists( 'rce_is_woocommerce_active' ) ) {
	/**
	 * Check if Woocommerce is active
	 *
	 * @return bool
	 */
	function rce_is_woocommerce_active(): bool {
		return in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ), true );
	}
}

if ( ! function_exists( 'rce_kses_allowed_html' ) ) {
	/**
	 * Sanitize HTML content using allowed HTML tags and attributes.
	 *
	 * @param string $content HTML content to sanitize.
	 * @return string Sanitized HTML content.
	 */
	function rce_kses_allowed_html( $content ) {
		return wp_kses(
			$content,
			array(
				'svg' => array(
					'aria-hidden' => true,
					'class'       => true,
					'viewbox'     => true,
					'xmlns'       => true,
					'width'       => true,
					'height'      => true,
					'fill'        => true,
					'role'        => true,
				),
				'path' => array(
					'd'         => true,
					'fill'      => true,
					'fill-rule' => true,
					'clip-rule' => true,
				),
				'i'    => array(
					'class'       => true,
					'aria-hidden' => true,
				),
				'span' => array(
					'class'       => true,
					'aria-hidden' => true,
				),
			)
		);
	}
}

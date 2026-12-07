<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Existing function prefix is intentionally retained.

namespace CarouselElementor\Widgets;

defined( 'ABSPATH' ) || exit;

use Exception;
use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;

/**
 * Responsive Carousel for Elementor widget
 *
 * Elementor widget that inserts an embeddable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Carousel_Widget extends \Elementor\Widget_Base {

	/**
	 * Control Settings field prefix
	 *
	 * @since 1.0.0
	 */
	const FIELD_PREFIX = 'carousel_';

	/**
	 * Owl_Carousel constructor.
	 *
	 * @param array $data
	 * @param null  $args
	 *
	 * @throws Exception
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );

		// Elementor editor assets
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'editor_assets' ) );

		// Frontend assets: CSS
		wp_register_style( 'rce-carousel', RCE_BUILD_URL . 'vendor/owl.carousel/owl.carousel.min.css', null, '2.3.4' );
		wp_register_style( 'rce-custom', RCE_BUILD_URL . 'frontend/css/index.css', null, RCE_VERSION );
		wp_register_style( 'animate', RCE_BUILD_URL . 'vendor/animate.css/animate.min.css', null, '3.7.0' );

		// Frontend assets: JS
		wp_register_script( 'rce-carousel', RCE_BUILD_URL . 'vendor/owl.carousel/owl.carousel.min.js', array( 'jquery' ), '2.3.4', true );
		wp_register_script( 'rce-custom', RCE_BUILD_URL . 'frontend/js/index.js', array( 'jquery', 'rce-carousel' ), RCE_VERSION, true );
	}

	/**
	 * Get widget name.
	 *
	 * Retrieve list widget name.
	 *
	 * @return string Widget name.
	 *
	 * @since  1.0.0
	 * @access public
	 */
	public function get_name(): string {
		return 'owl-carousel-elementor';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve list widget title.
	 *
	 * @return string Widget title.
	 * @since  1.0.0
	 *
	 * @access public
	 */
	public function get_title(): string {
		return esc_html__( 'Responsive Carousel', 'responsive-owl-carousel-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve list widget icon.
	 *
	 * @return string Widget icon.
	 * @since  1.0.0
	 * @access public
	 */
	public function get_icon(): string {
		return 'eicon-slides';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the list widget belongs to.
	 *
	 * @return array Widget categories.
	 * @since  1.0.0
	 * @access public
	 */
	public function get_categories(): array {
		return array( 'general' );
	}

	/**
	 * Get widget keywords.
	 *
	 * Retrieve the list of keywords the list widget belongs to.
	 *
	 * @return array Widget keywords.
	 *
	 * @since  1.0.0
	 */
	public function get_keywords() {
		return array(
			'owl carousel',
			'carousel',
			'testimonial',
			'slider',
			'slideshow',
			'team',
			'rce',
		);
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @return array Widget scripts dependencies.
	 * @since  1.0.0
	 *
	 * @access public
	 *
	 */
	public function get_script_depends(): array {
		return array( 'rce-carousel', 'rce-custom', 'rce-editor' );
	}

	/**
	 * Editor scripts
	 *
	 * Enqueue plugin javascript integrations for Elementor editor.
	 *
	 * @since  1.2.1
	 * @access public
	 */
	public function editor_assets(): void {
		wp_register_script( 'rce-editor', RCE_BUILD_URL . 'admin/js/editor.js', array( 'jquery', 'elementor-editor' ), RCE_VERSION, true );

		wp_enqueue_script( 'rce-editor' );

		wp_localize_script(
			'rce-editor',
			'rceEditor',
			array(
				'is_pro' => defined( 'RCE_VERSION_PRO' ),
			)
		);
	}

	/**
	 * Retrieve the list of styles the widget depended on.
	 *
	 * Used to set styles dependencies required to run the widget.
	 *
	 * @return array Widget styles dependencies.
	 * @since  1.0.0
	 *
	 * @access public
	 *
	 */
	public function get_style_depends(): array {
		return array(
			'rce-carousel',
			'animate',
			'rce-custom',
			'elementor-icons-fa-solid',
			'elementor-icons',
		);
	}

	/**
	 * Register oEmbed widget controls.
	 *
	 * Add input fields to allow the user to customize the widget settings.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function register_controls(): void {
		$this->start_controls_section(
			RCE_FIELD_PREFIX . 'content',
			array(
				'label' => esc_html__( 'Items', 'responsive-owl-carousel-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT
			)
		);

		// Layout control
		rce_select_control(
			$this,
			'layout',
			__( 'Layout', 'responsive-owl-carousel-elementor' ),
			array(
				'options' => rce_get_carousel_layouts(),
				'default' => 'basic',
				'classes' => 'js_may_contain_disabled_options',
				/*'selector' => 'no-refresh'*/
			)
		);

		rce_select_control(
			$this,
			'layout_testimonial',
			__( 'Style', 'responsive-owl-carousel-elementor' ),
			array(
				'options'   => rce_get_carousel_layout_styles( 'testimonial' ),
				'default'   => 'one',
				'classes'   => 'js_may_contain_disabled_options',
				'condition' => array(
					RCE_FIELD_PREFIX . 'layout' => array( 'testimonial' ),
				),
			)
		);

		rce_select_control(
			$this,
			'layout_team',
			__( 'Style', 'responsive-owl-carousel-elementor' ),
			array(
				'options'   => rce_get_carousel_layout_styles( 'team' ),
				'default'   => 'one',
				'classes'   => 'js_may_contain_disabled_options',
				'condition' => array(
					RCE_FIELD_PREFIX . 'layout' => array( 'team' ),
				),
			)
		);

		rce_select_control(
			$this,
			'layout_basic',
			__( 'Style', 'responsive-owl-carousel-elementor' ),
			array(
				'options'   => rce_get_carousel_layout_styles( 'basic' ),
				'default'   => 'one',
				'classes'   => 'js_may_contain_disabled_options',
				'condition' => array(
					RCE_FIELD_PREFIX . 'layout' => array( 'basic' ),
				),
			)
		);

		rce_select_control(
			$this,
			'layout_image',
			__( 'Style', 'responsive-owl-carousel-elementor' ),
			array(
				'options'   => rce_get_carousel_layout_styles( 'image' ),
				'default'   => 'one',
				'classes'   => 'js_may_contain_disabled_options',
				'condition' => array(
					RCE_FIELD_PREFIX . 'layout' => array( 'image' ),
				),
			)
		);

		do_action( 'rce_after_layout_controls', $this, RCE_FIELD_PREFIX );

		$this->start_controls_tabs( RCE_FIELD_PREFIX . 'items_tabs' );

		$this->start_controls_tab(
			RCE_FIELD_PREFIX . 'items_tab',
			array(
				'label' => __( 'Items', 'responsive-owl-carousel-elementor' ),
			)
		);

		do_action( 'rce_items_tab_before', $this, RCE_FIELD_PREFIX );

		$repeater = new Repeater();

		rce_text_control(
			$repeater,
			'item_title',
			__( 'Title', 'responsive-owl-carousel-elementor' ),
			array(
				'selectors' => array( '' ),
				'classes'   => 'js_repeater_single js_hide_on_layout_basic js_hide_on_layout_image',
			)
		);

		rce_text_control(
			$repeater,
			'item_subtitle',
			__( 'Sub title', 'responsive-owl-carousel-elementor' ),
			array(
				'selectors' => array( '' ),
				'classes'   => 'js_repeater_single js_hide_on_layout_basic js_hide_on_layout_image',
			)
		);

		rce_text_control(
			$repeater,
			'item_content',
			__( 'Content', 'responsive-owl-carousel-elementor' ),
			array(
				'type'      => 'textarea',
				'selectors' => array( '' ),
				'classes'   => 'js_repeater_single js_hide_on_layout_image js_hide_on_layout_team',
			)
		);

		rce_image_control(
			$repeater,
			'item_image',
			__( 'Upload photo', 'responsive-owl-carousel-elementor' ),
			array(
				'selectors' => array( '' ),
				'classes'   => 'js_repeater_single',
			)
		);

		rce_slider_control(
			$repeater,
			'item_rating',
			__( 'Rating', 'responsive-owl-carousel-elementor' ),
			array(
				'property'   => 'no-selector',
				'size_units' => array( '' ),
				'range'      => array(
					'' => array(
						'min'  => 1,
						'max'  => 5,
						'step' => 1,
					)
				),
				'default'    => array( 'unit' => '', 'size' => 5 ),
				'classes'    => 'js_repeater_single js_hide_on_layout_basic js_hide_on_layout_image',
			)
		);

		rce_url_control(
			$repeater,
			'item_url',
			__( 'Item Link', 'responsive-owl-carousel-elementor' ),
			array(
				'description' => __( 'Add URl to the whole item.', 'responsive-owl-carousel-elementor' ),
				'url_options' => array( 'url', 'is_external', 'nofollow' ),
				'default'     => array(
					'url'         => '#',
					'is_external' => true,
					'nofollow'    => true,
				),
			)
		);

		rce_social_icons_control(
			$repeater,
			rce_get_social_icon_fields(),
			array(
				'classes' => 'js_repeater_single js_hide_on_layout_basic js_hide_on_layout_image js_hide_on_layout_testimonial',
			)
		);

		$this->add_control(
			'items_list',
			array(
				'label'       => esc_html__( 'Carousel items', 'responsive-owl-carousel-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'classes'     => 'js_items_list_repeater',
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'item_title'   => esc_html__( 'Item 1', 'responsive-owl-carousel-elementor' ),
						'item_content' => esc_html__( 'Lorem ipsum dolor sit amet consectetur adipiscing elit', 'responsive-owl-carousel-elementor' ),
					),
					array(
						'item_title'   => esc_html__( 'Item 2', 'responsive-owl-carousel-elementor' ),
						'item_content' => esc_html__( 'Lorem ipsum dolor sit amet consectetur adipiscing elit', 'responsive-owl-carousel-elementor' ),

					),
					array(
						'item_title'   => esc_html__( 'Item 3', 'responsive-owl-carousel-elementor' ),
						'item_content' => esc_html__( 'Lorem ipsum dolor sit amet consectetur adipiscing elit', 'responsive-owl-carousel-elementor' ),
					),
					array(
						'item_title'   => esc_html__( 'Item 4', 'responsive-owl-carousel-elementor' ),
						'item_content' => esc_html__( 'Lorem ipsum dolor sit amet consectetur adipiscing elit', 'responsive-owl-carousel-elementor' ),
					),
				),
				'title_field' => '{{{ item_title }}}',
				'condition'   => array(
					RCE_FIELD_PREFIX . 'layout!' => array( 'dynamic' ),
				),
			)
		);

		do_action( 'rce_items_tab_after', $this, RCE_FIELD_PREFIX );

		$this->end_controls_tab(); // RCE_FIELD_PREFIX . 'items_tab'

		$this->start_controls_tab(
			RCE_FIELD_PREFIX . 'items_options',
			array(
				'label' => esc_html__( 'Options', 'responsive-owl-carousel-elementor' ),
			)
		);

		do_action( 'rce_items_options_tab_before', $this, RCE_FIELD_PREFIX );

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'    => RCE_FIELD_PREFIX . 'thumbnail',
				'exclude' => array( 'custom' ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Elementor uses this argument to exclude image size options, not database query results.
				'default' => 'owl_elementor_thumbnail',
			)
		);

		rce_number_control(
			$this,
			'items_count',
			__( 'Number of Items', 'responsive-owl-carousel-elementor' ),
			array(
				'responsive'     => true,
				'default'        => 3,
				'tablet_default' => 2,
				'mobile_default' => 1,
				'min'            => 1,
				'max'            => 12,
				'step'           => 1,
				'description'    => __( 'The number of items visible on the screen at a time', 'responsive-owl-carousel-elementor' ),
			)
		);

		rce_number_control(
			$this,
			'items_slideby',
			__( 'Slide by', 'responsive-owl-carousel-elementor' ),
			array(
				'responsive'     => true,
				'default'        => 1,
				'tablet_default' => 1,
				'mobile_default' => 1,
				'min'            => 1,
				'max'            => 12,
				'step'           => 1,
				'description'    => __( 'The number of slides to be moved at a time', 'responsive-owl-carousel-elementor' ),
			)
		);

		rce_switcher_control(
			$this,
			'equal_height',
			__( 'Equal height', 'responsive-owl-carousel-elementor' ),
			array(
				'default' => false,
			)
		);

		rce_switcher_control(
			$this,
			'rtl',
			__( 'Enable RTL', 'responsive-owl-carousel-elementor' ),
			array(
				'default' => false,
			)
		);

		$this->add_control(
			RCE_FIELD_PREFIX . 'animate_in',
			array(
				'label'              => esc_html__( 'Entry Animation', 'responsive-owl-carousel-elementor' ),
				'description'        => esc_html__( 'Animate works only with 1 item.', 'responsive-owl-carousel-elementor' ),
				'type'               => Controls_Manager::ANIMATION,
				'label_block'        => true,
				'frontend_available' => true,
				'condition'          => array( RCE_FIELD_PREFIX . 'items_count' => 1 ),
			)
		);

		$this->add_control(
			RCE_FIELD_PREFIX . 'animate_out',
			array(
				'label'              => esc_html__( 'Exit Animation', 'responsive-owl-carousel-elementor' ),
				'description'        => esc_html__( 'Animate works only with 1 item.', 'responsive-owl-carousel-elementor' ),
				'type'               => Controls_Manager::EXIT_ANIMATION,
				'label_block'        => true,
				'frontend_available' => true,
				'condition'          => array( RCE_FIELD_PREFIX . 'items_count' => 1 ),
			)
		);

		rce_switcher_control(
			$this,
			'autoplay',
			__( 'Autoplay', 'responsive-owl-carousel-elementor' )
		);

		rce_number_control(
			$this,
			'autoplay_timeout',
			__( 'Autoplay timeout', 'responsive-owl-carousel-elementor' ),
			array(
				'default'   => 5000,
				'step'      => 50,
				'condition' => array( RCE_FIELD_PREFIX . 'autoplay' => 'yes' ),
			)
		);

		rce_switcher_control(
			$this,
			'autoplay_hover_pause',
			__( 'Autoplay pause on hover', 'responsive-owl-carousel-elementor' ),
			array(
				'default'   => false,
				'condition' => array( RCE_FIELD_PREFIX . 'autoplay' => 'yes' ),
			)
		);

		rce_number_control(
			$this,
			'smart_speed',
			'Slide speed',
			array(
				'default'     => 500,
				'step'        => 50,
				'description' => __( 'Duration of change of per slide', 'responsive-owl-carousel-elementor' ),
			)
		);

		rce_switcher_control(
			$this,
			'rewind',
			__( 'Rewind', 'responsive-owl-carousel-elementor' ),
			array(
				'description' => __( 'Go backwards when the boundary is reached.',  'responsive-owl-carousel-elementor' ),
				'default'     => '',
				'condition'   => array( RCE_FIELD_PREFIX . 'enable_loop!' => 'yes' ),
			)
		);

		rce_switcher_control(
			$this,
			'enable_loop',
			__( 'Loop', 'responsive-owl-carousel-elementor' ),
			array(
				'description'    => __( 'Infinity loop. Duplicate last and first items to get loop illusion.', 'responsive-owl-carousel-elementor' ),
				'responsive'     => true,
				'default'        => '',
				'tablet_default' => '',
				'mobile_default' => '',
				'condition'      => array( RCE_FIELD_PREFIX . 'rewind!' => 'yes' ),
			)
		);

		rce_switcher_control(
			$this,
			'show_nav',
			__( 'Show next/prev', 'responsive-owl-carousel-elementor' ),
			array(
				'responsive'     => true,
				'default'        => '',
				'tablet_default' => '',
				'mobile_default' => '',
			)
		);

		rce_switcher_control(
			$this,
			'show_dots',
			__( 'Show bullets', 'responsive-owl-carousel-elementor' ),
			array(
				'responsive' => true,
			)
		);

		rce_switcher_control(
			$this,
			'mouse_drag',
			__( 'Mouse drag', 'responsive-owl-carousel-elementor' )
		);

		rce_switcher_control(
			$this,
			'touch_drag',
			__( 'Touch drag', 'responsive-owl-carousel-elementor' )
		);

		rce_switcher_control(
			$this,
			'lazyLoad',
			__( 'LazyLoad', 'responsive-owl-carousel-elementor' ),
			array(
				'default' => '',
			)
		);

		rce_switcher_control(
			$this,
			'lightbox',
			__( 'Lightbox', 'responsive-owl-carousel-elementor' ),
			array(
				'description' => __( 'Enable lightbox effect to images', 'responsive-owl-carousel-elementor' ),
				'default'     => '',
				'condition'   => array( RCE_FIELD_PREFIX . 'layout_team!' => 'two' ),
			)
		);

		rce_switcher_control(
			$this,
			'lightbox_title',
			__( 'Lightbox title', 'responsive-owl-carousel-elementor' ),
			array(
				'description' => sprintf(
					/* translators: %s: Screenshot link. */
					__( 'Display the image title inside the lightbox. %s', 'responsive-owl-carousel-elementor' ),
					'<a href="https://prnt.sc/z7vfm4ZiU40E" target="_blank" rel="noopener noreferrer">' . esc_html__( 'View example', 'responsive-owl-carousel-elementor' ) . '</a>'
				),
				'default'     => 'yes',
				'condition'   => array(
					RCE_FIELD_PREFIX . 'lightbox'     => 'yes',
					RCE_FIELD_PREFIX . 'layout_team!' => 'two',
				),
			)
		);

		rce_switcher_control(
			$this, 'lightbox_description',
			__( 'Lightbox Description', 'responsive-owl-carousel-elementor' ),
			array(
				'description' => sprintf(
					/* translators: %s: Screenshot link. */
					__( 'Display the image description inside the lightbox. %s', 'responsive-owl-carousel-elementor' ),
					'<a href="https://prnt.sc/z7vfm4ZiU40E" target="_blank" rel="noopener noreferrer">' . esc_html__( 'View example', 'responsive-owl-carousel-elementor' ) . '</a>'
				),
				'default'     => '',
				'condition'   => array(
					RCE_FIELD_PREFIX . 'lightbox'     => 'yes',
					RCE_FIELD_PREFIX . 'layout_team!' => 'two',
				),
			)
		);

		rce_switcher_control(
			$this,
			'lightbox_editor_mode',
			__( 'Disable Lightbox in Editor', 'responsive-owl-carousel-elementor' ),
			array(
				'description' => __( 'Disable open image in lightbox in the editor mode', 'responsive-owl-carousel-elementor' ),
				'default'     => 'yes',
				'condition'   => array(
					RCE_FIELD_PREFIX . 'lightbox'     => 'yes',
					RCE_FIELD_PREFIX . 'layout_team!' => 'two',
				),
			)
		);

		rce_switcher_control(
			$this,
			'auto_height',
			__( 'Auto height', 'responsive-owl-carousel-elementor' ),
			array(
				'default'     => '',
				'description' => __( 'Works only with 1 item on screen. Calculate all visible items and change height according to heighest item.', 'responsive-owl-carousel-elementor' ),
				'condition'   => array( RCE_FIELD_PREFIX . 'items_count' => 1 ),
			)
		);

		$this->end_controls_tab(); // RCE_FIELD_PREFIX . 'items_options'

		do_action( 'rce_items_options_tab_after', $this, RCE_FIELD_PREFIX );

		$this->end_controls_tabs(); // RCE_FIELD_PREFIX . 'items_tabs'

		$this->end_controls_section(); // RCE_FIELD_PREFIX . 'content'

		rce_common_controls_section(
			$this,
			'items_single',
			__( 'Items', 'responsive-owl-carousel-elementor' ),
			'.item',
			array(
				'align'                   => true,
				'align_default'           => 'center',
				'tag'                     => false,
				'color'                   => false,
				'border'                  => true,
				'border_default'          => array(
					'border' => array(
						'default' => 'solid',
					),
					'width'  => array(
						'default' => array(
							'top'      => '1',
							'right'    => '1',
							'bottom'   => '1',
							'left'     => '1',
							'isLinked' => true,
						),
					),
					'color'  => array(
						'default' => '#EDEDED',
					),
				),
				'box_shadow'              => true,
				'border_radius'           => true,
				'border_radius_default'   => array(
					'top'      => '5',
					'right'    => '5',
					'bottom'   => '5',
					'left'     => '5',
					'isLinked' => true,
				),
				'typography'              => false,
				'hide'                    => false,
				'margin'                  => false,
				'padding'                 => true,
				'gap'                     => 10,
				'background'              => true,
				'hover_animation'         => true,
				'hover_animation_default' => 'float'
			)
		);

		rce_common_controls_section(
			$this,
			'title',
			__( 'Title', 'responsive-owl-carousel-elementor' ),
			'.owl-title',
			array(
				'default_tag' => 'h3',
				'condition'   => apply_filters(
					'rce_title_condition_style_tab',
					array(
						RCE_FIELD_PREFIX . 'layout' => array( 'testimonial', 'team' ),
					)
				)
			)
		);

		rce_common_controls_section(
			$this,
			'subtitle',
			__( 'Sub Title', 'responsive-owl-carousel-elementor' ),
			'.owl-subtitle',
			array(
				'default_tag' => 'h5',
				'condition'   => apply_filters(
					'rce_subtitle_condition_style_tab',
					array(
						RCE_FIELD_PREFIX . 'layout' => array( 'testimonial', 'team' ),
					)
				)
			)
		);

		rce_common_controls_section(
			$this,
			'content',
			__( 'Content', 'responsive-owl-carousel-elementor' ),
			'.owl-content',
			array(
				'default_tag'      => 'p',
				'condition'        => apply_filters(
					'rce_content_condition_style_tab',
					array(
						RCE_FIELD_PREFIX . 'layout' => array( 'basic', 'testimonial' ),
					)
				),
				'show_hide_button' => apply_filters(
					'rce_show_hide_button_style_tab',
					array(
						RCE_FIELD_PREFIX . 'layout' => array( 'team', 'testimonial' ),
					)
				),
			)
		);

		rce_common_controls_section(
			$this,
			'image',
			__( 'Image', 'responsive-owl-carousel-elementor' ),
			'.owl-thumb img',
			array(
				'image'                 => true,
				'tag'                   => false,
				'color'                 => false,
				'padding'               => true,
				'border'                => true,
				'border_radius'         => true,
				'typography'            => false,
				'size'                  => true,
				'show_hide_button'      => apply_filters(
					'rce_show_hide_button_style_tab',
					array(
						RCE_FIELD_PREFIX . 'layout' => array( 'team', 'testimonial' ),
					)
				),
			)
		);

		rce_common_controls_section(
			$this,
			'rating_icon',
			__( 'Rating icon', 'responsive-owl-carousel-elementor' ),
			'.owl-rating-icon',
			array(
				'icon'       => true,
				'font_size'  => true,
				'tag'        => false,
				'typography' => false,
				'condition'        => apply_filters(
					'rce_rating_condition_style_tab',
					array(
						RCE_FIELD_PREFIX . 'layout' => array( 'testimonial' ),
					)
				),
			)
		);

		rce_common_controls_section(
			$this,
			'quote_icon',
			__( 'Quote icon', 'responsive-owl-carousel-elementor' ),
			'.owl-quote-icon',
			array(
				'icon'         => true,
				'font_size'    => true,
				'tag'          => false,
				'typography'   => false,
				'hide_default' => 'yes',
				'default'      => array(
					'library' => 'solid',
					'value'   => 'fas fa-quote-left',
				),
				'condition'    => array(
					RCE_FIELD_PREFIX . 'layout' => array( 'testimonial' ),
				),
			)
		);

		rce_common_controls_section(
			$this,
			'social_icon',
			__( 'Social icon', 'responsive-owl-carousel-elementor' ),
			'.owl-social-icon a',
			array(
				'font_size'               => true,
				'color'                   => true,
				'hover_color'             => true,
				'hover_background'        => true,
				'tag'                     => false,
				'typography'              => false,
				'border'                  => true,
				'padding'                 => true,
				'size'                    => true,
				'width_default'           => 30,
				'height_default'          => 30,
				'border_radius'           => true,
				'background'              => true,
				'hover_animation'         => true,
				'hover_animation_default' => 'bob',
				'condition'               => array(
					RCE_FIELD_PREFIX . 'layout' => array( 'team' ),
				),
			)
		);

		rce_common_controls_section(
			$this,
			'navigation',
			__( 'Navigation', 'responsive-owl-carousel-elementor' ),
			'.owl-nav i',
			array(
				'tag'                => false,
				'background'         => true,
				'typography'         => true,
				'hide'               => false,
				'condition'          => array(
					RCE_FIELD_PREFIX . 'show_nav' => 'yes'
				),
			)
		);

		rce_common_controls_section(
			$this,
			'dots',
			__( 'Bullets', 'responsive-owl-carousel-elementor' ),
			'.owl-dot span',
			array(
				'tag'                => false,
				'color'              => false,
				'background'         => true,
				'size'               => true,
				'width_default'      => 10,
				'height_default'     => 10,
				'typography'         => false,
				'hide'               => false,
				'condition'          => array(
					RCE_FIELD_PREFIX . 'show_dots' => 'yes' ,
				),
			)
		);
	}

	/**
	 * Render oEmbed widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		// Validate layout. Prevents path traversal attack.
		$layout        = sanitize_key( $this->get_carousel_settings( 'layout' ) );
		$valid_layouts = array_keys( rce_get_carousel_layouts() );

		if ( ! in_array( $layout, $valid_layouts, true ) ) {
			$layout = 'basic';
		}

		// Validate layout style.
		$layout_style = sanitize_key( $this->get_carousel_settings( 'layout_' . $layout ) ?? 'one' );
		$valid_styles = array_keys( rce_get_carousel_layout_styles( $layout ) );

		if ( ! in_array( $layout_style, $valid_styles, true ) ) {
			$layout_style = 'one';
		}

		$template_path = RCE_TEMPLATES . sanitize_file_name( $layout ) . '/' . sanitize_file_name( $layout_style ) . '.php';

		/**
		 * Filter carousel template.
		 *
		 * @since 1.2.4
		 */
		$template = apply_filters( 'rce_locate_template', $template_path, $layout, $layout_style, $settings, RCE_FIELD_PREFIX );

		if ( ! file_exists( $template ) ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_trigger_error
				trigger_error( 'RCE: template not found: ' . esc_html( $template ), E_USER_WARNING );
			}
			return;
		}

		// Guard against path traversal injected via rce_locate_template filter.
		$real_template = realpath( $template );
		$allowed_roots = array_filter( array(
			realpath( RCE_TEMPLATES ),
			realpath( get_template_directory() . '/rce' ),
			defined( 'RCE_TEMPLATES_PRO' ) ? realpath( RCE_TEMPLATES_PRO ) : null,
		) );

		$is_allowed = false;
		foreach ( $allowed_roots as $root ) {
			if ( $root && strpos( $real_template, $root ) === 0 ) {
				$is_allowed = true;
				break;
			}
		}

		if ( ! $real_template || ! $is_allowed ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_trigger_error
				trigger_error( 'RCE: template path rejected (outside allowed roots): ' . esc_html( $template ), E_USER_WARNING );
			}
			return;
		}

		// Cache frequently used settings.
		$get = function ( $key ) {
			return $this->get_carousel_settings( $key );
		};

		$equal_height    = $get( 'equal_height' );
		$show_nav        = $get( 'show_nav' );
		$show_nav_tablet = $get( 'show_nav_tablet' );
		$show_nav_mobile = $get( 'show_nav_mobile' );

		$item_hover_animation       = $get( 'items_single_hover_animation' );
		$social_hover_animation     = $get( 'social_icon_hover_animation' );

		$item_hover_animation_class = ! empty( $item_hover_animation ) ? 'elementor-animation-' . $item_hover_animation : '';

		$social_icon_hover_animation_class = ! empty( $social_hover_animation ) ? 'elementor-animation-' . $social_hover_animation : '';

		// Gap handling.
		$gap         = $get( 'items_single_gap' );
		$gap_tablet  = $get( 'items_single_gap_tablet' );
		$gap_mobile  = $get( 'items_single_gap_mobile' );

		$settings_js = array(
			'field_prefix'           => RCE_FIELD_PREFIX,
			'layout'                 => $layout,
			'rtl'                    => $get( 'rtl' ),
			'items_count'            => $get( 'items_count' ),
			'items_count_tablet'     => $get( 'items_count_tablet' ),
			'items_count_mobile'     => $get( 'items_count_mobile' ),
			'items_slideby'          => $get( 'items_slideby' ),
			'items_slideby_tablet'   => $get( 'items_slideby_tablet' ),
			'items_slideby_mobile'   => $get( 'items_slideby_mobile' ),
			'margin'                 => ( is_array( $gap ) && isset( $gap['size'] ) ) ? $gap['size'] : 10,
			'margin_tablet'          => ( is_array( $gap_tablet ) && isset( $gap_tablet['size'] ) ) ? $gap_tablet['size'] : 0,
			'margin_mobile'          => ( is_array( $gap_mobile ) && isset( $gap_mobile['size'] ) ) ? $gap_mobile['size'] : 0,
			'nav'                    => $show_nav,
			'nav_tablet'             => $show_nav_tablet,
			'nav_mobile'             => $show_nav_mobile,
			'dots'                   => $get( 'show_dots' ),
			'dots_tablet'            => $get( 'show_dots_tablet' ),
			'dots_mobile'            => $get( 'show_dots_mobile' ),
			'autoplay'               => $get( 'autoplay' ),
			'autoplay_timeout'       => $get( 'autoplay_timeout' ),
			'autoplay_hover_pause'   => $get( 'autoplay_hover_pause' ),
			'animate_in'             => $get( 'animate_in' ),
			'animate_out'            => $get( 'animate_out' ),
			'rewind'                 => $get( 'rewind' ),
			'loop'                   => $get( 'enable_loop' ),
			'loop_tablet'            => $get( 'enable_loop_tablet' ),
			'loop_mobile'            => $get( 'enable_loop_mobile' ),
			'smart_speed'            => $get( 'smart_speed' ),
			'lazyLoad'               => $get( 'lazyLoad' ),
			'auto_height'            => $get( 'auto_height' ),
			'mouse_drag'             => $get( 'mouse_drag' ),
			'touch_drag'             => $get( 'touch_drag' ),
		);

		$this->add_render_attribute(
			'carousel-options',
			array(
				'id'           => 'rce-carousel-' . $this->get_id(),
				'class'        => implode(
					' ',
					array(
						'owl-carousel',
						'owl-theme',
						'js-rce-carousel',
						'rce-carousel',
						'rce-carousel-' . $layout,
						'rce-carousel-' . $layout . '-' . $layout_style,
					)
				),
				'data-options' => wp_json_encode( $settings_js ),
			)
		);

		// Wrapper classes.
		$wrapper_classes = array(
			'js-rce-carousel-container',
			'rce-carousel-container',
			'rce-carousel-' . $this->get_id(),
		);

		if ( $equal_height === 'yes' ) {
			$wrapper_classes[] = 'rce-carousel-equal-height';
		}

		if ( $show_nav !== 'yes' ) {
			$wrapper_classes[] = 'rce-carousel-no-nav';
		}

		if ( $show_nav_tablet !== 'yes' ) {
			$wrapper_classes[] = 'rce-carousel-no-nav-tablet';
		}

		if ( $show_nav_mobile !== 'yes' ) {
			$wrapper_classes[] = 'rce-carousel-no-nav-mobile';
		}

		// Inline styles.
		rce_inline_style( $layout . '/' . 'index' );
		rce_inline_style( $layout . '/' . $layout_style );

		echo '<div class="' . esc_attr( implode( ' ', $wrapper_classes ) ) . '">';
		echo '<div ' . wp_kses_data( $this->get_render_attribute_string( 'carousel-options' ) ) . '>';
		require $template;
		echo '</div></div>';
	}

	/**
	 * Get Settings.
	 *
	 * @param string $key required. The key of the requested setting.
	 *
	 * @return string A single value.
	 *
	 * @since  1.0.0
	 */
	private function get_carousel_settings( $key ) {
		return $this->get_settings( RCE_FIELD_PREFIX . ( $key ?? '' ) );
	}
}

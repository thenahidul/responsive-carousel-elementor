<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
/**
 * @var array  $settings
 * @var array  $item
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'image_hide' ] ?? false;

if ( $is_hidden ) {
	return;
}

$image_size_key = RCE_FIELD_PREFIX . 'thumbnail'; // just the field id

// Inject repeater image into a temporary settings key so Elementor Group_Control_Image_Size can render it properly.
$_settings                  = $settings;
$_settings['current_image'] = $item['item_image'];
?>
<div class="owl-thumb">
    <?php echo wp_kses_post( rce_get_img_with_size( $_settings, $image_size_key, 'current_image', $this ) ); ?>
</div>

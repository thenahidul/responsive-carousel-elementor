<?php
/**
 * @var array  $settings
 * @var array  $item
 * @var string $social_icon_hover_animation_class
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'social_icon_hide' ] ?? false;

if ( $is_hidden ) {
	return;
}

$options = array( 'class' => $social_icon_hover_animation_class ?? '' );
?>
<div class="owl-social-icon">
    <?php echo rce_get_social_icons( $this, $item, $options ); ?>
</div>

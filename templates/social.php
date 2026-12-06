<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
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
    <?php echo rce_get_social_icons( $this, $item, $options ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML is sanitized inside rce_get_social_icons(). ?>
</div>

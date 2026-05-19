<?php
/**
 * @var array  $settings
 * @var array  $item
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'quote_icon_hide' ] ?? true;

if ( $is_hidden ) {
	return;
}

$icon = $settings[ RCE_FIELD_PREFIX . 'quote_icon' ] ?? array( 'library' => 'solid', 'value' => 'fas fa-quote-left' );
?>
<div class="owl-quote-icon">
    <?php echo rce_get_rendered_icons( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>

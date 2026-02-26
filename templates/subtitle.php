<?php
/**
 * @var array  $settings
 * @var array  $item
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'subtitle_hide' ] ?? false;

if ( $is_hidden ) {
	return;
}

$html_tag = $settings[ RCE_FIELD_PREFIX . 'subtitle_tag' ] ?? 'h5';
$text     = $item['item_subtitle'] ?? '';
$attrs    = array(
	'class'        => 'owl-subtitle',
	'data-setting' => 'item_subtitle',
);

echo wp_kses_post( rce_get_text_with_tag( $html_tag, $text, $attrs, $this ) );

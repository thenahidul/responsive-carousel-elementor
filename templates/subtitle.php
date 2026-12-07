<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
/**
 * @var array  $settings
 * @var array  $item
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'subtitle_hide' ] ?? false;
$text      = $item['item_subtitle'] ?? '';

if ( $is_hidden ) {
	return;
}

$html_tag = $settings[ RCE_FIELD_PREFIX . 'subtitle_tag' ] ?? 'h5';
$attrs    = array(
	'class'        => 'owl-subtitle',
	'data-setting' => 'item_subtitle',
);

echo wp_kses_post( rce_get_text_with_tag( $html_tag, $text, $attrs, $this ) );

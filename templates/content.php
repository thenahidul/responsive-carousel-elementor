<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
/**
 * @var array  $settings
 * @var array  $item
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'content_hide' ] ?? false;

if ( $is_hidden ) {
	return;
}

$html_tag = $settings[ RCE_FIELD_PREFIX . 'content_tag' ] ?? 'p';
$text     = $item['item_content'] ?? '';
$attrs    = array(
	'class'        => 'owl-content',
	'data-setting' => 'item_content',
);

echo wp_kses_post( rce_get_text_with_tag( $html_tag, $text, $attrs, $this ) );

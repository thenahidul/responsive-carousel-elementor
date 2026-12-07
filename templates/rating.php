<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
/**
 * @var array  $settings
 * @var array  $item
 */

defined( 'ABSPATH' ) || exit;

$is_hidden = $settings[ RCE_FIELD_PREFIX . 'rating_icon_hide' ] ?? false;

if ( $is_hidden ) {
	return;
}

$icon         = $settings[ RCE_FIELD_PREFIX . 'rating_icon' ] ?? array( 'library' => 'eicons', 'value' => 'eicon-star' );
$rating_count = $item['item_rating']['size'] ?? 5;
?>
<div class="owl-rating-icon">
    <?php echo rce_get_rendered_icons( $icon, $rating_count ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>

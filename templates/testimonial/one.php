<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
/**
 * @var array  $settings
 * @var string $item_hover_animation_class
 */

defined( 'ABSPATH' ) || exit;

$items = $settings['items_list'] ?? array();

if ( empty( $items ) || ! is_array( $items ) ) {
	return;
}

$item_count = 0;
foreach ( $items as $item ) : ?>
	<?php
	$link_start = '';
	$link_end   = '';
	if ( ! empty( $item['item_url']['url'] ) ) {
		$link_html  = rce_get_item_link( $this, $item, $item_count );
		$link_start = $link_html[0] ?? '';
		$link_end   = $link_html[1] ?? '';
	}
	$item_count++;
	?>
	<div class="item carousel-item-<?php echo esc_attr( $item['_id'] . ' ' . $item_hover_animation_class ); ?>">
		<?php
		echo wp_kses_post( $link_start );
		require RCE_TEMPLATES . 'thumbnail.php';
		require RCE_TEMPLATES . 'quote.php';
		require RCE_TEMPLATES . 'content.php';
		require RCE_TEMPLATES . 'rating.php';
		require RCE_TEMPLATES . 'title.php';
		require RCE_TEMPLATES . 'subtitle.php';
		echo wp_kses_post( $link_end );
		?>
	</div>
<?php
endforeach;

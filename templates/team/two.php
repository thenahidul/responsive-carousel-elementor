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
foreach ( $items as $item ) :
	$item_id = $item['_id'] ?? '';

	$class = sprintf(
		'item carousel-item-%1$s %2$s js-carousel-item',
		$item_id,
		$item_hover_animation_class
	);

	// Default overlay wrapper (non-link case).
	$link_start = '<div class="owl-overlay">';
	$link_end   = '</div>';

	// If URL exists, replace overlay wrapper with anchor.
	if ( ! empty( $item['item_url']['url'] ) ) {
		$link_html  = rce_get_item_link(
			$this,
			$item,
			$item_count,
			'owl-overlay'
		);
		$link_start = $link_html[0] ?? '';
		$link_end   = $link_html[1] ?? '';
	}
	?>
    <div class="<?php echo esc_attr( $class ); ?>">
		<?php echo wp_kses_post( $link_start ); ?>
		<?php require RCE_TEMPLATES . 'thumbnail.php'; ?>
		<?php echo wp_kses_post( $link_end ); ?>
        <div class="owl-team-footer">
			<?php
			require RCE_TEMPLATES . 'title.php';
			require RCE_TEMPLATES . 'subtitle.php';
			require RCE_TEMPLATES . 'social.php';
			?>
        </div>
    </div>
	<?php
	$item_count++;
endforeach;

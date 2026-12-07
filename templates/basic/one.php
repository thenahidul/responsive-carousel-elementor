<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Existing global variable names are retained for backward compatibility.
/**
 * @var array  $settings
 * @var string $item_hover_animation_class
 * @var string $field_prefix
 */

defined( 'ABSPATH' ) || exit;

$items = $settings['items_list'] ?? array();

if ( empty( $items ) || ! is_array( $items ) ) {
	return;
}

$lightbox_enabled = ! empty( $settings[ RCE_FIELD_PREFIX . 'lightbox' ] );

$item_count = 0;
foreach ( $items as $item ) :
	$item_id = $item['_id'] ?? '';

	$class = sprintf(
		'item carousel-item-%1$s %2$s',
		$item_id,
		$item_hover_animation_class
	);

	$link_html = array( '', '' );

	if ( ! empty( $item['item_url']['url'] ) ) {
		$link_html = rce_get_item_link( $this, $item, $item_count );
	}

	$link_start = $link_html[0] ?? '';
	$link_end   = $link_html[1] ?? '';
	?>
    <div class="<?php echo esc_attr( $class ); ?>">
		<?php if ( ! $lightbox_enabled ) : ?>
			<?php echo wp_kses_post( $link_start ); ?>
			<?php require RCE_TEMPLATES . 'thumbnail.php'; ?>
			<?php require RCE_TEMPLATES . 'content.php'; ?>
			<?php echo wp_kses_post( $link_end ); ?>
		<?php else : ?>
			<?php
			require RCE_TEMPLATES . 'thumbnail.php';
			?>
			<?php echo wp_kses_post( $link_start ); ?>
			<?php require RCE_TEMPLATES . 'content.php'; ?>
			<?php echo wp_kses_post( $link_end ); ?>
		<?php endif; ?>
    </div>
	<?php
	$item_count++;
endforeach;

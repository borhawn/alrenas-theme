<?php
/**
 * Single-product "Why clinics choose it" tiles: one icon, a benefit headline
 * and one short line each (a feature paired with what it does for the
 * clinic). Replaces the old feature-story section.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$product_id = $product->get_id();
$heading    = alrenas_get_product_meta( $product_id, 'benefits_heading' );
$items      = array_values( array_filter( (array) alrenas_get_product_meta( $product_id, 'benefit_items', array() ), static fn( $item ) => ! empty( $item['title'] ) ) );

if ( ! $items ) {
	return;
}
?>
<section class="section product-benefits">
	<div class="container">
		<div class="section-heading section-heading--center reveal">
			<?php if ( $heading ) : ?><h2><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		</div>
		<div class="benefit-grid">
			<?php foreach ( $items as $i => $item ) : ?>
				<article class="benefit-card reveal">
					<?php echo alrenas_section_icon( 'solar', $item['icon'] ?? '', $item['title'], $i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( ! empty( $item['text'] ) ) : ?><p><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

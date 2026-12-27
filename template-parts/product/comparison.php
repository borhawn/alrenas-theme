<?php
/**
 * Single-product comparison table: this device next to its closest
 * competitor, with a photo at the top of each column. Content lives in
 * inc/comparisons.php.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product || ! function_exists( 'alrenas_product_comparison' ) ) {
	return;
}

$comparison = alrenas_product_comparison( $product );
if ( ! $comparison ) {
	return;
}

$other_image = (int) get_option( 'alrenas_compare_image_' . $product->get_slug(), 0 );
?>
<section class="section product-comparison" id="comparison">
	<div class="container">
		<h2 class="reveal" id="product-comparison-title"><?php echo esc_html( $comparison['heading'] ); ?></h2>
		<?php if ( ! empty( $comparison['lead'] ) ) : ?><p class="compare-lead reveal"><?php echo esc_html( $comparison['lead'] ); ?></p><?php endif; ?>
		<div class="compare-scroll reveal" role="region" aria-labelledby="product-comparison-title" tabindex="0">
			<table class="compare-table">
				<thead>
					<tr>
						<td></td>
						<th scope="col" class="is-own">
							<span class="compare-photo"><?php echo $product->get_image( 'medium_large', array( 'sizes' => '(max-width: 640px) 140px, 220px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?></span>
							<?php echo esc_html( $product->get_name() ); ?>
						</th>
						<th scope="col">
							<span class="compare-photo<?php echo $other_image ? '' : ' is-empty'; ?>"><?php echo $other_image ? wp_get_attachment_image( $other_image, 'medium_large', false, array( 'sizes' => '(max-width: 640px) 140px, 220px' ) ) : ''; ?></span>
							<?php echo esc_html( $comparison['competitor'] ); ?>
						</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $comparison['rows'] as $row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $row[0] ); ?></th>
							<td class="is-own"><strong class="compare-win"><?php echo esc_html( $row[1] ); ?></strong><?php if ( ! empty( $row[3] ) ) : ?><span class="compare-benefit"><?php echo esc_html( $row[3] ); ?></span><?php endif; ?></td>
							<td><?php echo esc_html( $row[2] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

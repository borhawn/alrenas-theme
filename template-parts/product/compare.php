<?php
/**
 * Single-product comparison: the Alrenas systems side by side, with this
 * product's column highlighted. The same table appears on /products/.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$table = alrenas_compare_table_html( $product->get_id() );

if ( ! $table ) {
	return;
}
?>
<section class="section product-compare" id="compare">
	<div class="container">
		<div class="section-heading reveal">
			<h2><?php echo esc_html( __( 'Compare Alrenas balance systems: Al Balance Stabilometric, Al Balance DYN and SBT', 'alrenas' ) ); ?></h2>
		</div>
		<?php echo $table; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in alrenas_compare_table_html(). ?>
	</div>
</section>

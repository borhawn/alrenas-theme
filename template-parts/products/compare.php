<?php
/**
 * Products page comparison: every Alrenas system side by side
 * (cells from each product's "Alrenas: Comparison table" box).
 *
 * @package Alrenas
 */

if ( ! function_exists( 'alrenas_compare_table_html' ) ) {
	return;
}

$table = alrenas_compare_table_html( 0 );

if ( ! $table ) {
	return;
}
?>
<section class="section product-compare" id="compare">
	<div class="container">
		<div class="section-heading reveal">
			<h2><?php esc_html_e( 'Compare Alrenas balance systems side by side', 'alrenas' ); ?></h2>
		</div>
		<?php echo $table; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in alrenas_compare_table_html(). ?>
	</div>
</section>

<?php
/**
 * Homepage "Rehabilitation systems" section.
 *
 * Three admin-configured slots (Site Content > Home — Products Section),
 * each pointing at a WooCommerce product for its link + photo, with an
 * editable short line. Side by side so the range can be compared at a glance;
 * the fuller text and tags are on the Products page.
 *
 * @package Alrenas
 */

$eyebrow       = alrenas_get_site_content( 'home_products_eyebrow', esc_html__( 'Rehabilitation systems', 'alrenas' ) );
$heading       = alrenas_get_site_content( 'home_products_heading', esc_html__( 'Purpose-built devices for balance, mobility and recovery.', 'alrenas' ) );
$lead          = alrenas_get_site_content( 'home_products_lead', esc_html__( 'Choose a system based on the patient group, treatment goals and level of support required.', 'alrenas' ) );
$product_slots = alrenas_get_site_content( 'home_products', array() );

$rows = array();

for ( $index = 1; $index <= 3; $index++ ) {
	$slot       = isset( $product_slots[ $index ] ) ? $product_slots[ $index ] : array();
	$product_id = isset( $slot['product_id'] ) ? (int) $slot['product_id'] : 0;

	if ( ! $product_id || 'publish' !== get_post_status( $product_id ) ) {
		continue;
	}

	$description = isset( $slot['description'] ) ? $slot['description'] : '';

	$rows[] = array(
		'permalink' => get_permalink( $product_id ),
		'device'    => alrenas_product_device( $product_id, '(max-width: 640px) 80vw, 330px' ),
		'title'     => get_the_title( $product_id ),
		'summary'   => ! empty( $slot['summary'] ) ? $slot['summary'] : $description,
	);
}

if ( ! $rows ) {
	return;
}
?>
<section class="section products" id="products" aria-labelledby="home-products-title">
	<div class="container products-head reveal">
		<div>
			<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h2 id="home-products-title"><?php echo esc_html( $heading ); ?></h2>
		</div>
		<?php if ( $lead ) : ?><p><?php echo esc_html( $lead ); ?></p><?php endif; ?>
	</div>

	<div class="container product-tiles">
		<?php foreach ( $rows as $row ) : ?>
			<article class="product-tile reveal">
				<?php echo $row['device']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- thumbnail and fixed SVG markup. ?>
				<h3><?php echo esc_html( $row['title'] ); ?></h3>
				<p><?php echo esc_html( $row['summary'] ); ?></p>
				<a class="text-link stretched-link" href="<?php echo esc_url( $row['permalink'] ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'View product: %s', 'alrenas' ), $row['title'] ) ); ?>">
					<?php esc_html_e( 'View product', 'alrenas' ); ?> <span aria-hidden="true">→</span>
				</a>
			</article>
		<?php endforeach; ?>
	</div>
</section>

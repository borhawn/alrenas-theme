<?php
/**
 * Phone-only sticky quote bar: appears once the hero buttons scroll away.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$image_id = $product->get_image_id();
?>
<div class="product-sticky-cta" data-sticky-cta hidden>
	<span><?php echo esc_html( $product->get_name() ); ?></span>
	<a href="#inquiry" class="btn btn-primary" data-quote-trigger data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" data-product-name="<?php echo esc_attr( $product->get_name() ); ?>" data-product-image="<?php echo esc_url( $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : wc_placeholder_img_src( 'thumbnail' ) ); ?>"><?php echo esc_html( alrenas_get_site_content( 'sp_primary_label', __( 'Get a Quote', 'alrenas' ) ) ); ?></a>
</div>

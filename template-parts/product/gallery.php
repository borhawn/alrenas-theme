<?php
/**
 * Single-product gallery -- reuses WooCommerce's native product image +
 * gallery images (set in the usual "Product image"/"Product gallery"
 * boxes on the product editor). No new fields needed.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

// The main image is often added to the gallery too; show each picture once.
$image_ids = array_values( array_unique( array_filter( array_map( 'intval', array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) ) ) );

// Showcase pages open with the cutout in the hero, so the gallery starts with the photos.
$showcase = alrenas_showcase( $product );
if ( $showcase && count( $image_ids ) > 1 ) {
	$image_ids = array_values( array_diff( $image_ids, array( (int) $product->get_image_id() ) ) );
}

if ( ! $image_ids ) {
	return;
}

$images = array();
foreach ( $image_ids as $image_id ) {
	$url = wp_get_attachment_image_url( $image_id, 'large' );
	if ( $url ) {
		$images[] = array(
			'id'  => $image_id,
			'url' => $url,
			'alt' => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
		);
	}
}

if ( ! $images ) {
	return;
}

$eyebrow = alrenas_get_site_content( 'sp_gallery_eyebrow', esc_html__( 'Product gallery', 'alrenas' ) );
$heading = alrenas_get_product_meta( $product->get_id(), 'gallery_heading', esc_html__( 'See the system in detail.', 'alrenas' ) );
$lead    = alrenas_get_product_meta( $product->get_id(), 'gallery_lead', esc_html__( 'Product, clinical use and software views from the current system.', 'alrenas' ) );
if ( $showcase ) {
	$heading = $showcase['headings']['gallery'];
	$lead    = '';
}
?>
<section class="section product-gallery-section">
	<div class="container gallery-heading reveal">
		<div><span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span><h2><?php echo esc_html( $heading ); ?></h2></div>
		<?php if ( $lead ) : ?><p><?php echo esc_html( $lead ); ?></p><?php endif; ?>
	</div>
	<div class="container product-gallery slider-gallery reveal" data-product-gallery>
		<div class="gallery-stage" data-slider>
			<div class="gallery-track">
				<?php foreach ( $images as $i => $image ) : ?>
					<?php
					$slide_alt = $image['alt'] ? $image['alt'] : $product->get_name();
					$slide_fit = alrenas_slide_fit( $image['id'] );
					?>
					<button class="gallery-slide <?php echo esc_attr( $slide_fit['class'] ); ?>" type="button" data-gallery-open aria-label="<?php echo esc_attr( sprintf( /* translators: %d: image number */ __( 'Open image %d', 'alrenas' ), $i + 1 ) ); ?>">
						<?php
						echo $slide_fit['backdrop']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in alrenas_slide_fit().
						// Only the first slide loads up front; product.js loads each neighbour as it comes close.
						echo wp_get_attachment_image(
							$image['id'],
							'large',
							false,
							array(
								'alt'     => $slide_alt,
								'sizes'   => '(max-width: 1290px) 100vw, 1240px',
								'loading' => 0 === $i ? 'eager' : 'lazy',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- self-escaping.
						?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $images ) > 1 ) : ?>
				<div class="gallery-arrows">
					<button class="gallery-arrow" type="button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous image', 'alrenas' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
					<button class="gallery-arrow" type="button" data-slider-next aria-label="<?php esc_attr_e( 'Next image', 'alrenas' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( count( $images ) > 1 ) : ?>
			<div class="gallery-thumbs">
				<?php foreach ( $images as $i => $image ) : ?>
					<?php $thumb_alt = $image['alt'] ? $image['alt'] : $product->get_name(); ?>
					<button class="gallery-thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: image number, 2: image description */ __( 'Show image %1$d: %2$s', 'alrenas' ), $i + 1, $thumb_alt ) ); ?>" data-gallery-src="<?php echo esc_url( $image['url'] ); ?>" data-gallery-alt="<?php echo esc_attr( $thumb_alt ); ?>"><?php
						echo wp_get_attachment_image(
							$image['id'],
							'thumbnail',
							false,
							array(
								'alt'     => '',
								'sizes'   => '64px',
								'loading' => 'lazy',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- self-escaping.
					?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="gallery-lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Product image', 'alrenas' ); ?>">
	<button class="lightbox-close" type="button" data-lightbox-close aria-label="<?php esc_attr_e( 'Close image', 'alrenas' ); ?>">&times;</button>
	<?php if ( count( $images ) > 1 ) : ?>
		<button class="lightbox-nav lightbox-prev" type="button" data-lightbox-prev aria-label="<?php esc_attr_e( 'Previous image', 'alrenas' ); ?>">&lsaquo;</button>
	<?php endif; ?>
	<img src="" alt="" data-lightbox-image>
	<?php if ( count( $images ) > 1 ) : ?>
		<button class="lightbox-nav lightbox-next" type="button" data-lightbox-next aria-label="<?php esc_attr_e( 'Next image', 'alrenas' ); ?>">&rsaquo;</button>
	<?php endif; ?>
</div>

<?php
/**
 * Single-product YouTube video section.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$embed_url = alrenas_get_youtube_embed_url( alrenas_get_product_meta( $product->get_id(), 'video_url' ) );

if ( ! $embed_url ) {
	return;
}

$eyebrow = alrenas_get_site_content( 'sp_video_eyebrow', esc_html__( 'See it in action', 'alrenas' ) );
$heading = alrenas_get_site_content( 'sp_video_heading', esc_html__( 'Watch the system in a clinical setting.', 'alrenas' ) );
$showcase = alrenas_showcase( $product );
$heading  = $showcase['headings']['video'] ?? $heading;
$poster   = isset( $showcase['video_poster'] ) ? alrenas_media_id( $showcase['video_poster'] ) : 0;
?>
<section class="section product-video">
	<div class="container">
		<div class="video-heading reveal">
			<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h2><?php echo esc_html( $heading ); ?></h2>
		</div>
		<div class="video-embed reveal">
			<?php if ( $poster ) : // The player loads on click (assets/js/product.js); without JavaScript the link opens YouTube. ?>
			<a class="video-poster" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . basename( $embed_url ) ); ?>" target="_blank" rel="noopener" data-video-play="<?php echo esc_url( add_query_arg( array( 'autoplay' => 1, 'playsinline' => 1, 'rel' => 0 ), $embed_url ) ); ?>" data-video-title="<?php echo esc_attr( $product->get_name() ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'Play the %s video', 'alrenas' ), $product->get_name() ) ); ?>">
				<?php echo wp_get_attachment_image( $poster, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 1000px) 92vw, 960px', 'alt' => '' ) ); ?>
				<span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
			</a>
			<?php else : ?>
			<iframe src="<?php echo esc_url( $embed_url ); ?>" title="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
/**
 * Single-product software showcase: an admin-managed, add/remove-able set
 * of software screens (title, description, 16:9 screenshot). Only the
 * section's own eyebrow is fixed; its title and description come from
 * whichever screen is currently selected. Title/description sit on the
 * left; on the right the screens use the same slider gallery as the
 * product images (a blue panel, a sliding track the visitor can drag,
 * arrows on its sides, a strip of every thumbnail). Thumbnails switch
 * the copy through the theme's generic [data-tabs] handler; product.js
 * moves the slider to match and runs the autoplay. Renders fine with just one screen and no strip.
 * A screen can be a screenshot or a short muted clip with a poster (the
 * poster doubles as its thumbnail); only the active screen's clip plays.
 * Screen titles are H3s under the section's eyebrow.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$product_id = $product->get_id();
$eyebrow    = alrenas_get_product_meta( $product_id, 'software_eyebrow' );
$raw_items  = alrenas_get_product_meta( $product_id, 'software_items', array() );

$items = array();
foreach ( $raw_items as $item ) {
	if ( ! empty( $item['title'] ) ) {
		$items[] = $item;
	}
}

if ( ! $items ) {
	return;
}

// When the workflow section already shows the games and tests as clip cards,
// this showcase would repeat them, so it only appears on pages without clips.
foreach ( (array) alrenas_get_product_meta( $product_id, 'workflow_tabs', array() ) as $tab ) {
	if ( alrenas_workflow_tab_clips( $tab ) ) {
		return;
	}
}
?>
<section class="section product-software" id="software">
	<div class="container">
		<div class="showcase-tabs" data-tabs data-software-autoplay="5000">
			<div class="showcase-layout reveal">
				<div class="showcase-copy">
					<?php foreach ( $items as $i => $item ) : ?>
						<div class="showcase-fade" data-panel="sw-<?php echo esc_attr( $i ); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?>>
							<h3><?php echo esc_html( $item['title'] ); ?></h3>
							<?php if ( ! empty( $item['description'] ) ) : ?><p><?php echo esc_html( $item['description'] ); ?></p><?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="showcase-visual slider-gallery">
					<div class="gallery-stage" data-slider>
						<div class="gallery-track">
							<?php foreach ( $items as $i => $item ) : ?>
								<?php
								$image_id  = ! empty( $item['image_id'] ) ? (int) $item['image_id'] : 0;
								$slide_fit = $image_id ? alrenas_slide_fit( $image_id, $item['poster_id'] ?? 0 ) : array( 'class' => '', 'backdrop' => '' );
								?>
								<div class="gallery-slide <?php echo esc_attr( $slide_fit['class'] ); ?>">
									<?php
									echo $slide_fit['backdrop']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in alrenas_slide_fit().
									if ( $image_id ) {
										echo alrenas_product_media_html( $image_id, $item['poster_id'] ?? 0, 'large', array( 'loading' => 0 === $i ? 'eager' : 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- self-escaping.
									}
									?>
								</div>
							<?php endforeach; ?>
						</div>
						<?php if ( count( $items ) > 1 ) : ?>
							<div class="gallery-arrows">
								<button class="gallery-arrow" type="button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous screen', 'alrenas' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
								<button class="gallery-arrow" type="button" data-slider-next aria-label="<?php esc_attr_e( 'Next screen', 'alrenas' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( count( $items ) > 1 ) : ?>
						<div class="gallery-thumbs" role="tablist" aria-label="<?php echo esc_attr( $product->get_name() ); ?> software">
							<?php foreach ( $items as $i => $item ) : ?>
								<?php $image_id = alrenas_product_media_thumb_id( $item['image_id'] ?? 0, $item['poster_id'] ?? 0 ); ?>
								<button class="gallery-thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $item['title'] ); ?>" data-tab="sw-<?php echo esc_attr( $i ); ?>"><?php echo $image_id ? wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'alt' => '', 'sizes' => '64px', 'loading' => 'lazy' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- self-escaping. ?></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Single-product feature blocks: one block per selling point (the gamified
 * training, the dynamic platform, the touchscreen, patient profiles, the
 * SBT's standing support...). Each block is a plain descriptive heading, a
 * one-line subtitle, short fact bullets, an optional level scale
 * ("label | text" lines) and a photo or muted clip. Blocks alternate sides.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$blocks = array_values( array_filter( (array) alrenas_get_product_meta( $product->get_id(), 'feature_blocks', array() ), static fn( $b ) => ! empty( $b['heading'] ) ) );

foreach ( $blocks as $i => $block ) :
	$points   = array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) ( $block['points'] ?? '' ) ) ) );
	$scale    = array();
	foreach ( preg_split( '/\r?\n/', (string) ( $block['scale'] ?? '' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' !== $parts[0] ) {
			$scale[] = $parts;
		}
	}
	$media_id = (int) ( $block['media_id'] ?? 0 );
	// Upright or square photos (cut-out device shots) are shown whole.
	$meta     = $media_id ? wp_get_attachment_metadata( $media_id ) : array();
	$upright  = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && $meta['width'] / $meta['height'] < 1.2;
	?>
	<section class="section product-feature<?php echo 1 === $i % 2 ? ' product-feature--flip' : ''; ?>">
		<div class="container product-feature-grid<?php echo $media_id ? '' : ' product-feature-grid--text'; ?>">
			<div class="product-feature-copy reveal">
				<h2><?php echo esc_html( $block['heading'] ); ?></h2>
				<?php if ( ! empty( $block['text'] ) ) : ?><p class="product-feature-lead"><?php echo esc_html( $block['text'] ); ?></p><?php endif; ?>
				<?php if ( $points ) : ?>
					<ul class="product-feature-points">
						<?php foreach ( $points as $point ) : ?><li><?php echo alrenas_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?><span><?php echo esc_html( $point ); ?></span></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $scale ) : ?>
					<ol class="product-feature-scale" style="--steps:<?php echo (int) count( $scale ); ?>">
						<?php foreach ( $scale as $n => $step ) : ?>
							<li style="--step:<?php echo (int) $n + 1; ?>"><strong><?php echo esc_html( $step[0] ); ?></strong><?php if ( ! empty( $step[1] ) ) : ?><span><?php echo esc_html( $step[1] ); ?></span><?php endif; ?></li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>
			<?php if ( $media_id ) : ?>
				<div class="product-feature-media<?php echo $upright ? ' product-feature-media--contain' : ''; ?> reveal">
					<?php echo alrenas_product_media_html( $media_id, (int) ( $block['poster_id'] ?? 0 ), 'large', array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- self-escaping. ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endforeach;

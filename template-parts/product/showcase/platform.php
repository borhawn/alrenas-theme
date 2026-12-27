<?php
/**
 * Showcase: the moving platform up close. The plate in the photo tilts with the visitor's controls (assets/js/platform-demo.js, tied to this exact photo). Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['platform'] ?? array();
if ( ! $section ) {
	return;
}
$plate = get_theme_file_uri( 'assets/images/al-balance-plate.webp' );
wp_enqueue_script( 'alrenas-platform-demo' );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show-platform" id="platform">
	<div class="container">
		<?php if ( ! empty( $args['chapter'] ) ) : ?>
			<?php echo $args['chapter']; ?>
		<?php else : ?>
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<?php endif; ?>
		<div class="show-platform-grid reveal" data-platform-demo>
			<div class="show-platform-photo"><div class="platform-scene">
				<?php echo alrenas_showcase_photo( $section['photo'], '(max-width: 860px) 130vw, 1100px' ); ?>
				<canvas data-demo-canvas data-art="<?php echo esc_url( $plate ); ?>" aria-hidden="true"></canvas>
			</div><span class="platform-lock" aria-hidden="true"><?php echo alrenas_icon( 'lock' ); ?><?php esc_html_e( 'Locked', 'alrenas' ); ?></span></div>
			<div class="platform-demo">
				<div><h3><?php echo esc_html( $section['try'] ); ?></h3><p><?php echo esc_html( $section['hint'] ); ?></p></div>
				<div class="platform-pad" data-demo-pad>
					<img src="<?php echo esc_url( $plate ); ?>" alt="" width="1600" height="1600" loading="lazy" draggable="false">
					<button type="button" data-demo-dot aria-label="<?php echo esc_attr( $section['dot'] ); ?>"></button>
				</div>
				<label><span><strong><?php echo esc_html( $section['tilt'] ); ?></strong><output data-demo-tilt-out>12°</output></span><span class="platform-slider"><i><?php echo alrenas_icon( 'lock' ); ?></i><input type="range" min="0" max="15" value="12" data-demo-tilt data-locked="<?php esc_attr_e( 'Locked', 'alrenas' ); ?>"></span></label>
				<label><span><strong><?php echo esc_html( $section['resist'] ); ?></strong><output data-demo-resist-out>10 / 50</output></span><span class="platform-slider"><i></i><input type="range" min="1" max="50" value="10" data-demo-resist></span></label>
			</div>
		</div>
		<div class="show-details reveal">
			<?php foreach ( $section['items'] as $item ) : ?>
				<article class="show-detail"><div class="show-detail-photo" style="--focus:<?php echo esc_attr( $item['focus'] ?? '50% 50%' ); ?>"><?php echo isset( $item['clip'] ) ? alrenas_showcase_clip( $item['clip'] ) : alrenas_showcase_photo( $item['photo'], '(max-width: 640px) 60vw, (max-width: 1100px) 70vw, 480px' ); ?></div><h3><?php echo esc_html( $item['title'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
/**
 * Showcase: the moving platform up close, with its two controls to try. Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['platform'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show-platform" id="platform">
	<div class="container">
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<div class="show-platform-grid reveal">
			<div class="show-platform-photo"><?php echo alrenas_showcase_photo( $section['photo'], '(max-width: 860px) 100vw, 1100px' ); ?></div>
			<div class="platform-demo" data-platform-demo>
				<h3><?php echo esc_html( $section['try'] ); ?></h3>
				<svg viewBox="0 0 360 190" aria-hidden="true" focusable="false">
					<rect class="demo-base" x="24" y="150" width="312" height="26" rx="10"/>
					<g data-demo-pistons>
						<?php foreach ( array( 100, 260 ) as $x ) : ?>
							<line class="demo-rod" x1="<?php echo esc_attr( $x ); ?>" x2="<?php echo esc_attr( $x ); ?>" y1="140" y2="84"/>
							<rect class="demo-cylinder" x="<?php echo esc_attr( $x - 9 ); ?>" y="116" width="18" height="36" rx="5"/>
						<?php endforeach; ?>
					</g>
					<line class="demo-post" x1="180" x2="180" y1="150" y2="84"/>
					<g data-demo-disc><rect class="demo-disc" x="70" y="70" width="220" height="14" rx="7"/><rect class="demo-foot" x="136" y="56" width="34" height="14" rx="7"/><rect class="demo-foot" x="190" y="56" width="34" height="14" rx="7"/></g>
				</svg>
				<label><span><strong><?php echo esc_html( $section['tilt'][0] ); ?></strong><output data-demo-tilt-out>8°</output></span><input type="range" min="0" max="15" value="8" data-demo-tilt><small><?php echo esc_html( $section['tilt'][1] ); ?></small></label>
				<label><span><strong><?php echo esc_html( $section['resist'][0] ); ?></strong><output data-demo-resist-out>20 / 50</output></span><input type="range" min="1" max="50" value="20" data-demo-resist><small><?php echo esc_html( $section['resist'][1] ); ?></small></label>
			</div>
		</div>
		<div class="show-details reveal">
			<?php foreach ( $section['items'] as $item ) : ?>
				<article class="show-detail"><div class="show-detail-photo" style="--focus:<?php echo esc_attr( $item['focus'] ); ?>"><?php echo alrenas_showcase_photo( $item['photo'], '(max-width: 640px) 100vw, 480px' ); ?></div><h3><?php echo esc_html( $item['title'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

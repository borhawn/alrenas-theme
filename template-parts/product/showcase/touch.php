<?php
/**
 * Showcase: touchscreen games played while balance is measured. Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['touch'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show-touch" id="touchscreen">
	<div class="container">
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<div class="show-touch-grid reveal">
			<div class="show-touch-photo"><?php echo alrenas_showcase_photo( $section['photo'], '(max-width: 860px) 160vw, 1000px', $section['alt'] ); ?></div>
			<?php foreach ( $section['items'] as $item ) : ?>
				<figure class="show-clip"><div class="show-screen"><?php echo alrenas_showcase_clip( $item['clip'] ); ?></div><figcaption><strong><?php echo esc_html( $item['title'] ); ?></strong><span><?php echo esc_html( $item['text'] ); ?></span></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

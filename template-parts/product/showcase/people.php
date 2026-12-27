<?php
/**
 * Showcase: who the device is for, one photo per group. Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['people'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show--tint show-people" id="who-its-for">
	<div class="container">
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<div class="show-people-grid reveal">
			<?php foreach ( $section['items'] as $item ) : ?>
				<article class="show-person"><div class="show-person-photo" style="--focus:<?php echo esc_attr( $item['focus'] ); ?>"><?php echo alrenas_showcase_photo( $item['photo'], '(max-width: 640px) 130vw, (max-width: 1100px) 70vw, 560px', $item['alt'] ); ?></div><h3><?php echo esc_html( $item['title'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
		<p class="show-note reveal"><?php echo esc_html( $section['note'] ); ?> <a href="<?php echo esc_url( home_url( '/contact/?request=loan#inquiry' ) ); ?>"><?php echo esc_html( $section['link'] ); ?></a></p>
	</div>
</section>

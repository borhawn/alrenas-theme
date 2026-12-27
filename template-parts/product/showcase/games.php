<?php
/**
 * Showcase: a patient playing, beside screen recordings of the games (the first one is the game they play). Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['games'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show--tint show-games" id="games">
	<div class="container">
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<ul class="show-facts reveal">
			<?php foreach ( $section['facts'] as $fact ) : ?>
				<li><span class="show-icon"><?php echo alrenas_icon( $fact[0] ); ?></span><div><h3><?php echo esc_html( $fact[1] ); ?></h3><p><?php echo esc_html( $fact[2] ); ?></p></div></li>
			<?php endforeach; ?>
		</ul>
		<div class="show-games-grid reveal">
			<div class="show-games-patient"><?php echo alrenas_showcase_clip( $section['patient'] ); ?></div>
			<div class="show-games-list">
				<?php foreach ( $section['items'] as $item ) : ?>
					<article><div class="show-screen"><?php echo alrenas_showcase_clip( $item['clip'] ); ?></div><h3><?php echo esc_html( $item['title'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p></article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

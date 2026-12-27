<?php
/**
 * Showcase: patient profiles, session comparison and exports, with result screens filmed on the device. Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['records'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show-records" id="reports">
	<div class="container show-records-grid">
		<div class="show-records-copy reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p class="show-records-lead"><?php echo esc_html( $section['lead'] ); ?></p>
			<ul class="show-facts show-facts--list">
				<?php foreach ( $section['items'] as $fact ) : ?>
					<li><span class="show-icon"><?php echo alrenas_icon( $fact[0] ); ?></span><div><h3><?php echo esc_html( $fact[1] ); ?></h3><p><?php echo esc_html( $fact[2] ); ?></p></div></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="show-results reveal">
			<?php foreach ( $section['screens'] as $i => $item ) : ?>
				<figure class="show-exercise"><div class="show-screen"><?php echo alrenas_showcase_photo( $item['photo'], $i ? '(max-width: 860px) 50vw, 300px' : '(max-width: 860px) 100vw, 620px' ); ?></div><figcaption><?php echo esc_html( $item['title'] ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

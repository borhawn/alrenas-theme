<?php
/**
 * Showcase: balance games, each as a screen recording beside a patient playing it. Content: inc/showcase.php.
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
<section class="section show show--tint show-games" id="games" data-tabs>
	<div class="container">
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<div class="show-stage reveal">
			<?php foreach ( $section['items'] as $i => $item ) : ?>
				<div class="show-pair" id="game-panel-<?php echo esc_attr( $i ); ?>" role="tabpanel" aria-labelledby="game-tab-<?php echo esc_attr( $i ); ?>" data-panel="game-<?php echo esc_attr( $i ); ?>"<?php echo $i ? ' hidden' : ''; ?>>
					<div class="show-screen"><?php echo alrenas_showcase_clip( $item['clip'] ); ?></div>
					<div class="show-pair-photo"><?php echo alrenas_showcase_photo( $item['photo'], '(max-width: 860px) 100vw, 800px' ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="show-tabs reveal" role="tablist" aria-label="<?php esc_attr_e( 'Balance games', 'alrenas' ); ?>">
			<?php foreach ( $section['items'] as $i => $item ) : ?>
				<button type="button" role="tab" id="game-tab-<?php echo esc_attr( $i ); ?>" aria-controls="game-panel-<?php echo esc_attr( $i ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" class="show-tab<?php echo $i ? '' : ' is-active'; ?>" data-tab="game-<?php echo esc_attr( $i ); ?>"><strong><?php echo esc_html( $item['title'] ); ?></strong><span><?php echo esc_html( $item['text'] ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<ul class="show-facts reveal">
			<?php foreach ( $section['facts'] as $fact ) : ?>
				<li><span class="show-icon"><?php echo alrenas_icon( $fact[0] ); ?></span><div><h3><?php echo esc_html( $fact[1] ); ?></h3><p><?php echo esc_html( $fact[2] ); ?></p></div></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

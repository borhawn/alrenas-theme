<?php
/**
 * Showcase: guided exercises, one recording at a time. Follows the reports: test, see the result, train. Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['training'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show--tint show-training" id="training">
	<div class="container show-exercises reveal" data-tabs>
		<div class="show-exercise-copy">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p class="show-records-lead"><?php echo esc_html( $section['lead'] ); ?></p>
			<div class="show-exercise-list" role="tablist" aria-label="<?php esc_attr_e( 'Balance exercises', 'alrenas' ); ?>">
				<?php foreach ( $section['items'] as $i => $item ) : ?>
					<button type="button" role="tab" id="exercise-tab-<?php echo esc_attr( $i ); ?>" aria-controls="exercise-panel-<?php echo esc_attr( $i ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" class="show-exercise-tab<?php echo $i ? '' : ' is-active'; ?>" data-tab="exercise-<?php echo esc_attr( $i ); ?>"><span class="show-icon"><?php echo alrenas_icon( $item['icon'] ); ?></span><?php echo esc_html( $item['title'] ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="show-exercise-screens">
			<?php foreach ( $section['items'] as $i => $item ) : ?>
				<div class="show-screen" id="exercise-panel-<?php echo esc_attr( $i ); ?>" role="tabpanel" aria-labelledby="exercise-tab-<?php echo esc_attr( $i ); ?>" data-panel="exercise-<?php echo esc_attr( $i ); ?>"<?php echo $i ? ' hidden' : ''; ?>><?php echo alrenas_showcase_clip( $item['clip'] ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

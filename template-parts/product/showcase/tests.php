<?php
/**
 * Showcase: balance tests with what each one measures, then guided exercises. Content: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$showcase = $product instanceof WC_Product ? alrenas_showcase( $product ) : array();
$section  = $showcase['tests'] ?? array();
if ( ! $section ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media and icon helpers return escaped markup.
?>
<section class="section show show--tint show-tests" id="tests" data-tabs>
	<div class="container">
		<div class="show-heading reveal">
			<h2><?php echo esc_html( $section['heading'] ); ?></h2>
			<p><?php echo esc_html( $section['lead'] ); ?></p>
		</div>
		<div class="show-tests-grid reveal">
			<div class="show-test-list" role="tablist" aria-label="<?php esc_attr_e( 'Balance tests', 'alrenas' ); ?>">
				<?php foreach ( $section['items'] as $i => $item ) : ?>
					<button type="button" role="tab" id="test-tab-<?php echo esc_attr( $i ); ?>" aria-controls="test-panel-<?php echo esc_attr( $i ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" class="show-test-tab<?php echo $i ? '' : ' is-active'; ?>" data-tab="test-<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $item['title'] ); ?></button>
				<?php endforeach; ?>
			</div>
			<div class="show-test-panels">
				<?php foreach ( $section['items'] as $i => $item ) : ?>
					<div class="show-test" id="test-panel-<?php echo esc_attr( $i ); ?>" role="tabpanel" aria-labelledby="test-tab-<?php echo esc_attr( $i ); ?>" data-panel="test-<?php echo esc_attr( $i ); ?>"<?php echo $i ? ' hidden' : ''; ?>>
						<div class="show-screen"><?php echo alrenas_showcase_clip( $item['clip'] ); ?></div>
						<div class="show-test-copy"><div><h3><?php echo esc_html( $item['title'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p></div><p class="show-measure"><span><?php esc_html_e( 'Measures', 'alrenas' ); ?></span><strong><?php echo esc_html( $item['measure'] ); ?></strong></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<h3 class="show-subheading reveal"><?php echo esc_html( $section['exercises']['heading'] ); ?></h3>
		<div class="show-exercises reveal">
			<?php foreach ( $section['exercises']['items'] as $item ) : ?>
				<figure class="show-exercise"><div class="show-screen"><?php echo alrenas_showcase_clip( $item['clip'] ); ?></div><figcaption><?php echo esc_html( $item['title'] ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

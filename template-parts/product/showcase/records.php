<?php
/**
 * Showcase: patient profiles, session comparison and exports. The card is a drawn example, labeled as sample data. Content: inc/showcase.php.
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
		<div class="record-card reveal" role="img" aria-label="<?php esc_attr_e( 'Example of a patient record: a stability index compared over six sessions, with PDF and Excel export. Sample data.', 'alrenas' ); ?>">
			<div aria-hidden="true">
				<div class="record-head"><span class="show-icon"><?php echo alrenas_icon( 'user-heart' ); ?></span><div><strong><?php esc_html_e( 'Patient A', 'alrenas' ); ?></strong><small><?php esc_html_e( 'Postural stability', 'alrenas' ); ?></small></div><em><?php esc_html_e( 'Sample data', 'alrenas' ); ?></em></div>
				<div class="record-chart">
					<?php foreach ( array( 2.4, 2.1, 2.2, 1.7, 1.5, 1.2 ) as $i => $value ) : ?>
						<div class="record-bar<?php echo 0 === $i || 5 === $i ? ' is-compared' : ''; ?>"><b><?php echo esc_html( number_format( $value, 1 ) ); ?></b><i style="height:<?php echo esc_attr( round( $value / 2.4 * 170 ) ); ?>px;--i:<?php echo esc_attr( $i ); ?>"></i><small><?php echo esc_html( $i + 1 ); ?></small></div>
					<?php endforeach; ?>
				</div>
				<p class="record-axis"><?php esc_html_e( 'Stability index by session. Lower is steadier.', 'alrenas' ); ?></p>
				<div class="record-files"><span><?php echo alrenas_icon( 'document-text' ); ?>PDF</span><span><?php echo alrenas_icon( 'clipboard-list' ); ?>Excel</span></div>
			</div>
		</div>
	</div>
</section>

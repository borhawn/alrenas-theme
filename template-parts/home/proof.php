<?php
/**
 * Homepage proof bar: short numbers right under the hero
 * (Site Content > Home — Proof & Evidence).
 *
 * @package Alrenas
 */

$stats = alrenas_site_content_pairs( 'home_proof' );

if ( ! $stats ) {
	return;
}
?>
<section class="home-proof" aria-label="<?php esc_attr_e( 'Alrenas in numbers', 'alrenas' ); ?>">
	<div class="container home-proof-grid">
		<?php foreach ( $stats as $stat ) : ?>
			<div><strong><?php echo esc_html( $stat[0] ); ?></strong><span><?php echo esc_html( $stat[1] ); ?></span></div>
		<?php endforeach; ?>
	</div>
</section>

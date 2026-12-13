<?php
/**
 * Homepage evidence band: one big number and a short answer
 * (Site Content > Home — Proof & Evidence).
 *
 * @package Alrenas
 */

$heading = alrenas_get_site_content( 'evidence_heading' );
$lead    = alrenas_get_site_content( 'evidence_lead' );

if ( ! $heading ) {
	return;
}

$eyebrow    = alrenas_get_site_content( 'evidence_eyebrow', __( 'Clinical evidence', 'alrenas' ) );
$stat_value = alrenas_get_site_content( 'evidence_stat_value' );
$stat_label = alrenas_get_site_content( 'evidence_stat_label' );
$link_label = alrenas_get_site_content( 'evidence_link_label' );
$link_url   = alrenas_get_site_content( 'evidence_link_url' );
?>
<section class="home-evidence">
	<div class="container home-evidence-grid">
		<div class="reveal">
			<h2><?php echo esc_html( $heading ); ?></h2>
			<?php if ( $lead ) : ?><p><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<?php if ( $link_label && $link_url ) : ?>
				<a class="text-link" href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_label ); ?> →</a>
			<?php endif; ?>
		</div>
		<?php if ( $stat_value ) : ?>
			<div class="home-evidence-stat reveal">
				<strong><?php echo esc_html( $stat_value ); ?></strong>
				<span><?php echo esc_html( $stat_label ); ?></span>
			</div>
		<?php endif; ?>
	</div>
</section>

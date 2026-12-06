<?php
/**
 * Social profile links (from Rank Math, see inc/social.php).
 *
 * $args['variant']: 'footer' prints a row of icon buttons; 'contact' prints
 * icon tiles with the network name, matching the contact detail lines.
 *
 * @package Alrenas
 */

$profiles = alrenas_get_social_profiles();
if ( ! $profiles ) {
	return;
}

$variant = isset( $args['variant'] ) ? $args['variant'] : 'footer';
?>
<?php if ( 'contact' === $variant ) : ?>
	<div class="contact-detail-list contact-detail-list--social">
		<?php foreach ( $profiles as $profile ) : ?>
			<div class="contact-detail-item">
				<span class="contact-detail-icon" aria-hidden="true"><?php echo alrenas_social_icon( $profile['network'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?></span>
				<a href="<?php echo esc_url( $profile['url'] ); ?>" target="_blank" rel="noopener me">
					<?php
					/* translators: %s: social network name, e.g. LinkedIn. */
					echo esc_html( sprintf( __( 'Alrenas on %s', 'alrenas' ), $profile['name'] ) );
					?>
				</a>
			</div>
		<?php endforeach; ?>
	</div>
<?php else : ?>
	<ul class="social-links">
		<?php foreach ( $profiles as $profile ) : ?>
			<li>
				<a href="<?php echo esc_url( $profile['url'] ); ?>" target="_blank" rel="noopener me" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: social network name. */ __( 'Alrenas on %s (opens in a new tab)', 'alrenas' ), $profile['name'] ) ); ?>">
					<?php echo alrenas_social_icon( $profile['network'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>

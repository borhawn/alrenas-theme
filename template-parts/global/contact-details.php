<?php
/**
 * Contact details beside the form on the Contact page and the homepage: each
 * email, phone and address line as an icon tile with its value beside it, then
 * the social profiles (from Rank Math), then the location map. Entries come
 * from the Contact menu, the map from Site Content.
 *
 * @package Alrenas
 */

$contact_entries = alrenas_get_contact_menu_entries();
$map_embed_url   = alrenas_get_site_content( 'contact_map_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3007.8593075641065!2d28.79895727665433!3d41.07206791549381!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14caaffeeb36df9b%3A0x9d9cfbe2c8d62259!2sAlrenas%20Teknoloji%20A.%C5%9E.!5e0!3m2!1sen!2str!4v1788445118996!5m2!1sen!2str' );
?>
<?php if ( $contact_entries ) : ?>
	<div class="contact-detail-list">
		<?php foreach ( $contact_entries as $entry ) : ?>
			<div class="contact-detail-item">
				<span class="contact-detail-icon" aria-hidden="true"><?php echo alrenas_icon( array( 'mailto' => 'letter', 'tel' => 'phone', 'address' => 'map-point' )[ $entry['type'] ] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?></span>
				<span class="screen-reader-text"><?php echo esc_html( $entry['label'] ); ?></span>
				<?php if ( 'address' === $entry['type'] ) : ?>
					<strong><?php echo esc_html( $entry['value'] ); ?></strong>
				<?php else : ?>
					<a href="<?php echo esc_url( $entry['url'] ); ?>"><?php echo esc_html( $entry['value'] ); ?></a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
<?php get_template_part( 'template-parts/global/social-links', null, array( 'variant' => 'contact' ) ); ?>
<?php if ( $map_embed_url ) : ?><div class="contact-map"><iframe src="<?php echo esc_url( $map_embed_url ); ?>" title="<?php esc_attr_e( 'Alrenas location map', 'alrenas' ); ?>" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div><?php endif; ?>

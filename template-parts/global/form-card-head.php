<?php
/**
 * Head of the form card on the Contact page and the homepage: the signature
 * Crest with the form's heading and lead beside it. Both pages share the
 * heading and lead set under Site Content.
 *
 * @package Alrenas
 */

$form_heading = alrenas_get_site_content( 'contact_form_heading', esc_html__( 'Tell us how we can help.', 'alrenas' ) );
$form_lead    = alrenas_get_site_content( 'contact_form_lead', esc_html__( 'For quotations and demos, include the facility type, product of interest and intended clinical use where possible.', 'alrenas' ) );
?>
<div class="contact-form-head">
	<?php echo alrenas_signature( 'sig-crest' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?>
	<div>
		<h3><?php echo esc_html( $form_heading ); ?></h3>
		<?php if ( $form_lead ) : ?><p><?php echo esc_html( $form_lead ); ?></p><?php endif; ?>
	</div>
</div>

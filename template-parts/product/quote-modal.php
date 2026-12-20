<?php
/**
 * "Get a Quote" intake modal -- hidden until a [data-quote-trigger]
 * element (the hero's primary button) is clicked. Submits via AJAX to
 * inc/quotes/intake.php, which turns it into a WooCommerce order sitting
 * in the quote-requested status.
 *
 * @package Alrenas
 */
?>
<div class="quote-modal" data-quote-modal role="dialog" aria-modal="true" aria-labelledby="quote-modal-title">
	<div class="quote-modal-backdrop" data-quote-modal-close></div>
	<div class="quote-modal-card">
		<button type="button" class="quote-modal-close" data-quote-modal-close aria-label="<?php esc_attr_e( 'Close', 'alrenas' ); ?>">&times;</button>

		<div class="quote-modal-panel" data-quote-modal-panel="form">
			<div class="contact-form-head">
				<?php echo alrenas_signature( 'sig-crest' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?>
				<div>
					<h2 id="quote-modal-title"><?php esc_html_e( 'Get a Quote', 'alrenas' ); ?></h2>
					<p class="quote-modal-lead"><?php esc_html_e( "Answer a few quick questions and we'll send pricing for your facility.", 'alrenas' ); ?></p>
				</div>
			</div>

			<?php get_template_part( 'template-parts/quotes/guided-form', null, array( 'mode' => 'product' ) ); ?>
			<?php $quote_note = alrenas_get_site_content( 'sp_quote_note', esc_html__( 'Quoted according to your facility, intended use, configuration and support requirements — not sold as a fixed-price ecommerce product.', 'alrenas' ) ); ?>
			<?php if ( $quote_note ) : ?>
				<p class="quote-form-note quote-form-terms" data-guided-terms><?php echo esc_html( $quote_note ); ?></p>
			<?php endif; ?>
		</div>

	</div>
</div>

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
					<p class="quote-modal-lead"><?php esc_html_e( "Tell us who you are and we'll send pricing for your facility.", 'alrenas' ); ?></p>
				</div>
			</div>

			<form data-quote-form novalidate>
				<?php // The AJAX nonce is supplied via wp_localize_script() in inc/quotes/frontend.php, not a form field. ?>
				<input type="hidden" name="product_id" data-quote-product-id value="">

				<div class="quote-product-card" data-quote-modal-product hidden>
					<img class="quote-product-thumb" data-quote-modal-image src="" alt="">
					<div class="quote-product-info">
						<span class="quote-product-name" data-quote-modal-product-name></span>
						<div class="quote-product-qty" role="group" aria-label="<?php esc_attr_e( 'Quantity', 'alrenas' ); ?>" data-quote-qty>
							<button type="button" class="quote-qty-btn" data-quote-qty-step="-1" aria-label="<?php esc_attr_e( 'One fewer', 'alrenas' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 12h12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
							<input type="number" name="quantity" min="1" max="999" step="1" value="1" inputmode="numeric" aria-label="<?php esc_attr_e( 'Quantity', 'alrenas' ); ?>">
							<button type="button" class="quote-qty-btn" data-quote-qty-step="1" aria-label="<?php esc_attr_e( 'One more', 'alrenas' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 6v12M6 12h12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
						</div>
					</div>
				</div>

				<div class="quote-field-row">
					<label class="quote-field">
						<span><?php esc_html_e( 'Name', 'alrenas' ); ?> <em>*</em></span>
						<input type="text" name="name" required autocomplete="name">
					</label>
					<label class="quote-field">
						<span><?php esc_html_e( 'Email', 'alrenas' ); ?> <em>*</em></span>
						<input type="email" name="email" required autocomplete="email">
					</label>
				</div>
				<div class="quote-field-row">
					<label class="quote-field">
						<span><?php esc_html_e( 'Phone', 'alrenas' ); ?> <small><?php esc_html_e( '(optional)', 'alrenas' ); ?></small></span>
						<input type="tel" name="phone" autocomplete="tel">
					</label>
					<label class="quote-field">
						<span><?php esc_html_e( 'Company or Clinic Name', 'alrenas' ); ?> <em>*</em></span>
						<input type="text" name="company" required autocomplete="organization">
					</label>
				</div>
				<label class="quote-field">
					<span><?php esc_html_e( 'What are you looking for?', 'alrenas' ); ?> <small><?php esc_html_e( '(optional)', 'alrenas' ); ?></small></span>
					<textarea name="notes" rows="3"></textarea>
				</label>

				<p class="quote-field-honeypot" aria-hidden="true">
					<label><?php esc_html_e( 'Website', 'alrenas' ); ?>
						<input type="text" name="alrenas_quote_website" tabindex="-1" autocomplete="off">
					</label>
				</p>

				<p class="quote-form-error" data-quote-form-error hidden></p>

				<button type="submit" class="btn btn-primary quote-form-submit" data-quote-submit>
					<span data-quote-submit-label><?php esc_html_e( 'Send Request', 'alrenas' ); ?></span>
				</button>
				<p class="quote-form-note"><?php esc_html_e( "We'll reply by email with pricing and next steps.", 'alrenas' ); ?></p>
				<?php $quote_note = alrenas_get_site_content( 'sp_quote_note', esc_html__( 'Quoted according to your facility, intended use, configuration and support requirements — not sold as a fixed-price ecommerce product.', 'alrenas' ) ); ?>
				<?php if ( $quote_note ) : ?>
					<p class="quote-form-note quote-form-terms"><?php echo esc_html( $quote_note ); ?></p>
				<?php endif; ?>
			</form>
		</div>

		<div class="quote-modal-panel" data-quote-modal-panel="success" hidden>
			<?php echo alrenas_signature(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?>
			<div class="quote-success-status">
				<span class="status-dot" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Request received', 'alrenas' ); ?></span>
			</div>
			<h2><?php esc_html_e( 'We\'ve got your request.', 'alrenas' ); ?></h2>

			<div class="quote-product-card" data-quote-modal-success-product hidden>
				<img class="quote-product-thumb" data-quote-modal-success-image src="" alt="">
				<div class="quote-product-info">
					<span class="quote-product-name" data-quote-modal-success-name></span>
				</div>
			</div>

			<p data-quote-success-message><?php esc_html_e( 'Thanks -- your request has been received. We will follow up shortly with pricing.', 'alrenas' ); ?></p>
			<button type="button" class="btn btn-secondary" data-quote-modal-close><?php esc_html_e( 'Close', 'alrenas' ); ?></button>
		</div>
	</div>
</div>

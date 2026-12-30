<?php
/**
 * Guided quote form ("Get your balance solution"). One question group per
 * screen, tap-to-select answers, then contact details. Submits through
 * assets/js/guided-form.js to inc/quotes/intake.php.
 *
 * Args:
 *   mode: 'full' (Contact page, homepage) or 'product' (quote pop-up; the
 *         product is already chosen).
 *
 * @package Alrenas
 */

if ( ! function_exists( 'alrenas_guided_questions' ) ) {
	return;
}

$mode      = isset( $args['mode'] ) && 'product' === $args['mode'] ? 'product' : 'full';
$questions = alrenas_guided_questions();
$uid       = 'gf-' . wp_unique_id();

$choices = static function ( $key ) use ( $questions, $uid ) {
	$question = $questions[ $key ];
	$type     = 'single' === $question['type'] ? 'radio' : 'checkbox';
	$name     = 'single' === $question['type'] ? "lead[{$key}]" : "lead[{$key}][]";
	?>
	<div class="guided-question" data-guided-question="<?php echo esc_attr( $key ); ?>" data-guided-type="<?php echo esc_attr( $question['type'] ); ?>" role="group" aria-labelledby="<?php echo esc_attr( "{$uid}-{$key}" ); ?>">
		<p class="guided-question-label" id="<?php echo esc_attr( "{$uid}-{$key}" ); ?>"><?php echo esc_html( $question['label'] ); ?><?php if ( ! empty( $question['hint'] ) ) : ?> <small><?php echo esc_html( $question['hint'] ); ?></small><?php endif; ?></p>
		<div class="guided-choices<?php echo array_filter( array_column( $question['options'], 'icon' ) ) ? ' has-icons' : ''; ?>">
			<?php foreach ( alrenas_guided_open_options( $question ) as $value => $option ) : ?>
				<label class="guided-choice">
					<input type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
					<span><?php if ( ! empty( $option['icon'] ) ) : ?><i><?php echo alrenas_icon( $option['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?></i><?php endif; ?><?php echo esc_html( $option['label'] ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
};

$steps = array( array( 'groups' ), array( 'goal' ), array( 'role', 'timeline' ), array( 'contact' ) );
$total   = count( $steps );
?>
<form class="guided-form" data-guided-form data-guided-mode="<?php echo esc_attr( $mode ); ?>" novalidate>
	<?php // The AJAX nonce comes from wp_localize_script() in inc/quotes/frontend.php. ?>
	<input type="hidden" name="product_id" data-quote-product-id value="">

	<?php if ( 'product' === $mode ) : ?>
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
	<?php endif; ?>

	<?php foreach ( $steps as $index => $items ) : ?>
		<div class="guided-step" data-guided-step <?php echo $index ? 'hidden' : ''; ?>>
			<?php foreach ( $items as $item ) : ?>
				<?php if ( 'contact' === $item ) : ?>
					<p class="guided-question-label guided-contact-label"><?php esc_html_e( 'Who should we contact?', 'alrenas' ); ?></p>
					<div class="quote-field-row">
						<label class="quote-field">
							<span><?php esc_html_e( 'First name', 'alrenas' ); ?> <em>*</em></span>
							<input type="text" name="first_name" required autocomplete="given-name" data-guided-field>
						</label>
						<label class="quote-field">
							<span><?php esc_html_e( 'Last name', 'alrenas' ); ?> <em>*</em></span>
							<input type="text" name="last_name" required autocomplete="family-name" data-guided-field>
						</label>
					</div>
					<div class="quote-field-row">
						<div class="quote-field">
							<label for="<?php echo esc_attr( "{$uid}-phone" ); ?>"><?php esc_html_e( 'Phone or WhatsApp', 'alrenas' ); ?> <em>*</em></label>
							<?php // assets/js/phone-field.js adds the country picker. ?>
							<div class="phone-field" data-phone-field>
								<input type="tel" id="<?php echo esc_attr( "{$uid}-phone" ); ?>" name="phone" required autocomplete="tel" data-guided-field>
							</div>
						</div>
						<label class="quote-field">
							<span><?php esc_html_e( 'Email', 'alrenas' ); ?> <small><?php esc_html_e( '(optional)', 'alrenas' ); ?></small></span>
							<input type="email" name="email" autocomplete="email" data-guided-field>
						</label>
					</div>
					<label class="quote-field">
						<span><?php esc_html_e( 'Organization', 'alrenas' ); ?> <small><?php esc_html_e( '(optional)', 'alrenas' ); ?></small></span>
						<input type="text" name="company" autocomplete="organization">
					</label>
					<label class="quote-field">
						<span><?php esc_html_e( 'Anything to add?', 'alrenas' ); ?> <small><?php esc_html_e( '(optional)', 'alrenas' ); ?></small></span>
						<textarea name="notes" rows="3"></textarea>
					</label>
					<p class="quote-field-honeypot" aria-hidden="true">
						<label><?php esc_html_e( 'Website', 'alrenas' ); ?>
							<input type="text" name="alrenas_quote_website" tabindex="-1" autocomplete="off">
						</label>
					</p>
				<?php else : ?>
					<?php $choices( $item ); ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>

	<p class="quote-form-error" data-quote-form-error role="alert" hidden></p>

	<div class="guided-nav">
		<button type="button" class="btn btn-secondary" data-guided-back hidden><?php esc_html_e( 'Back', 'alrenas' ); ?></button>
		<button type="button" class="btn btn-primary" data-guided-next><?php esc_html_e( 'Next', 'alrenas' ); ?></button>
		<button type="submit" class="btn btn-primary" data-quote-submit hidden><span data-quote-submit-label><?php esc_html_e( 'Send Request', 'alrenas' ); ?></span></button>
	</div>
	<div class="guided-dots">
		<?php foreach ( $steps as $index => $items ) : ?><i data-guided-dot></i><?php endforeach; ?>
		<span class="screen-reader-text" aria-live="polite">
			<?php
			/* translators: 1: current step, 2: number of steps. */
			printf( esc_html__( 'Step %1$s of %2$s', 'alrenas' ), '<span data-guided-current>1</span>', esc_html( $total ) );
			?>
		</span>
	</div>
	<p class="quote-form-note"><?php esc_html_e( "We'll contact you with pricing and next steps.", 'alrenas' ); ?></p>
</form>

<div class="guided-result" data-guided-result hidden tabindex="-1">
	<div class="quote-success-status">
		<span class="status-dot" aria-hidden="true"></span>
		<span><?php esc_html_e( 'Request received', 'alrenas' ); ?></span>
	</div>
	<p class="guided-result-title" data-guided-result-title></p>
	<div class="quote-product-card" data-guided-result-product hidden>
		<img class="quote-product-thumb" data-guided-result-image src="" alt="">
		<div class="quote-product-info">
			<span class="quote-product-name" data-guided-result-name></span>
		</div>
	</div>
	<p data-guided-result-reason></p>
	<p data-quote-success-message></p>
	<div class="guided-nav">
		<a class="btn btn-primary" data-guided-result-link href="#"><?php esc_html_e( 'See the product', 'alrenas' ); ?></a>
		<a class="btn btn-secondary" data-guided-result-catalog href="#" target="_blank" rel="noopener" hidden><?php esc_html_e( 'Download the catalog', 'alrenas' ); ?></a>
	</div>
</div>

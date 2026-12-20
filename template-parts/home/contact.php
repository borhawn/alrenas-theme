<?php
/**
 * Homepage contact section.
 *
 * Form markup and submission behavior belong to the plugin/widget selected by
 * the site administrator.
 *
 * @package Alrenas
 */
?>
<section class="contact-section" id="contact">
	<div class="container contact-grid">
		<div class="contact-copy reveal">
			<span class="eyebrow"><?php esc_html_e( 'Request a demo', 'alrenas' ); ?></span>
			<h2><?php esc_html_e( 'See how Alrenas can fit your rehabilitation center.', 'alrenas' ); ?></h2>
			<p><?php esc_html_e( 'Tell us about your clinic, hospital or rehabilitation program. Our team can help you identify the right system for your patients and workflow.', 'alrenas' ); ?></p>
			<?php get_template_part( 'template-parts/global/contact-details' ); ?>
		</div>

		<?php // The guided quote form replaces the form widget; the widget area stays as a fallback. ?>
		<?php if ( function_exists( 'alrenas_guided_questions' ) || is_active_sidebar( 'home-contact-form' ) ) : ?>
			<div class="contact-form-card reveal">
				<?php get_template_part( 'template-parts/global/form-card-head' ); ?>
				<?php if ( function_exists( 'alrenas_guided_questions' ) ) : ?>
					<?php get_template_part( 'template-parts/quotes/guided-form', null, array( 'mode' => 'full' ) ); ?>
				<?php else : ?>
					<?php dynamic_sidebar( 'home-contact-form' ); ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>


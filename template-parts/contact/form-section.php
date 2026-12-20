<?php
/** Contact details and plugin form slot. @package Alrenas */

$details_eyebrow = alrenas_get_site_content( 'contact_details_eyebrow', esc_html__( 'Talk to our team', 'alrenas' ) );
$details_heading = alrenas_get_site_content( 'contact_details_heading', esc_html__( 'We\'ll route your request to the right person.', 'alrenas' ) );
$details_lead     = alrenas_get_site_content( 'contact_details_lead', esc_html__( 'Share the clinical or practical context rather than trying to fit your question into a generic sales form.', 'alrenas' ) );
?>
<section class="section contact-main" id="inquiry"><div class="container contact-main-grid"><aside class="contact-details reveal"><span class="eyebrow"><?php echo esc_html( $details_eyebrow ); ?></span><h2><?php echo esc_html( $details_heading ); ?></h2><p><?php echo esc_html( $details_lead ); ?></p>
	<?php get_template_part( 'template-parts/global/contact-details' ); ?>
	</aside>
	<?php // The guided quote form replaces the form widget; the widget area stays as a fallback. ?>
	<?php if ( function_exists( 'alrenas_guided_questions' ) || is_active_sidebar( 'contact-page-form' ) ) : ?>
		<div class="contact-form-card reveal">
			<?php get_template_part( 'template-parts/global/form-card-head' ); ?>
			<?php if ( function_exists( 'alrenas_guided_questions' ) ) : ?>
				<?php get_template_part( 'template-parts/quotes/guided-form', null, array( 'mode' => 'full' ) ); ?>
			<?php else : ?>
				<?php dynamic_sidebar( 'contact-page-form' ); ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div></section>

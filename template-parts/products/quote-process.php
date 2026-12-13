<?php
/** Product quotation process. @package Alrenas */

$eyebrow = alrenas_get_site_content( 'products_quote_eyebrow', esc_html__( 'Get a quote', 'alrenas' ) );
$heading = alrenas_get_site_content( 'products_quote_heading', esc_html__( 'How do I get a quote?', 'alrenas' ) );
$lead    = alrenas_get_site_content( 'products_quote_lead', esc_html__( 'Three steps. We reply with a quote for your country and configuration.', 'alrenas' ) );

$step_defaults = array(
	1 => array(
		'title'       => esc_html__( 'Tell us about your facility', 'alrenas' ),
		'description' => esc_html__( 'Hospital, clinic, rehabilitation center, research institution or distributor.', 'alrenas' ),
	),
	2 => array(
		'title'       => esc_html__( 'Define the clinical need', 'alrenas' ),
		'description' => esc_html__( 'Patient groups, assessment requirements, training goals and expected use.', 'alrenas' ),
	),
	3 => array(
		'title'       => esc_html__( 'Receive the right proposal', 'alrenas' ),
		'description' => esc_html__( 'We prepare the appropriate system configuration, support scope and quotation.', 'alrenas' ),
	),
);

$saved_steps = alrenas_get_site_content( 'products_quote_steps', array() );
?>
<section class="section quote-explainer"><div class="container quote-grid"><div class="reveal"><h2><?php echo esc_html( $heading ); ?></h2><p><?php echo esc_html( $lead ); ?></p></div><div class="quote-steps reveal">
	<?php foreach ( $step_defaults as $index => $default ) : ?>
		<?php
		$saved       = isset( $saved_steps[ $index ] ) ? $saved_steps[ $index ] : array();
		$title       = ! empty( $saved['title'] ) ? $saved['title'] : $default['title'];
		$description = ! empty( $saved['description'] ) ? $saved['description'] : $default['description'];
		?>
		<?php $step_icons = array( 1 => 'buildings', 2 => 'clipboard-heart', 3 => 'document-text' ); ?><div class="quote-step"><span><?php echo isset( $step_icons[ $index ] ) ? alrenas_icon( $step_icons[ $index ] ) : esc_html( str_pad( $index, 2, '0', STR_PAD_LEFT ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?></span><div><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $description ); ?></p></div></div>
	<?php endforeach; ?>
</div></div></section>

<?php
/**
 * Customer quote-ready email -- the priced, itemized quote.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* This action is documented in woocommerce/templates/emails/customer-processing-order.php */
do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p>
<?php
if ( $order->get_billing_first_name() ) {
	/* translators: %s: Customer first name. */
	printf( esc_html__( 'Hi %s,', 'alrenas' ), esc_html( $order->get_billing_first_name() ) );
} else {
	esc_html_e( 'Hi,', 'alrenas' );
}
?>
</p>

<p><?php esc_html_e( 'Your quote is ready to view and accept online.', 'alrenas' ); ?></p>

<?php echo alrenas_email_product_hero( $order, __( 'Your quote', 'alrenas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

<?php if ( ! empty( $quote_url ) ) : ?>
	<p class="email-center">
		<a class="email-button" href="<?php echo esc_url( $quote_url ); ?>"><?php esc_html_e( 'View & Accept Quote', 'alrenas' ); ?></a>
	</p>
<?php endif; ?>

<?php
/*
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
?>

<?php
$key = function_exists( 'alrenas_email_product_key' ) ? alrenas_email_product_key( $order ) : '';
?>
<?php echo alrenas_email_stats( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

<?php if ( 'stabilometric' === $key ) : ?>
	<p>
		<?php
		printf(
			/* translators: %s: link to the study article. */
			esc_html__( 'Evaluated in a peer-reviewed study. %s', 'alrenas' ),
			'<a href="' . esc_url( home_url( '/al-balance-stabilometric-sensors-study/' ) ) . '">' . esc_html__( 'Read the summary', 'alrenas' ) . '</a>'
		);
		?>
	</p>
<?php endif; ?>

<p class="email-center">
	<?php if ( ! empty( $quote_url ) ) : ?>
		<a class="email-button" href="<?php echo esc_url( $quote_url ); ?>"><?php esc_html_e( 'View & Accept Quote', 'alrenas' ); ?></a>
	<?php endif; ?>
	<a class="email-secondary-button" href="<?php echo esc_url( 'mailto:' . get_option( 'woocommerce_email_from_address' ) . '?subject=' . rawurlencode( sprintf( __( 'Online demo request (quote #%s)', 'alrenas' ), $order->get_order_number() ) ) ); ?>"><?php esc_html_e( 'Ask for an online demo', 'alrenas' ); ?></a>
</p>

<p style="margin-top:24px;"><?php esc_html_e( 'Want a different configuration or quantity? Just reply.', 'alrenas' ); ?></p>

<?php if ( $additional_content ) : ?>
	<?php echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) ); ?>
<?php endif; ?>

<?php alrenas_email_signoff(); ?>

<?php
/* This action is documented in woocommerce/templates/emails/customer-processing-order.php */
do_action( 'woocommerce_email_footer', $email );

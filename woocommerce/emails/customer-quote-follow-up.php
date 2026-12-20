<?php
/**
 * Customer quote follow-up, sent 3 days after the quote if the buyer has
 * not accepted or declined it (see inc/quotes/email-layout.php).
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
	printf( esc_html__( 'Hi %s, just checking in on your quote. Anything we can help with?', 'alrenas' ), esc_html( $order->get_billing_first_name() ) );
} else {
	esc_html_e( 'Just checking in on your quote. Anything we can help with?', 'alrenas' );
}
?>
</p>

<?php echo alrenas_email_product_hero( $order, __( 'Your quote', 'alrenas' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

<p class="email-center">
	<?php if ( ! empty( $quote_url ) ) : ?>
		<a class="email-button" href="<?php echo esc_url( $quote_url ); ?>"><?php esc_html_e( 'View your quote', 'alrenas' ); ?></a>
	<?php endif; ?>
	<a class="email-secondary-button" href="<?php echo esc_url( 'mailto:' . get_option( 'woocommerce_email_from_address' ) . '?subject=' . rawurlencode( sprintf( __( 'Online demo request (quote #%s)', 'alrenas' ), $order->get_order_number() ) ) ); ?>"><?php esc_html_e( 'Book an online demo', 'alrenas' ); ?></a>
</p>

<p style="margin-top:24px;"><?php esc_html_e( 'Questions about the configuration, delivery or training? Just reply.', 'alrenas' ); ?></p>

<?php if ( $additional_content ) : ?>
	<?php echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) ); ?>
<?php endif; ?>

<?php alrenas_email_signoff(); ?>

<?php
/* This action is documented in woocommerce/templates/emails/customer-processing-order.php */
do_action( 'woocommerce_email_footer', $email );

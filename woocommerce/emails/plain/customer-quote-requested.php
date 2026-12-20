<?php
/**
 * Customer quote-requested email (plain text).
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items           = $order->get_items();
$first_item      = $items ? reset( $items ) : null;
$customer_note   = $order->get_customer_note();
$product_summary = '';

if ( $first_item ) {
	$qty             = $first_item->get_quantity();
	$product_summary = $qty > 1 ? $qty . ' x ' . $first_item->get_name() : $first_item->get_name();
}

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n";
echo esc_html( wp_strip_all_tags( $email_heading ) );
echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

if ( $order->get_billing_first_name() ) {
	/* translators: %s: Customer first name. */
	echo sprintf( esc_html__( 'Hi %s,', 'alrenas' ), esc_html( $order->get_billing_first_name() ) ) . "\n\n";
} else {
	echo esc_html__( 'Hi,', 'alrenas' ) . "\n\n";
}

echo esc_html__( 'Thank you for your request. We have everything we need to prepare your quote.', 'alrenas' ) . "\n\n";

$reason = $order->get_meta( '_alrenas_lead_reason' );
if ( $product_summary ) {
	/* translators: %s: product name. */
	echo esc_html( sprintf( $reason ? __( 'We recommend the %s', 'alrenas' ) : __( 'Your request: %s', 'alrenas' ), $product_summary ) ) . "\n";
	if ( $reason ) {
		/* translators: %s: reason. */
		echo esc_html( sprintf( __( 'Based on your answers, we suggest it because %s', 'alrenas' ), $reason ) ) . "\n";
	}
	echo "\n";
}

echo esc_html__( 'What happens next', 'alrenas' ) . "\n";
echo '1. ' . esc_html__( 'We review your answers and choose the right configuration for your patients.', 'alrenas' ) . "\n";
echo '2. ' . esc_html__( 'We email you a quote you can view and accept online.', 'alrenas' ) . "\n";
if ( function_exists( 'alrenas_email_wants' ) && in_array( 'demo', alrenas_email_wants( $order ), true ) ) {
	echo '3. ' . esc_html__( 'We contact you to arrange your live online demo at a time that suits you.', 'alrenas' ) . "\n";
}
echo "\n" . esc_html__( 'Questions in the meantime? Reply to this email and it comes straight to our team.', 'alrenas' ) . "\n\n";

if ( $customer_note ) {
	echo esc_html__( 'Your note to us:', 'alrenas' ) . "\n";
	echo esc_html( $customer_note ) . "\n\n";
}

if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) ) . "\n\n";
}

echo esc_html( wp_strip_all_tags( str_replace( '<br>', "\n", apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ), $email ) ) ) );

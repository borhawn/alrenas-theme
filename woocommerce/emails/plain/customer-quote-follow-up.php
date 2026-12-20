<?php
/**
 * Customer quote follow-up (plain text).
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n";
echo esc_html( wp_strip_all_tags( $email_heading ) );
echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

if ( $order->get_billing_first_name() ) {
	/* translators: %s: Customer first name. */
	echo esc_html( sprintf( __( 'Hi %s,', 'alrenas' ), $order->get_billing_first_name() ) ) . "\n\n";
} else {
	echo esc_html__( 'Hi,', 'alrenas' ) . "\n\n";
}

echo esc_html__( 'We sent your quote a few days ago and wanted to check in. Do you have any questions about the configuration, delivery or training?', 'alrenas' ) . "\n\n";
echo esc_html__( 'Just reply to this email. If it helps, we can also show you the device in a live online demo.', 'alrenas' ) . "\n\n";

if ( ! empty( $quote_url ) ) {
	echo esc_html__( 'View your quote:', 'alrenas' ) . ' ' . esc_url_raw( $quote_url ) . "\n\n";
}

echo esc_html__( 'Best regards,', 'alrenas' ) . "\n" . esc_html__( 'The Alrenas team', 'alrenas' ) . "\n\n";

echo esc_html( wp_strip_all_tags( str_replace( '<br>', "\n", apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ), $email ) ) ) );

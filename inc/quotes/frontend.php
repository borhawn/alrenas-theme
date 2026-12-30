<?php
/**
 * Frontend wiring for the quote-request modal: hands the modal script its
 * AJAX endpoint + nonce. Asset registration/enqueueing itself lives in
 * inc/enqueue.php alongside the rest of the single-product bundle.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Localize the quote-request AJAX endpoint + nonce onto the modal script.
 */
function alrenas_localize_quote_modal_script() {
	if ( ! wp_script_is( 'alrenas-guided-form', 'enqueued' ) ) {
		return;
	}

	wp_localize_script(
		'alrenas-guided-form',
		'alrenasQuote',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'alrenas_quote_request' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'alrenas_localize_quote_modal_script', 20 );

/**
 * A fresh nonce for the quote form. Pages can be served from a page cache for
 * longer than a nonce lives, so the form asks for a new one when it is sent.
 */
function alrenas_send_quote_nonce() {
	nocache_headers();
	wp_send_json_success( array( 'nonce' => wp_create_nonce( 'alrenas_quote_request' ) ) );
}
add_action( 'wp_ajax_alrenas_quote_nonce', 'alrenas_send_quote_nonce' );
add_action( 'wp_ajax_nopriv_alrenas_quote_nonce', 'alrenas_send_quote_nonce' );

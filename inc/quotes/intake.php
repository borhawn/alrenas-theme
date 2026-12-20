<?php
/**
 * Quote request intake: turns a "Get a Quote" modal submission into a
 * WooCommerce order sitting in the quote-requested status, ready for an
 * admin to price up on the native order-edit screen.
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
 * Handle the AJAX quote-request submission from the single-product modal.
 */
function alrenas_handle_quote_request() {
	check_ajax_referer( 'alrenas_quote_request', 'nonce' );

	// Honeypot: a hidden field real visitors never see or fill in. Bots
	// that fill every field get a fake success instead of a clue.
	if ( ! empty( $_POST['alrenas_quote_website'] ) ) {
		wp_send_json_success( array( 'message' => esc_html__( 'Thanks -- we will be in touch shortly.', 'alrenas' ) ) );
	}

	$name       = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$company    = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$notes      = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity   = isset( $_POST['quantity'] ) ? min( 999, max( 1, absint( $_POST['quantity'] ) ) ) : 1;

	$home_user = isset( $_POST['lead']['role'] ) && 'home' === sanitize_key( wp_unslash( $_POST['lead']['role'] ) );

	if ( '' === $name || ! is_email( $email ) || ( '' === $company && ! $home_user ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please fill in your name, a valid email address and your company or clinic name.', 'alrenas' ) ) );
	}

	// Guided form answers (optional: the plain form sends none).
	$answers        = isset( $_POST['lead'] ) && is_array( $_POST['lead'] ) && function_exists( 'alrenas_guided_clean_answers' ) ? alrenas_guided_clean_answers( $_POST['lead'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned against the option map.
	$recommendation = $answers ? alrenas_guided_recommend( $answers ) : null;

	// Without a product (Contact page, homepage) the recommended product goes on the quote.
	if ( ! $product_id && $recommendation ) {
		$products     = alrenas_guided_products();
		$recommended  = get_page_by_path( $products[ $recommendation['key'] ]['slug'], OBJECT, 'product' );
		$product_id   = $recommended ? $recommended->ID : 0;
	}

	$product = $product_id ? wc_get_product( $product_id ) : false;

	if ( ! $product instanceof WC_Product || 'publish' !== get_post_status( $product_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'That product could not be found.', 'alrenas' ) ) );
	}

	// With a product chosen, recommend that product.
	if ( $recommendation && ! empty( $_POST['product_id'] ) ) {
		foreach ( alrenas_guided_products() as $key => $info ) {
			if ( $info['slug'] === $product->get_slug() ) {
				$recommendation['key']    = $key;
				$recommendation['reason'] = ''; // The reason was for a different device.
				break;
			}
		}
	}

	$name_parts = explode( ' ', $name, 2 );
	$first_name = $name_parts[0];
	$last_name  = isset( $name_parts[1] ) ? $name_parts[1] : '';

	$order = wc_create_order();

	if ( is_wp_error( $order ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Something went wrong on our end. Please try again.', 'alrenas' ) ) );
	}

	$order->set_billing_first_name( $first_name );
	$order->set_billing_last_name( $last_name );
	$order->set_billing_email( $email );
	$order->set_billing_phone( $phone );
	$order->set_billing_company( $company );
	$order->set_created_via( 'alrenas_quote' );
	$order->add_product( $product, $quantity );

	if ( $notes ) {
		$order->set_customer_note( $notes );
	}

	if ( $answers ) {
		$order->update_meta_data( '_alrenas_lead_answers', $answers );
		$order->update_meta_data( '_alrenas_lead_recommendation', $product->get_name() );
		if ( ! empty( $recommendation['reason'] ) ) {
			$order->update_meta_data( '_alrenas_lead_reason', $recommendation['reason'] );
		}
	}
	$country = isset( $_POST['country'] ) ? sanitize_text_field( wp_unslash( $_POST['country'] ) ) : '';
	if ( $country ) {
		$order->update_meta_data( '_alrenas_lead_country', $country );
	}
	// Where the request came from, for lead reporting.
	$source   = isset( $_POST['source_page'] ) ? esc_url_raw( wp_unslash( $_POST['source_page'] ) ) : '';
	$referrer = isset( $_POST['referrer'] ) ? esc_url_raw( wp_unslash( $_POST['referrer'] ) ) : '';
	$utm      = isset( $_POST['utm'] ) ? sanitize_text_field( wp_unslash( $_POST['utm'] ) ) : '';
	if ( $source && 0 === strpos( $source, home_url() ) ) {
		$order->update_meta_data( '_alrenas_lead_source', $source );
	}
	if ( $referrer ) {
		$order->update_meta_data( '_alrenas_lead_referrer', $referrer );
	}
	if ( $utm ) {
		$order->update_meta_data( '_alrenas_lead_utm', substr( $utm, 0, 300 ) );
	}

	$order->calculate_totals();
	$order->save();

	// update_status() (not the bare set_status() setter) is what fires
	// the transition hooks the quote-requested emails are bound to.
	$order->update_status( 'quote-requested', esc_html__( 'Quote request submitted by customer.', 'alrenas' ) );

	$response = array(
		'message' => esc_html__( 'Thanks, your request is in. We will reply by email with pricing and next steps.', 'alrenas' ),
	);

	if ( $recommendation ) {
		$info   = alrenas_guided_products()[ $recommendation['key'] ];
		$reason = $recommendation['reason'] ? $recommendation['reason'] : '';
		$response['recommendation'] = array(
			'name'    => $product->get_name(),
			'what'    => $info['what'],
			'reason'  => $reason,
			'url'     => get_permalink( $product->get_id() ),
			'image'   => wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ),
			'catalog' => $info['catalog'] ? home_url( $info['catalog'] ) : '',
		);
	}

	wp_send_json_success( $response );
}
add_action( 'wp_ajax_alrenas_submit_quote_request', 'alrenas_handle_quote_request' );
add_action( 'wp_ajax_nopriv_alrenas_submit_quote_request', 'alrenas_handle_quote_request' );

<?php
/**
 * Shared email layout: the footer every WooCommerce email gets, the logo,
 * and small blocks the quote emails reuse (product card, sign-off).
 * Styles live in woocommerce/emails/email-styles.php.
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
 * Gmail and Outlook don't show SVG images: use the PNG logo in emails.
 *
 * @param string $url Header image URL from WooCommerce -> Settings -> Emails.
 * @return string
 */
function alrenas_email_header_image( $url ) {
	if ( ! $url || '.svg' === strtolower( substr( $url, -4 ) ) || false !== strpos( $url, 'Alrenas-logo-png-250x81' ) ) {
		// The site's PNG upload is a crop of "Al" only; the theme ships the full logo.
		return get_theme_file_uri( 'assets/images/email-logo.png' );
	}
	return $url;
}
add_filter( 'option_woocommerce_email_header_image', 'alrenas_email_header_image' );

/**
 * Footer: company, address, phone, email and social profiles, taken from
 * the same sources as the site footer (Contact menu, Rank Math profiles).
 *
 * @return string
 */
function alrenas_email_footer_text() {
	$lines = array( '<strong>Alrenas Technology</strong> · ' . esc_html__( 'Balance assessment and training devices, made in Istanbul', 'alrenas' ) );

	$contact = function_exists( 'alrenas_get_contact_menu_entries' ) ? alrenas_get_contact_menu_entries() : array();
	$bits    = array();
	foreach ( $contact as $entry ) {
		if ( 'address' === $entry['type'] ) {
			$lines[] = esc_html( $entry['value'] );
		} elseif ( in_array( $entry['type'], array( 'tel', 'mailto' ), true ) ) {
			$bits[] = '<a href="' . esc_url( $entry['url'] ) . '">' . esc_html( $entry['value'] ) . '</a>';
		}
	}

	// Same profiles as the site footer (Rank Math -> Titles & Meta -> Social Meta).
	$profiles = function_exists( 'alrenas_get_social_profiles' ) ? alrenas_get_social_profiles() : array();
	foreach ( $profiles as $profile ) {
		$bits[] = '<a href="' . esc_url( $profile['url'] ) . '">' . esc_html( $profile['name'] ) . '</a>';
	}
	$bits[]  = '<a href="' . esc_url( home_url( '/' ) ) . '">alrenas.com</a>';
	$lines[] = implode( ' · ', $bits );

	return implode( '<br>', $lines );
}

/**
 * Use the branded footer instead of the plain footer text setting.
 *
 * @param string        $text  Footer text setting (replaced).
 * @param WC_Email|null $email Email being rendered.
 * @return string
 */
function alrenas_email_footer_filter( $text = '', $email = null ) {
	$html = alrenas_email_footer_text();
	// Plain-text emails get plain lines.
	if ( $email instanceof WC_Email && 'plain' === $email->get_email_type() ) {
		return wp_strip_all_tags( str_replace( '<br>', "\n", $html ) );
	}
	return $html;
}
add_filter( 'woocommerce_email_footer_text', 'alrenas_email_footer_filter', 20, 2 );

/**
 * Product card for an order's first item: photo and name.
 *
 * @param WC_Order $order Order.
 * @return string HTML.
 */
function alrenas_email_product_card( $order ) {
	$items = $order->get_items();
	$item  = $items ? reset( $items ) : null;
	if ( ! $item ) {
		return '';
	}
	$product = $item->get_product();
	$image   = $product && $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) : '';
	$name    = $item->get_quantity() > 1 ? $item->get_quantity() . ' × ' . $item->get_name() : $item->get_name();

	ob_start();
	?>
	<table class="email-product" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
		<tr>
			<?php if ( $image ) : ?>
				<td width="72" style="padding:16px 0 16px 16px;"><img src="<?php echo esc_url( $image ); ?>" alt="" width="72" height="72"></td>
			<?php endif; ?>
			<td style="padding:16px;"><span class="email-product-name"><?php echo esc_html( $name ); ?></span></td>
		</tr>
	</table>
	<?php
	return ob_get_clean();
}

/**
 * Which device family the order is for: 'stabilometric', 'dyn', 'sbt' or ''.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function alrenas_email_product_key( $order ) {
	$items = $order->get_items();
	$item  = $items ? reset( $items ) : null;
	$prod  = $item ? $item->get_product() : null;
	if ( ! $prod || ! function_exists( 'alrenas_guided_products' ) ) {
		return '';
	}
	foreach ( alrenas_guided_products() as $key => $info ) {
		if ( $info['slug'] === $prod->get_slug() ) {
			return $key;
		}
	}
	return '';
}

/**
 * What the buyer asked for in the guided form ('quote', 'demo', 'catalog', 'loan').
 *
 * @param WC_Order $order Order.
 * @return string[]
 */
function alrenas_email_wants( $order ) {
	$answers = $order->get_meta( '_alrenas_lead_answers' );
	return is_array( $answers ) && ! empty( $answers['want'] ) ? (array) $answers['want'] : array();
}

/**
 * Sign-off used by every buyer email.
 */
function alrenas_email_signoff() {
	?>
	<p class="email-signoff"><?php esc_html_e( 'Best regards,', 'alrenas' ); ?><br><?php esc_html_e( 'The Alrenas team', 'alrenas' ); ?></p>
	<?php
}

/**
 * 3-day follow-up: when a quote is sent, schedule a check three days later.
 *
 * @param int $order_id Order ID.
 */
function alrenas_schedule_quote_follow_up( $order_id ) {
	if ( ! function_exists( 'as_schedule_single_action' ) ) {
		return;
	}
	as_unschedule_all_actions( 'alrenas_quote_follow_up', array( (int) $order_id ), 'alrenas' );
	as_schedule_single_action( time() + 3 * DAY_IN_SECONDS, 'alrenas_quote_follow_up', array( (int) $order_id ), 'alrenas' );
}
add_action( 'woocommerce_order_status_quote-sent', 'alrenas_schedule_quote_follow_up' );

/**
 * Send the follow-up only if the buyer hasn't accepted or declined yet.
 *
 * @param int $order_id Order ID.
 */
function alrenas_send_quote_follow_up( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! $order->get_billing_email() || 'quote-sent' !== $order->get_status() || $order->get_meta( '_alrenas_follow_up_sent' ) ) {
		return;
	}
	$emails = WC()->mailer()->get_emails();
	if ( isset( $emails['alrenas_customer_quote_follow_up'] ) ) {
		$emails['alrenas_customer_quote_follow_up']->trigger( $order_id, $order );
		$order->update_meta_data( '_alrenas_follow_up_sent', time() );
		$order->save();
		$order->add_order_note( __( '3-day follow-up email sent to the customer.', 'alrenas' ) );
	}
}
add_action( 'alrenas_quote_follow_up', 'alrenas_send_quote_follow_up' );

/**
 * Quote emails show a quote, not an order: rename the order-details heading.
 *
 * @param string        $heading Heading.
 * @param WC_Order      $order   Order.
 * @param WC_Email|null $email   Email.
 * @return string
 */
function alrenas_email_quote_details_heading( $heading, $order = null, $email = null ) {
	if ( $email instanceof WC_Email && 0 === strpos( $email->id, 'alrenas_' ) ) {
		return __( 'Quote summary', 'alrenas' );
	}
	return $heading;
}
add_filter( 'woocommerce_email_order_details_heading', 'alrenas_email_quote_details_heading', 10, 3 );

/**
 * "Order #123" -> "Quote #123" while a quote email is being rendered.
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @param string $domain      Text domain.
 * @return string
 */
function alrenas_email_quote_number_label( $translation, $text, $domain ) {
	if ( 'woocommerce' === $domain && 'Order #%s' === $text ) {
		return __( 'Quote #%s', 'alrenas' );
	}
	if ( 'woocommerce' === $domain && '[Order #%s]' === $text ) {
		return __( '[Quote #%s]', 'alrenas' );
	}
	return $translation;
}

/**
 * Switch the label on for the order-details block of quote emails only.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email.
 */
function alrenas_email_quote_labels_on( $order, $sent_to_admin = false, $plain_text = false, $email = null ) {
	if ( $email instanceof WC_Email && 0 === strpos( $email->id, 'alrenas_' ) ) {
		add_filter( 'gettext', 'alrenas_email_quote_number_label', 10, 3 );
	}
}
add_action( 'woocommerce_email_order_details', 'alrenas_email_quote_labels_on', 1, 4 );

/**
 * Switch it off again after the block.
 */
function alrenas_email_quote_labels_off() {
	remove_filter( 'gettext', 'alrenas_email_quote_number_label', 10 );
}
add_action( 'woocommerce_email_order_details', 'alrenas_email_quote_labels_off', 99 );

/**
 * Large product photo on a tinted tile, with an optional small label above
 * the name and a one-line reason below it.
 *
 * @param WC_Order $order  Order.
 * @param string   $label  Small label, e.g. "Recommended for you".
 * @param string   $reason One line under the name.
 * @return string HTML.
 */
function alrenas_email_product_hero( $order, $label = '', $reason = '' ) {
	$items = $order->get_items();
	$item  = $items ? reset( $items ) : null;
	if ( ! $item ) {
		return '';
	}
	$product = $item->get_product();
	$image   = $product && $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_single' ) : '';
	$name    = $item->get_quantity() > 1 ? $item->get_quantity() . ' × ' . $item->get_name() : $item->get_name();

	ob_start();
	?>
	<table class="email-hero" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
		<?php if ( $image ) : ?>
			<tr><td class="email-hero-image" align="center"><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $item->get_name() ); ?>" width="240"></td></tr>
		<?php endif; ?>
		<tr>
			<td class="email-hero-text" align="center">
				<?php if ( $label ) : ?><span class="email-eyebrow"><?php echo esc_html( $label ); ?></span><br><?php endif; ?>
				<span class="email-hero-name"><?php echo esc_html( $name ); ?></span>
				<?php if ( $reason ) : ?><br><span class="email-hero-reason"><?php echo esc_html( $reason ); ?></span><?php endif; ?>
			</td>
		</tr>
	</table>
	<?php
	return ob_get_clean();
}

/**
 * Progress row: numbered circles with short labels. Steps marked done get a tick.
 *
 * @param array $steps List of array( label, done ).
 * @return string HTML.
 */
function alrenas_email_progress( $steps ) {
	$width = floor( 100 / max( 1, count( $steps ) ) );
	ob_start();
	?>
	<table class="email-progress" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
		<tr>
			<?php foreach ( array_values( $steps ) as $i => $step ) : ?>
				<td class="email-progress-step" align="center" valign="top" width="<?php echo esc_attr( $width ); ?>%">
					<span class="<?php echo $step[1] ? 'email-dot email-dot-done' : 'email-dot'; ?>"><?php echo $step[1] ? '&#10003;' : esc_html( $i + 1 ); ?></span><br>
					<span class="email-progress-label"><?php echo esc_html( $step[0] ); ?></span>
				</td>
			<?php endforeach; ?>
		</tr>
	</table>
	<?php
	return ob_get_clean();
}

/**
 * Number tiles: big value, small label. Facts come from the product catalogs.
 *
 * @param WC_Order $order Order.
 * @return string HTML.
 */
function alrenas_email_stats( $order ) {
	$key = alrenas_email_product_key( $order );
	if ( in_array( $key, array( 'stabilometric', 'dyn' ), true ) ) {
		$stats = array(
			array( __( '2 years', 'alrenas' ), __( 'warranty', 'alrenas' ) ),
			array( __( '10 years', 'alrenas' ), __( 'spare parts', 'alrenas' ) ),
			array( __( 'Remote', 'alrenas' ), __( 'software updates', 'alrenas' ) ),
		);
	} elseif ( 'sbt' === $key ) {
		$stats = array(
			array( __( '2 years', 'alrenas' ), __( 'warranty', 'alrenas' ) ),
			array( __( '10 years', 'alrenas' ), __( 'expected lifespan', 'alrenas' ) ),
			array( __( 'Clinic + home', 'alrenas' ), __( 'use', 'alrenas' ) ),
		);
	} else {
		return '';
	}
	ob_start();
	?>
	<table class="email-stats" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
		<tr>
			<?php foreach ( $stats as $i => $stat ) : ?>
				<?php if ( $i ) : ?><td width="8" class="email-gap"></td><?php endif; ?>
				<td class="email-stat" align="center" valign="top" width="32%">
					<span class="email-stat-value"><?php echo esc_html( $stat[0] ); ?></span><br>
					<span class="email-stat-label"><?php echo esc_html( $stat[1] ); ?></span>
				</td>
			<?php endforeach; ?>
		</tr>
	</table>
	<?php
	return ob_get_clean();
}

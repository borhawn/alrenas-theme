<?php
/**
 * Customer quote-requested email: a progress row, the recommended device
 * as a large photo with one line on why, and short tiles for a demo or
 * research support when the buyer asked for one. No prices yet.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$customer_note = $order->get_customer_note();
$wants         = alrenas_email_wants( $order );
$key           = alrenas_email_product_key( $order );
$products      = function_exists( 'alrenas_guided_products' ) ? alrenas_guided_products() : array();
$info          = $key && isset( $products[ $key ] ) ? $products[ $key ] : null;
$items         = $order->get_items();
$first_item    = $items ? reset( $items ) : null;
$product_url   = $first_item && $first_item->get_product() ? get_permalink( $first_item->get_product()->get_id() ) : '';
$catalog_url   = $info && $first_item ? alrenas_guided_catalog_url( $first_item->get_product(), $info['catalog'] ) : '';
$reason        = $order->get_meta( '_alrenas_lead_reason' );
$wants_demo    = in_array( 'demo', $wants, true );

$steps = array(
	array( __( 'Request received', 'alrenas' ), true ),
	array( __( 'We prepare your quote', 'alrenas' ), false ),
	array( $wants_demo ? __( 'Quote and online demo', 'alrenas' ) : __( 'Quote in your inbox', 'alrenas' ), false ),
);

/* This action is documented in woocommerce/templates/emails/customer-processing-order.php */
do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p>
<?php
if ( $order->get_billing_first_name() ) {
	/* translators: %s: Customer first name. */
	printf( esc_html__( 'Hi %s, thank you. Here is what happens next.', 'alrenas' ), esc_html( $order->get_billing_first_name() ) );
} else {
	esc_html_e( 'Thank you. Here is what happens next.', 'alrenas' );
}
?>
</p>

<?php echo alrenas_email_progress( $steps ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

<?php
$why = $reason ? sprintf( /* translators: %s: reason. */ __( 'Why: %s', 'alrenas' ), ucfirst( $reason ) ) : ( $info ? ucfirst( $info['what'] ) : '' );
echo alrenas_email_product_hero( $order, $reason ? __( 'Recommended for you', 'alrenas' ) : __( 'Your request', 'alrenas' ), $why ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
?>

<p class="email-center">
	<?php if ( $product_url ) : ?>
		<a class="email-button" href="<?php echo esc_url( $product_url ); ?>"><?php esc_html_e( 'See the product', 'alrenas' ); ?></a>
	<?php endif; ?>
	<?php if ( $catalog_url ) : ?>
		<a class="email-secondary-button" href="<?php echo esc_url( $catalog_url ); ?>"><?php esc_html_e( 'Download the catalog', 'alrenas' ); ?></a>
	<?php endif; ?>
</p>

<?php if ( $wants_demo ) : ?>
	<table class="email-chip" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td>
		<strong><?php esc_html_e( 'Online demo:', 'alrenas' ); ?></strong> <?php esc_html_e( 'we will email you to pick a time.', 'alrenas' ); ?>
	</td></tr></table>
<?php endif; ?>

<?php if ( in_array( 'loan', $wants, true ) ) : ?>
	<table class="email-chip" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td>
		<strong><?php esc_html_e( 'Research support:', 'alrenas' ); ?></strong> <?php esc_html_e( 'reply with your study question, participants, start date and institution.', 'alrenas' ); ?>
	</td></tr></table>
<?php endif; ?>

<?php if ( $customer_note ) : ?>
	<table class="email-chip" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td>
		<strong><?php esc_html_e( 'Your note:', 'alrenas' ); ?></strong> <?php echo wp_kses_post( nl2br( esc_html( $customer_note ) ) ); ?>
	</td></tr></table>
<?php endif; ?>

<p style="margin-top:24px;"><?php esc_html_e( 'Questions? Just reply to this email.', 'alrenas' ); ?></p>

<?php if ( $additional_content ) : ?>
	<?php echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) ); ?>
<?php endif; ?>

<?php alrenas_email_signoff(); ?>

<?php
/* This action is documented in woocommerce/templates/emails/customer-processing-order.php */
do_action( 'woocommerce_email_footer', $email );

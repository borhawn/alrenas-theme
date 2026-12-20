<?php
/**
 * Email styles -- theme override.
 *
 * WooCommerce captures this file's raw output as a CSS string and inlines
 * it into every order email via Emogrifier (see WC_Email::style_inline()),
 * so this deliberately outputs bare CSS rules, not a <style> block. Colors
 * still come from WooCommerce -> Settings -> Emails so the admin keeps a
 * familiar way to adjust them; only the fonts, spacing and a couple of
 * theme-specific classes (used by our own quote email templates) are
 * hardcoded here to match the site.
 *
 * Deliberately smaller than WooCommerce's own emails/email-styles.php --
 * that file also styles a handful of newer, feature-flagged email-editor
 * layouts this theme doesn't use, which would be more version-coupled
 * risk than benefit to replicate here.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Design system colours (the "Alrenas" design system): a canvas page, a
// white card, blue-700 for actions, ink for text. The brand colour still
// follows WooCommerce -> Settings -> Emails -> Base colour.
$bg          = '#EEF4F7'; // canvas
$body_bg     = '#FFFFFF';
$base        = get_option( 'woocommerce_email_base_color', '#0F5F9D' );
$text        = '#173241'; // ink-900
$text_soft   = '#36515F'; // ink-700
$footer_text = '#566D79'; // ink-600
$tint        = '#E8F4FB'; // blue-100

$heading_font = "'Manrope', 'Segoe UI', Helvetica, Arial, sans-serif";
$body_font    = "'Source Sans 3', 'Segoe UI', Helvetica, Arial, sans-serif";
$canvas       = '#F3F9FC'; // blue-050
?>
body {
	background-color: <?php echo esc_attr( $bg ); ?>;
	margin: 0;
	padding: 0;
	font-family: <?php echo $body_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
}

#outer_wrapper {
	background-color: <?php echo esc_attr( $bg ); ?>;
}

#wrapper {
	margin: 0 auto;
	padding: 32px 12px 40px;
	width: 100%;
	max-width: 600px;
}

#template_header_image {
	padding: 0 0 20px;
	text-align: left;
}

#template_header_image img {
	width: 132px;
	height: auto;
	border: 0;
}

.email-logo-text {
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack; esc_attr() would turn its quotes into entities and break the CSS. ?>;
	font-size: 20px;
	font-weight: 700;
	color: <?php echo esc_attr( $text ); ?>;
}

#template_container {
	background-color: <?php echo esc_attr( $body_bg ); ?>;
	border-radius: 24px;
	overflow: hidden;
}

#template_header {
	background-color: <?php echo esc_attr( $body_bg ); ?>;
}

#header_wrapper {
	padding: 32px 28px 0;
	text-align: left;
}

#template_header h1,
#header_wrapper h1 {
	margin: 0;
	color: <?php echo esc_attr( $text ); ?>;
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack; esc_attr() would turn its quotes into entities and break the CSS. ?>;
	font-size: 26px;
	line-height: 1.25;
	font-weight: 600;
	text-align: left;
}

#header_wrapper table td {
	padding: 0;
}

.email-mark-cell {
	padding: 0 14px 0 0 !important;
}

.email-mark {
	display: block;
	width: 26px;
	height: 43px;
	border: 0;
}

#body_content {
	background-color: <?php echo esc_attr( $body_bg ); ?>;
}

#body_content table td {
	padding: 20px 28px 32px;
}

#body_content table td td,
#body_content table td th {
	padding: 10px 12px;
}

#body_content_inner_cell,
#body_content_inner {
	font-family: <?php echo $body_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 16px;
	line-height: 1.6;
	color: <?php echo esc_attr( $text_soft ); ?>;
	text-align: left;
}

#body_content_inner p {
	margin: 0 0 16px;
}

#body_content_inner h2 {
	margin: 28px 0 12px;
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack; esc_attr() would turn its quotes into entities and break the CSS. ?>;
	font-size: 18px;
	line-height: 1.35;
	font-weight: 600;
	color: <?php echo esc_attr( $text ); ?>;
}

#body_content_inner strong {
	color: <?php echo esc_attr( $text ); ?>;
}

#body_content_inner a,
#body_content_inner a.link {
	color: <?php echo esc_attr( $base ); ?>;
	font-weight: 600;
}

/* Tables: tone steps instead of borders. */
.td {
	padding: 12px;
	border: 0;
	font-family: <?php echo $body_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 15px;
	color: <?php echo esc_attr( $text ); ?>;
}

.order_item .td,
tfoot .td {
	background-color: <?php echo esc_attr( $canvas ); ?>;
}

.text-align-left {
	text-align: left;
}

.text-align-right {
	text-align: right;
}

.order-totals-last th,
.order-totals-last td {
	font-weight: 700;
}

/* Buttons: pill shapes, blue-700 primary, blue-100 secondary. */
.email-button {
	display: inline-block;
	margin: 8px 8px 8px 0;
	padding: 14px 28px;
	border-radius: 999px;
	background-color: <?php echo esc_attr( $base ); ?>;
	color: #ffffff !important;
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack; esc_attr() would turn its quotes into entities and break the CSS. ?>;
	font-size: 15px;
	font-weight: 700;
	text-decoration: none;
}

.email-secondary-button {
	display: inline-block;
	margin: 8px 8px 8px 0;
	padding: 14px 28px;
	border-radius: 999px;
	background-color: <?php echo esc_attr( $tint ); ?>;
	color: <?php echo esc_attr( $base ); ?> !important;
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack; esc_attr() would turn its quotes into entities and break the CSS. ?>;
	font-size: 15px;
	font-weight: 700;
	text-decoration: none;
}

.email-note-box {
	margin: 24px 0;
	padding: 20px 22px;
	border-radius: 12px;
	background-color: <?php echo esc_attr( $canvas ); ?>;
	color: <?php echo esc_attr( $text ); ?>;
	font-size: 15px;
}

.email-note-box p {
	margin: 0 0 8px;
}

.email-product {
	margin: 24px 0;
	border-radius: 12px;
	background-color: <?php echo esc_attr( $canvas ); ?>;
}

.email-product img {
	display: block;
	width: 72px;
	height: 72px;
	border-radius: 12px;
	background-color: #ffffff;
}

.email-product-name {
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack; esc_attr() would turn its quotes into entities and break the CSS. ?>;
	font-size: 17px;
	font-weight: 600;
	color: <?php echo esc_attr( $text ); ?>;
}

.email-steps {
	margin: 0 0 16px;
	padding-left: 20px;
}

.email-steps li {
	margin: 0 0 8px;
}

.email-signoff {
	margin-top: 28px;
	color: <?php echo esc_attr( $text ); ?>;
}

/* Large product photo on a tinted tile. */
.email-hero {
	margin: 8px 0 24px;
	border-radius: 16px;
	background-color: <?php echo esc_attr( $canvas ); ?>;
}

.email-hero-image {
	padding: 28px 20px 8px !important;
}

.email-hero-image img {
	display: block;
	width: 240px;
	max-width: 100%;
	height: auto;
	border-radius: 12px;
	background-color: #ffffff;
}

.email-hero-text {
	padding: 12px 24px 28px !important;
	line-height: 1.45;
}

.email-eyebrow {
	font-family: <?php echo $body_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 13px;
	font-weight: 600;
	color: <?php echo esc_attr( $base ); ?>;
}

.email-hero-name {
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 22px;
	font-weight: 600;
	color: <?php echo esc_attr( $text ); ?>;
}

.email-hero-reason {
	font-size: 15px;
	color: <?php echo esc_attr( $text_soft ); ?>;
}

/* Progress row: numbered circles. */
.email-progress {
	margin: 8px 0 28px;
}

.email-progress-step {
	padding: 0 4px !important;
}

.email-dot {
	display: inline-block;
	width: 36px;
	height: 36px;
	line-height: 36px;
	border-radius: 999px;
	background-color: <?php echo esc_attr( $tint ); ?>;
	color: <?php echo esc_attr( $base ); ?>;
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 15px;
	font-weight: 700;
	text-align: center;
}

.email-dot-done {
	background-color: <?php echo esc_attr( $base ); ?>;
	color: #ffffff;
}

.email-progress-label {
	display: inline-block;
	margin-top: 8px;
	font-size: 13px;
	line-height: 1.35;
	color: <?php echo esc_attr( $text ); ?>;
}

/* Number tiles. */
.email-stats {
	margin: 24px 0;
}

.email-stat {
	padding: 18px 8px !important;
	border-radius: 12px;
	background-color: <?php echo esc_attr( $canvas ); ?>;
	line-height: 1.3;
}

.email-gap {
	padding: 0 !important;
}

.email-stat-value {
	font-family: <?php echo $heading_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 20px;
	font-weight: 700;
	color: <?php echo esc_attr( $base ); ?>;
}

.email-stat-label {
	font-size: 13px;
	color: <?php echo esc_attr( $text_soft ); ?>;
}

/* One-line request tiles (demo, research loan). */
.email-chip {
	margin: 0 0 8px;
	border-radius: 12px;
	background-color: <?php echo esc_attr( $canvas ); ?>;
}

.email-chip td {
	padding: 14px 16px !important;
	font-size: 15px;
	line-height: 1.45;
}

.email-center {
	text-align: center;
}

#template_footer {
	background-color: <?php echo esc_attr( $bg ); ?>;
}

#template_footer td {
	padding: 12px 8px 0;
}

#credit,
#credit p {
	font-family: <?php echo $body_font; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed font stack. ?>;
	font-size: 13px;
	line-height: 1.6;
	color: <?php echo esc_attr( $footer_text ); ?>;
	text-align: left;
}

#credit a {
	color: <?php echo esc_attr( $footer_text ); ?>;
	text-decoration: underline;
}

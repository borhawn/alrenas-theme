<?php
/**
 * Callouts on the product page hero: a few points on the device photo, each
 * with a hairline and one short line of text. Products without an entry keep
 * the light panel hero (template-parts/product/hero.php).
 *
 * x and y are percentages of the square main photo, so check them whenever the
 * photo changes. An optional "from" (a y) draws a dashed line down to the dot, for
 * parts hidden inside the device. Only use specs already on the product's page.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero callouts for a product, or an empty array.
 *
 * @param WC_Product $product Product.
 * @return array<int,array> Each: x, y, value, label, optional from.
 */
function alrenas_hero_callouts( $product ) {
	$callouts = array(
		'al-balance-dyn' => array(
			array( 'x' => 43.5, 'y' => 10, 'value' => '24″', 'label' => __( 'touchscreen', 'alrenas' ) ),
			array( 'x' => 63.5, 'y' => 75.5, 'value' => '15°', 'label' => __( 'tilt in all directions', 'alrenas' ) ),
			// The pistons sit inside the base, under the round platform: a dashed line joins the two.
			array( 'x' => 52.2, 'y' => 91, 'from' => 80.8, 'value' => '50', 'label' => __( 'pneumatic resistance levels', 'alrenas' ) ),
		),
	);

	return $callouts[ $product->get_slug() ] ?? array();
}

/**
 * Floor shadow for a product's main photo, or an empty string. Drawn from the
 * outline of the device's base in that photo (same square, 1246 units wide), so
 * it follows the camera angle: a tight contact shadow, then a soft one falling
 * away to the right. Redraw it if the photo changes.
 *
 * @param WC_Product $product Product.
 * @return string Fixed SVG markup.
 */
function alrenas_hero_shadow( $product ) {
	$shadows = array(
		'al-balance-dyn' => '<path class="cast" d="M330 1050 L590 1216 L800 1262 L1150 1160 Q1200 1130 1140 1092 L950 1030 Z"/>'
			. '<path class="near" d="M284 1030 Q300 1064 420 1146 Q540 1236 616 1240 L990 1136 Q1046 1108 1000 1070 L900 1000 Z"/>'
			. '<path class="contact" d="M290 1030 Q310 1062 420 1138 Q530 1220 598 1222 L944 1122 Q974 1108 968 1070 L880 1000 Z"/>',
	);
	$shapes  = $shadows[ $product->get_slug() ] ?? '';

	return $shapes ? '<svg class="hero-shadow" viewBox="0 0 1246 1246" aria-hidden="true" focusable="false">' . $shapes . '</svg>' : '';
}

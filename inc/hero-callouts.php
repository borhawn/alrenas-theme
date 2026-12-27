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

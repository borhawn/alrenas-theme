<?php
/**
 * Floor shadows for the product photos (hero, homepage cards, Products page).
 *
 * Each shadow is drawn from the outline of the device's base in its main photo,
 * so it follows that photo's camera angle: contact, a soft near shadow, then a
 * cast one falling away to the right. The viewBox is the photo's own square.
 * Redraw a shadow if its photo changes.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Floor shadow for a product's main photo, or an empty string.
 *
 * @param string $slug Product slug.
 * @return string Fixed SVG markup.
 */
function alrenas_product_shadow( $slug ) {
	$shadows = array(
		'al-balance-stabilometric' => array(
			1326,
			'M400 1230 L820 1312 L1130 1290 Q1200 1240 1150 1150 L960 960 Z',
			'M352 1200 Q360 1250 440 1272 L820 1326 Q900 1322 930 1262 L1000 960 L900 960 Z',
			'M356 1210 Q372 1250 440 1262 L820 1314 Q890 1310 918 1250 L984 960 L900 960 Z',
		),
		'al-balance-dyn'           => array(
			1246,
			'M330 1050 L590 1216 L800 1262 L1150 1160 Q1200 1130 1140 1092 L950 1030 Z',
			'M284 1030 Q300 1064 420 1146 Q540 1236 616 1240 L990 1136 Q1046 1108 1000 1070 L900 1000 Z',
			'M290 1030 Q310 1062 420 1138 Q530 1220 598 1222 L944 1122 Q974 1108 968 1070 L880 1000 Z',
		),
		// Raised frame on casters: the contact shadow sits under the wheels only.
		'standing-balance-trainer' => array(
			1294,
			'M200 1020 L520 1200 L760 1240 L1290 1060 L1240 960 L800 800 Z',
			'M190 990 L520 1176 L1140 990 L800 800 Z',
			'M20 1022 a34 9 0 1 0 68 0 a34 9 0 1 0 -68 0 M352 1228 a36 9 0 1 0 72 0 a36 9 0 1 0 -72 0 M1218 956 a34 9 0 1 0 68 0 a34 9 0 1 0 -68 0',
		),
	);

	if ( ! isset( $shadows[ $slug ] ) ) {
		return '';
	}

	list( $side, $cast, $near, $contact ) = $shadows[ $slug ];

	return '<svg class="floor-shadow" viewBox="0 0 ' . $side . ' ' . $side . '" aria-hidden="true" focusable="false">'
		. '<path class="cast" d="' . $cast . '"/><path class="near" d="' . $near . '"/><path class="contact" d="' . $contact . '"/></svg>';
}

/**
 * A product's main photo standing on its floor shadow.
 *
 * @param int    $product_id Product ID.
 * @param string $sizes      The image's sizes attribute.
 * @return string HTML, or an empty string without a photo.
 */
function alrenas_product_device( $product_id, $sizes ) {
	$image = get_the_post_thumbnail( $product_id, 'large', array( 'sizes' => $sizes ) );

	return $image ? '<div class="product-device">' . alrenas_product_shadow( get_post_field( 'post_name', $product_id ) ) . $image . '</div>' : '';
}

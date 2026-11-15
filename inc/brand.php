<?php
/**
 * Design system version 2: the brand layer and the three-block signature.
 *
 * assets/css/brand.css loads last on every frontend view, on top of the page
 * stylesheets. Removing the require in functions.php turns the whole layer off.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the signature SVG: a tall blue slab, a teal square and a tall navy slab.
 *
 * @param string $class   Extra classes (sig-crest, sig-corner, sig-platform ...).
 * @param string $variant 'default' or 'off' (the 404 page's fallen version).
 * @return string
 */
function alrenas_signature( $class = '', $variant = 'default' ) {
	$classes = trim( 'sig ' . $class );

	if ( 'off' === $variant ) {
		return '<svg class="' . esc_attr( $classes . ' sig-off' ) . '" viewBox="0 0 400 380" aria-hidden="true" focusable="false">'
			. '<rect class="b" x="60" y="80" width="112" height="300" rx="28"/>'
			. '<rect class="n" x="188" y="136" width="104" height="244" rx="28"/>'
			. '<rect class="t" x="188" y="56" width="64" height="64" rx="20"/>'
			. '</svg>';
	}

	return '<svg class="' . esc_attr( $classes ) . '" viewBox="0 0 232 380" aria-hidden="true" focusable="false">'
		. '<rect class="b" width="112" height="300" rx="28"/>'
		. '<rect class="t" x="128" y="56" width="64" height="64" rx="20"/>'
		. '<rect class="n" x="128" y="136" width="104" height="244" rx="28"/>'
		. '</svg>';
}

/**
 * Enqueue the brand layer after every other theme stylesheet.
 */
function alrenas_enqueue_brand_layer() {
	if ( is_admin() ) {
		return;
	}

	$dependencies = array( 'alrenas-wordpress', 'alrenas-fluentforms' );
	foreach ( array( 'alrenas-quote-modal', 'alrenas-quote-view', 'alrenas-woocommerce', 'alrenas-blog-card' ) as $handle ) {
		if ( wp_style_is( $handle, 'enqueued' ) ) {
			$dependencies[] = $handle;
		}
	}

	wp_enqueue_style(
		'alrenas-brand',
		get_theme_file_uri( 'assets/css/brand.css' ),
		$dependencies,
		alrenas_asset_version( 'assets/css/brand.css' )
	);

	wp_enqueue_script(
		'alrenas-brand',
		get_theme_file_uri( 'assets/js/brand.js' ),
		array(),
		alrenas_asset_version( 'assets/js/brand.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'alrenas_enqueue_brand_layer', 20 );

/**
 * Mark the document before first paint so signatures wait for their entrance.
 * Without scripts the class is never set and the signatures simply show.
 */
function alrenas_brand_head_flag() {
	echo "<script>document.documentElement.classList.add('sig-ready');</script>\n";
}
add_action( 'wp_head', 'alrenas_brand_head_flag', 2 );

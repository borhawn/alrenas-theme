<?php
/**
 * Product pages in chapters: a few topics in the order buyers decide, with a bar that shows
 * where you are. Used by the Al Balance DYN.
 *
 * On a local site the former layout stays viewable at /product/al-balance-dyn-old/. To drop it,
 * remove the request filter below, the showcase branch in single-product.php and the parts in
 * template-parts/product/showcase/ that chapters.php doesn't load (all but platform.php).
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ALRENAS_CHAPTERS = array( 'al-balance-dyn' );

/** Whether the site runs on the development machine. Goes by its address: wp-config.php, with its "local" label, can be copied to the live site. */
function alrenas_is_this_mac() {
	return 'localhost' === wp_parse_url( home_url(), PHP_URL_HOST );
}

/** Whether this request shows the former layout. */
function alrenas_is_old_layout() {
	return ! empty( $GLOBALS['alrenas_old_layout'] );
}

/** Whether this request shows a product in chapters. */
function alrenas_is_chapters() {
	return ! alrenas_is_old_layout() && is_singular( 'product' ) && in_array( get_post_field( 'post_name', get_queried_object_id() ), ALRENAS_CHAPTERS, true );
}

add_filter(
	'request',
	function ( $vars ) {
		$slug = $vars['product'] ?? '';
		$base = preg_replace( '/-old$/', '', $slug );
		if ( $base !== $slug && alrenas_is_this_mac() && in_array( $base, ALRENAS_CHAPTERS, true ) ) {
			$GLOBALS['alrenas_old_layout'] = true;
			$vars['product']               = $base;
			$vars['name']                  = $base;
		}
		return $vars;
	}
);

add_filter( 'redirect_canonical', fn( $url ) => alrenas_is_old_layout() ? false : $url );
add_filter( 'rank_math/frontend/robots', fn( $robots ) => alrenas_is_old_layout() ? array( 'index' => 'noindex', 'follow' => 'nofollow' ) : $robots );
add_filter( 'body_class', fn( $classes ) => alrenas_is_chapters() ? array_merge( $classes, array( 'has-chapters' ) ) : $classes );

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( alrenas_is_chapters() ) {
			wp_enqueue_style( 'alrenas-chapters', get_theme_file_uri( 'assets/css/chapters.css' ), array( 'alrenas-brand' ), alrenas_asset_version( 'assets/css/chapters.css' ) );
			wp_enqueue_script( 'alrenas-chapters', get_theme_file_uri( 'assets/js/chapters.js' ), array(), alrenas_asset_version( 'assets/js/chapters.js' ), true );
		}
	},
	100
);

/** Chapter copy. Facts and media come from inc/showcase.php. */
function alrenas_chapters_content() {
	$dir = '2026/12/al-balance-dyn-';

	return array(
		'nav'      => array(
			'overview' => __( 'Overview', 'alrenas' ),
			'platform' => __( 'Platform', 'alrenas' ),
			'test'     => __( 'Assess', 'alrenas' ),
			'train'    => __( 'Train', 'alrenas' ),
			'track'    => __( 'Track', 'alrenas' ),
			'who'      => __( 'Who it’s for', 'alrenas' ),
			'specs'    => __( 'Specs', 'alrenas' ),
		),
		'overview' => array(
			'heading' => __( 'One device to assess, train and track balance', 'alrenas' ),
			// One story: the patient is tested, trains on the moving platform, then the therapist goes through the results.
			'tiles'   => array(
				array( 'to' => 'test', 'title' => __( 'Assess', 'alrenas' ), 'text' => __( 'See where balance breaks down', 'alrenas' ), 'clip' => $dir . 'clip-test.mp4' ),
				array( 'to' => 'train', 'title' => __( 'Train', 'alrenas' ), 'text' => __( 'Play games on a platform that tilts', 'alrenas' ), 'clip' => $dir . 'clip-train.mp4' ),
				array( 'to' => 'track', 'title' => __( 'Track', 'alrenas' ), 'text' => __( 'Compare results between sessions', 'alrenas' ), 'clip' => $dir . 'clip-track.mp4' ),
			),
		),
		'who'      => array(
			'heading' => __( 'What it does for you', 'alrenas' ),
			'roles'   => array(
				array(
					'title'  => __( 'Clinic owners', 'alrenas' ),
					'photo'  => '2024/09/DSC_0118.webp',
					'points' => array(
						array( __( 'One device for many patients', 'alrenas' ), __( 'Athletes, recovery, older adults and neurological rehab.', 'alrenas' ), 'patients' ),
						array( __( 'Testing, training and reports together', 'alrenas' ), __( 'One system with a 24″ touchscreen.', 'alrenas' ), 'overview' ),
						array( __( 'Covered for the long term', 'alrenas' ), __( '2-year warranty and 10 years of spare parts.', 'alrenas' ), 'specs' ),
					),
				),
				array(
					'title'  => __( 'Doctors and therapists', 'alrenas' ),
					'photo'  => $dir . 'postural-stability-results-screen.webp',
					'points' => array(
						array( __( 'Tests you already know', 'alrenas' ), __( 'mCTSIB, BESS, Limits of Stability and fall risk.', 'alrenas' ), 'test' ),
						array( __( 'Training set by the results', 'alrenas' ), __( 'Results set each patient’s games and exercises automatically.', 'alrenas' ), 'train' ),
						array( __( 'Progress you can show', 'alrenas' ), __( 'Compare sessions side by side and export PDF or Excel.', 'alrenas' ), 'track' ),
					),
				),
				array(
					'title'  => __( 'Clubs and athletes', 'alrenas' ),
					'photo'  => '2024/09/lunges.webp',
					'points' => array(
						array( __( 'Make balance as hard as you need', 'alrenas' ), __( 'Up to 15° tilt and 50 resistance levels, enough to challenge a trained athlete.', 'alrenas' ), 'platform' ),
						array( __( 'Train the moment before a fall', 'alrenas' ), __( 'Athletes practice regaining control on a moving platform, before they need it in a game.', 'alrenas' ), 'train' ),
						array( __( 'Find the weaker leg', 'alrenas' ), __( 'Compare left and right, train the difference, then test again.', 'alrenas' ), 'test' ),
					),
				),
			),
			'patients' => __( 'Who trains on it', 'alrenas' ),
		),
		'test'     => array(
			'heading' => __( 'Balance and fall risk tests', 'alrenas' ),
			'strong'  => __( 'Know what to work on.', 'alrenas' ),
			'lead'    => __( 'See exactly where balance breaks down, on a fixed or a moving platform. Set protocols keep every result comparable.', 'alrenas' ),
		),
		'train'    => array(
			'heading'   => __( 'Balance training that plays like a game', 'alrenas' ),
			'strong'    => __( 'Patients steer with their body weight.', 'alrenas' ),
			'lead'      => __( 'They see every move on screen instantly, and the platform measures their balance as they play.', 'alrenas' ),
			'exercises' => __( 'See the guided exercises', 'alrenas' ),
		),
		'track'    => array(
			'heading' => __( 'Patient progress and reports', 'alrenas' ),
			'strong'  => __( 'Show patients how far they’ve come.', 'alrenas' ),
			'lead'    => __( 'Every test, exercise and game is saved to their profile.', 'alrenas' ),
		),
		'platform' => array(
			'heading' => __( 'A platform that moves with the patient', 'alrenas' ),
			'strong'  => __( 'From steady support to a real challenge.', 'alrenas' ),
			'lead'    => __( 'Lock it for a steady test, or let it tilt for a challenge. You decide how far and how freely.', 'alrenas' ),
		),
		'specs'    => array(
			'heading' => __( 'Specifications and safety', 'alrenas' ),
			'strong'  => __( 'What you need to approve it.', 'alrenas' ),
			'lead'    => __( 'Certificates, technical details and answers for your purchasing team.', 'alrenas' ),
			'details' => __( 'Full specifications', 'alrenas' ),
			'other'   => __( 'Tests, training and safety', 'alrenas' ), // Clearer than "Other", the default name of the last group.
			'quote'   => __( 'What we need to prepare your quote', 'alrenas' ),
			'catalog' => __( 'Download the catalog (PDF)', 'alrenas' ),
		),
	);
}

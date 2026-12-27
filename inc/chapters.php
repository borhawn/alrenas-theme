<?php
/**
 * Test layout for the Al Balance DYN page: a few chapters in the order buyers decide.
 *
 * Seen only at /product/al-balance-dyn-new/ and only on a local site. The real page is
 * untouched. To drop the test, delete this file, its require in functions.php, the branch in
 * single-product.php, template-parts/product/chapters.php, chapters.css and chapters.js.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ALRENAS_CHAPTERS_TEST = array( 'al-balance-dyn-new' => 'al-balance-dyn' );

/** Whether this request shows the test layout. */
function alrenas_is_chapters() {
	return ! empty( $GLOBALS['alrenas_chapters'] );
}

add_filter(
	'request',
	function ( $vars ) {
		$slug = $vars['product'] ?? '';
		if ( 'local' === wp_get_environment_type() && isset( ALRENAS_CHAPTERS_TEST[ $slug ] ) ) {
			$GLOBALS['alrenas_chapters'] = true;
			$vars['product']             = ALRENAS_CHAPTERS_TEST[ $slug ];
			$vars['name']                = ALRENAS_CHAPTERS_TEST[ $slug ];
		}
		return $vars;
	}
);

add_filter( 'redirect_canonical', fn( $url ) => alrenas_is_chapters() ? false : $url );
add_filter( 'rank_math/frontend/robots', fn( $robots ) => alrenas_is_chapters() ? array( 'index' => 'noindex', 'follow' => 'nofollow' ) : $robots );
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
			'who'      => __( 'Who it’s for', 'alrenas' ),
			'test'     => __( 'Test', 'alrenas' ),
			'train'    => __( 'Train', 'alrenas' ),
			'track'    => __( 'Track', 'alrenas' ),
			'platform' => __( 'Platform', 'alrenas' ),
			'specs'    => __( 'Specs', 'alrenas' ),
		),
		'overview' => array(
			'heading' => __( 'One device to test, train and track balance', 'alrenas' ),
			'tiles'   => array(
				array( 'to' => 'test', 'title' => __( 'Test', 'alrenas' ), 'text' => __( 'Find where balance breaks down', 'alrenas' ), 'photo' => $dir . 'limits-of-stability-patient-poster.webp' ),
				array( 'to' => 'train', 'title' => __( 'Train', 'alrenas' ), 'text' => __( 'Exercises that play like games', 'alrenas' ), 'photo' => $dir . 'plane-game-patient-poster.webp' ),
				array( 'to' => 'track', 'title' => __( 'Track', 'alrenas' ), 'text' => __( 'Progress and reports per patient', 'alrenas' ), 'photo' => $dir . 'postural-stability-results-screen.webp' ),
				array( 'to' => 'platform', 'title' => __( 'Platform', 'alrenas' ), 'text' => __( 'Fixed or tilting, for every level', 'alrenas' ), 'photo' => $dir . 'platform-close-up.webp' ),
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
					'title'  => __( 'Sports clubs', 'alrenas' ),
					'photo'  => '2024/09/lunges.webp',
					'points' => array(
						array( __( 'Left leg against right leg', 'alrenas' ), __( 'Reveal side differences before returning to sport.', 'alrenas' ), 'test' ),
						array( __( 'Harder as the athlete improves', 'alrenas' ), __( 'Up to 15° tilt and 50 resistance levels.', 'alrenas' ), 'platform' ),
						array( __( 'A profile for every athlete', 'alrenas' ), __( 'Tests, exercises and games in one record.', 'alrenas' ), 'track' ),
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
			'strong'    => __( 'A score to beat instead of repetitions to count.', 'alrenas' ),
			'lead'      => __( 'Patients steer with their body weight, and the platform measures their balance as they play. Test results set the games for each patient.', 'alrenas' ),
			'dual'      => __( 'Dual-task:', 'alrenas' ),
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
			'more'    => array(
				'details'     => __( 'Full specifications', 'alrenas' ),
				'comparison'  => __( 'Compare with the Biodex Balance System SD', 'alrenas' ),
				'procurement' => __( 'What we need to prepare your quote', 'alrenas' ),
				'faq'         => __( 'Frequently asked questions', 'alrenas' ),
			),
			'catalog' => __( 'Download the catalog (PDF)', 'alrenas' ),
		),
	);
}

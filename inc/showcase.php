<?php
/**
 * Showcase layout for product pages: photo- and clip-led sections that show
 * what a device does (games, touchscreen, people, platform, tests, records)
 * in place of the text-led purpose, workflow, story, software, applications
 * and note sections. A product without an entry here keeps the standard page.
 *
 * Media is looked up by its path under uploads, so the entries keep working
 * after the site is copied to another install.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Attachment ID for a file under wp-content/uploads.
 *
 * @param string $file Path relative to the uploads folder.
 * @return int 0 when the file isn't in the Media Library.
 */
function alrenas_media_id( $file ) {
	static $ids = null;

	if ( null === $ids ) {
		$ids = get_transient( 'alrenas_showcase_media' );
		$ids = is_array( $ids ) ? $ids : array();
	}

	if ( empty( $ids[ $file ] ) || get_post_meta( $ids[ $file ], '_wp_attached_file', true ) !== $file ) {
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_wp_attached_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- cached below.
				'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- cached below.
			)
		);

		$ids[ $file ] = $found ? (int) $found[0] : 0;
		if ( $found ) {
			set_transient( 'alrenas_showcase_media', $ids, MONTH_IN_SECONDS );
		}
	}

	return $ids[ $file ];
}

/**
 * A photo from the uploads folder.
 *
 * @param string $file  Path relative to the uploads folder.
 * @param string $sizes The sizes attribute.
 * @param string $alt   Alt text; empty uses the one in the Media Library.
 * @return string
 */
function alrenas_showcase_photo( $file, $sizes, $alt = '' ) {
	$attr = array( 'sizes' => $sizes );
	if ( $alt ) {
		$attr['alt'] = $alt;
	}

	return wp_get_attachment_image( alrenas_media_id( $file ), 'large', false, $attr );
}

/**
 * A looping screen recording with its poster ({name}.{ext} + {name}-poster.webp).
 *
 * @param string $file Path of the clip relative to the uploads folder.
 * @return string
 */
function alrenas_showcase_clip( $file ) {
	return alrenas_product_media_html( alrenas_media_id( $file ), alrenas_media_id( preg_replace( '/\.\w+$/', '-poster.webp', $file ) ) );
}

/**
 * Showcase content for a product, or an empty array for the standard page.
 *
 * @param WC_Product $product Product.
 * @return array
 */
function alrenas_showcase( $product ) {
	$dir = '2026/12/al-balance-dyn-';

	$all = array(
		'al-balance-dyn' => array(
			'games'    => array(
				'heading' => __( 'Balance training that plays like a game', 'alrenas' ),
				'lead'    => __( 'Patients steer with their body weight and see every move on screen instantly. The platform measures their balance as they play.', 'alrenas' ),
				'patient' => $dir . 'plane-game-patient.mp4', // Playing the plane game, so that game comes first.
				'items'   => array(
					array( 'title' => __( 'Plane', 'alrenas' ), 'text' => __( 'Lean to fly through the rings.', 'alrenas' ), 'clip' => $dir . 'plane-game.webm' ),
					array( 'title' => __( '3D maze', 'alrenas' ), 'text' => __( 'Shift weight to roll the ball to the exit.', 'alrenas' ), 'clip' => $dir . '3d-maze-game.webm' ),
					array( 'title' => __( 'Tennis', 'alrenas' ), 'text' => __( 'Move side to side to return the ball.', 'alrenas' ), 'clip' => $dir . 'tennis-game.webm' ),
				),
				'facts'   => array(
					array( 'gamepad', __( 'Fun for the patient', 'alrenas' ), __( 'A score to beat instead of repetitions to count.', 'alrenas' ) ),
					array( 'tuning-2', __( 'Set from test results', 'alrenas' ), __( 'Results set each patient’s games and exercises automatically.', 'alrenas' ) ),
					array( 'graph-up', __( 'Measured every time', 'alrenas' ), __( 'Four load cells track each weight shift, and every game is saved.', 'alrenas' ) ),
				),
			),
			'touch'    => array(
				'heading' => __( 'Touchscreen games for dual-task balance', 'alrenas' ),
				'lead'    => __( 'The patient focuses on a second task on the 24″ touchscreen. The platform measures how well they keep their balance.', 'alrenas' ),
				'patient' => $dir . 'touchscreen-second-task.mp4',
				'items'   => array(
					array( 'title' => __( 'Matching cards', 'alrenas' ), 'text' => __( 'Find the pairs while staying balanced.', 'alrenas' ), 'clip' => $dir . 'cognitive-memory-game.mp4' ),
					array( 'title' => __( 'Target tap', 'alrenas' ), 'text' => __( 'Hit each target while staying balanced.', 'alrenas' ), 'clip' => $dir . 'cognitive-target-game.mp4' ),
				),
			),
			'people'   => array(
				'heading' => __( 'Who uses the Al Balance DYN', 'alrenas' ),
				'lead'    => __( 'One device, set to the person standing on it.', 'alrenas' ),
				'items'   => array(
					array( 'title' => __( 'Athletes', 'alrenas' ), 'text' => __( 'Compare left and right leg, then train on a moving surface before returning to sport.', 'alrenas' ), 'photo' => '2024/09/lunges.webp', 'alt' => __( 'Two athletes doing lunges in a gym', 'alrenas' ), 'focus' => '40% 40%' ),
					array( 'title' => __( 'Injury and surgery recovery', 'alrenas' ), 'text' => __( 'Start on a fixed platform and add movement as the knee, ankle or hip gets stronger.', 'alrenas' ), 'photo' => '2024/09/equipment.webp', 'alt' => __( 'Man with a taped knee using a walker in a gym', 'alrenas' ), 'focus' => '32% 50%' ),
					array( 'title' => __( 'Older adults', 'alrenas' ), 'text' => __( 'Check fall risk, then practice balance between two side bars.', 'alrenas' ), 'photo' => '2024/11/Elderly-People-Balance-Importance.webp', 'alt' => __( 'Older man balancing with his arms out in a park', 'alrenas' ), 'focus' => '50% 30%' ),
					array( 'title' => __( 'Neurological patients', 'alrenas' ), 'text' => __( 'Balance during a second task, for stroke, Parkinson’s and MS programs.', 'alrenas' ), 'photo' => '2026/12/older-patient-with-clinician.webp', 'alt' => __( 'Older patient talking with a clinician', 'alrenas' ), 'focus' => '22% 50%' ),
				),
				'note'    => __( 'Running a balance study? We lend devices to research teams free of charge.', 'alrenas' ),
				'link'    => __( 'Ask about a research loan', 'alrenas' ),
			),
			'platform' => array(
				'heading' => __( 'A platform that moves with the patient', 'alrenas' ),
				'lead'    => __( 'Lock it for a steady test. Let it tilt for a challenge. You decide how far and how freely.', 'alrenas' ),
				'photo'   => $dir . 'platform-close-up.webp', // assets/js/platform-demo.js is fitted to this photo.
				'try'     => __( 'Try it yourself', 'alrenas' ),
				'hint'    => __( 'Drag the dot to shift the patient’s weight.', 'alrenas' ),
				'dot'     => __( 'Patient’s weight. Move it with the arrow keys.', 'alrenas' ),
				'tilt'    => __( 'Tilt', 'alrenas' ),
				'resist'  => __( 'Pneumatic resistance', 'alrenas' ),
				'items'   => array(
					array( 'title' => __( 'Tilts under the feet', 'alrenas' ), 'text' => __( 'Up to 15° in every direction.', 'alrenas' ), 'photo' => '2024/09/Plate6386.00_00_02_23.Still002.webp', 'focus' => '50% 50%' ),
					array( 'title' => __( 'One leg or two', 'alrenas' ), 'text' => __( 'Test each side on its own and compare.', 'alrenas' ), 'photo' => '2024/09/Plate6386.00_01_34_40.Still008.webp', 'focus' => '62% 50%' ),
					array( 'title' => __( 'Foam pad', 'alrenas' ), 'text' => __( 'A soft surface for harder tests and exercises.', 'alrenas' ), 'photo' => '2024/09/DSC_0112.webp', 'focus' => '50% 50%' ),
					array( 'title' => __( 'Side bars to hold', 'alrenas' ), 'text' => __( 'Support on both sides at every level.', 'alrenas' ), 'photo' => '2024/09/DSC_0118.webp', 'focus' => '58% 50%' ),
				),
			),
			'tests'    => array(
				'heading'   => __( 'Balance tests and what they measure', 'alrenas' ),
				'lead'      => __( 'See exactly where balance breaks down, on a fixed or a moving platform. Set protocols keep every result comparable.', 'alrenas' ),
				'items'     => array(
					// Best known and most used in clinics first.
					array( 'title' => __( 'mCTSIB', 'alrenas' ), 'icon' => 'eye', 'text' => __( 'How much they rely on vision, body sense and the inner ear.', 'alrenas' ), 'measure' => __( 'Sway index per condition', 'alrenas' ), 'clip' => $dir . 'mctsib-test.mp4' ),
					array( 'title' => __( 'Limits of Stability', 'alrenas' ), 'icon' => 'spokes', 'text' => __( 'How far they can safely lean without stepping. The result sets their games and exercises automatically.', 'alrenas' ), 'measure' => __( 'Reach in 8 directions', 'alrenas' ), 'clip' => $dir . 'limits-of-stability-test-and-results.mp4' ),
					array( 'title' => __( 'Fall risk', 'alrenas' ), 'icon' => 'falling', 'text' => __( 'Eyes open, then closed, compared with published normative data.', 'alrenas' ), 'measure' => __( 'Sway velocity (cm/s)', 'alrenas' ), 'clip' => $dir . 'fall-risk-test.mp4' ),
					array( 'title' => __( 'BESS', 'alrenas' ), 'icon' => 'one-leg', 'text' => __( 'Double-leg, single-leg and tandem stance, on firm ground and foam.', 'alrenas' ), 'measure' => __( 'Sway index per stance', 'alrenas' ), 'clip' => $dir . 'bess-test.mp4' ),
					array( 'title' => __( 'Postural stability', 'alrenas' ), 'icon' => 'rings', 'text' => __( 'How steadily the patient stands.', 'alrenas' ), 'measure' => __( 'Stability index', 'alrenas' ), 'clip' => $dir . 'postural-stability-test.mp4' ),
					array( 'title' => __( 'Bilateral comparison', 'alrenas' ), 'icon' => 'left-right', 'text' => __( 'Left leg against right leg, to reveal hidden side differences.', 'alrenas' ), 'measure' => __( 'Sway index per side', 'alrenas' ), 'clip' => $dir . 'bilateral-comparison-test.mp4' ),
					array( 'title' => __( 'Motor control', 'alrenas' ), 'icon' => 'dot-ring', 'text' => __( 'How fast and how accurately they react to a moving target.', 'alrenas' ), 'measure' => __( 'Reaction speed and accuracy', 'alrenas' ), 'clip' => $dir . 'motor-control-test.webm' ),
				),
			),
			'records'  => array(
				'heading' => __( 'Patient profiles, progress and reports', 'alrenas' ),
				'lead'    => __( 'See how each patient did today, and how far they’ve come.', 'alrenas' ),
				'items'   => array(
					array( 'users-group-rounded', __( 'A profile for every patient', 'alrenas' ), __( 'Tests, exercises and games in one record.', 'alrenas' ) ),
					array( 'pulse-2', __( 'Results after each session', 'alrenas' ), __( 'Ready to go through with the patient.', 'alrenas' ) ),
					array( 'graph-up', __( 'Comparison over time', 'alrenas' ), __( 'Put two or more results side by side.', 'alrenas' ) ),
					array( 'download-minimalistic', __( 'PDF and Excel export', 'alrenas' ), __( 'Detailed, per patient, for the file or for research.', 'alrenas' ) ),
					array( 'global', __( 'Your language and units', 'alrenas' ), __( 'English, German, Spanish, Malay or Turkish. Metric or imperial.', 'alrenas' ) ),
				),
				// The first screen is shown large.
				'screens' => array(
					array( 'title' => __( 'Postural stability results', 'alrenas' ), 'photo' => $dir . 'postural-stability-results-screen.webp' ),
					array( 'title' => __( 'Limits of Stability results', 'alrenas' ), 'photo' => $dir . 'limits-of-stability-results-screen.webp' ),
					array( 'title' => __( 'mCTSIB results', 'alrenas' ), 'photo' => $dir . 'mctsib-results-screen.webp' ),
				),
			),
			// After the reports, because the results set the training.
			'training' => array(
				'heading' => __( 'Then train what the test shows', 'alrenas' ),
				'lead'    => __( 'The results set each patient’s exercises automatically. Pick one to see it on screen.', 'alrenas' ),
				'items'   => array(
					array( 'title' => __( 'Weight shift', 'alrenas' ), 'icon' => 'weight-shift', 'clip' => $dir . 'weight-shift-training.webm' ),
					array( 'title' => __( 'Weight bearing', 'alrenas' ), 'icon' => 'weight-bearing', 'clip' => $dir . 'weight-bearing-training.webm' ),
					array( 'title' => __( 'Maze control', 'alrenas' ), 'icon' => 'maze', 'clip' => $dir . 'maze-control-training.webm' ),
					array( 'title' => __( 'Random control', 'alrenas' ), 'icon' => 'random-path', 'clip' => $dir . 'random-control-training.mp4' ),
					array( 'title' => __( 'Postural stability', 'alrenas' ), 'icon' => 'rings', 'clip' => $dir . 'postural-stability-training.mp4' ),
					array( 'title' => __( 'Motor control', 'alrenas' ), 'icon' => 'dot-ring', 'clip' => $dir . 'motor-control-training.mp4' ),
				),
			),
			// Shown with the specifications. Both certificates are dated June 20, 2025.
			'certificates' => array(
				'heading' => __( 'Tested by an independent accredited lab', 'alrenas' ),
				'items'   => array(
					array( 'title' => __( 'Electrical safety', 'alrenas' ), 'text' => __( 'IEC 60601-1, passed June 2025', 'alrenas' ), 'photo' => $dir . 'electrical-safety-certificate.webp' ),
					array( 'title' => __( 'Electromagnetic compatibility', 'alrenas' ), 'text' => __( 'IEC 60601-1-2, passed June 2025', 'alrenas' ), 'photo' => $dir . 'emc-certificate.webp' ),
				),
			),
			// What the device is, for schema and image text. The H1 sells the experience instead.
			'type_name' => __( 'Dynamic Balance Trainer', 'alrenas' ),
			'video_poster' => $dir . 'video-poster.webp', // Still frame shown until the YouTube video is played.
			'headings' => array(
				'video'   => __( 'Watch it in use', 'alrenas' ),
				'gallery' => __( 'Al Balance DYN photos', 'alrenas' ),
			),
		),
	);

	return $all[ $product->get_slug() ] ?? array();
}

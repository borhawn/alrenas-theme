<?php
/**
 * Guided quote form ("Get your balance solution"): the questions, the
 * recommendation rules and the lead details stored on the quote order.
 *
 * The questions live here once and are printed by
 * template-parts/quotes/guided-form.php. intake.php validates answers
 * against this map, so only known option keys are ever stored.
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
 * Product slugs the recommendation can point to. URLs never change, so
 * slugs are a safe key.
 */
function alrenas_guided_products() {
	return array(
		'stabilometric' => array(
			'slug'    => 'al-balance-stabilometric',
			'catalog' => '/wp-content/uploads/2024/09/Al-Balance-Static-Balance-Analysis-and-Exercise-Device.pdf',
			'what'    => __( 'balance training platform', 'alrenas' ),
		),
		'dyn'           => array(
			'slug'    => 'al-balance-dyn',
			'catalog' => '/wp-content/uploads/2024/09/Al-Balance-Dyn-Dynamic-Balance-Analysis-and-Exercise-Device.pdf',
			'what'    => __( 'dynamic balance trainer', 'alrenas' ),
		),
		'sbt'           => array(
			'slug'    => 'standing-balance-trainer',
			'catalog' => '',
			'what'    => __( 'supported standing balance trainer', 'alrenas' ),
		),
	);
}

/**
 * Catalog PDF for a product: the one set on the product, so replacing it there
 * updates the form and the emails too. Falls back to the path in the map above.
 *
 * @param WC_Product $product  Product.
 * @param string     $fallback Path from alrenas_guided_products().
 * @return string URL or ''.
 */
function alrenas_guided_catalog_url( $product, $fallback ) {
	$document_id = $product ? (int) alrenas_get_product_meta( $product->get_id(), 'document_id', 0 ) : 0;
	$url         = $document_id ? wp_get_attachment_url( $document_id ) : '';

	return $url ? $url : ( $fallback ? home_url( $fallback ) : '' );
}

/**
 * The questions. Each option's 'points' feed the recommendation. 'retired'
 * questions and options are no longer asked, only shown on older requests.
 *
 * @return array
 */
function alrenas_guided_questions() {
	return array(
		'groups'    => array(
			'label'   => __( 'Tell us about your patients', 'alrenas' ),
			'hint'    => __( 'Choose all that apply.', 'alrenas' ),
			'type'    => 'multi',
			'options' => array(
				'neuro' => array( 'icon' => 'brain', 'label' => __( 'Stroke and neurological', 'alrenas' ), 'points' => array( 'sbt' => 1 ), 'reason' => __( 'it supports patients from foot to hip so they can stand safely and train balance while standing.', 'alrenas' ) ),
				'ortho' => array( 'icon' => 'bandage', 'label' => __( 'Injury or surgery', 'alrenas' ), 'points' => array( 'dyn' => 1 ), 'reason' => __( 'the platform tilts up to 15° with 50 resistance levels, so training can get harder as patients improve.', 'alrenas' ) ),
				'older' => array( 'icon' => 'walking', 'label' => __( 'Older adults', 'alrenas' ), 'points' => array( 'stabilometric' => 1 ), 'reason' => __( 'it runs standard balance tests such as mCTSIB and Limits of Stability on a force platform and reports the scores.', 'alrenas' ) ),
				'sports' => array( 'icon' => 'running-round', 'label' => __( 'Athletes', 'alrenas' ), 'points' => array( 'dyn' => 2 ), 'reason' => __( 'the platform tilts up to 15° with 50 resistance levels, so training can get harder as patients improve.', 'alrenas' ) ),
				'research' => array( 'icon' => 'clipboard-list', 'label' => __( 'Research participants', 'alrenas' ), 'points' => array( 'stabilometric' => 1 ), 'reason' => __( 'it saves every test per patient and exports PDF and Excel reports.', 'alrenas' ) ),
				'other' => array( 'icon' => 'more', 'label' => __( 'Other', 'alrenas' ) ),
			),
		),
		// What they want to achieve says more about the right device than who they treat, so it counts more.
		'goal'      => array(
			'label'   => __( 'What do you want to improve?', 'alrenas' ),
			'hint'    => __( 'Choose all that apply.', 'alrenas' ),
			'type'    => 'multi',
			'options' => array(
				'fall_risk' => array( 'icon' => 'falling', 'label' => __( 'Find fall risk early', 'alrenas' ), 'points' => array( 'stabilometric' => 2 ), 'reason' => __( 'it runs standard balance tests such as mCTSIB and Limits of Stability on a force platform and reports the scores.', 'alrenas' ) ),
				'stand' => array( 'icon' => 'stand-up', 'label' => __( 'Help them stand safely', 'alrenas' ), 'points' => array( 'sbt' => 3 ), 'reason' => __( 'it supports patients from foot to hip so they can stand safely and train balance while standing.', 'alrenas' ) ),
				'motivate' => array( 'icon' => 'gamepad', 'label' => __( 'Keep them motivated', 'alrenas' ) ),
				'challenge' => array( 'icon' => 'dumbbell', 'label' => __( 'Challenge them more', 'alrenas' ), 'points' => array( 'dyn' => 2 ), 'reason' => __( 'the platform tilts up to 15° with 50 resistance levels, so training can get harder as patients improve.', 'alrenas' ) ),
				'progress' => array( 'icon' => 'graph-up', 'label' => __( 'Track and report progress', 'alrenas' ), 'points' => array( 'stabilometric' => 1 ), 'reason' => __( 'it saves every test per patient and exports PDF and Excel reports.', 'alrenas' ) ),
				'other' => array( 'icon' => 'more', 'label' => __( 'Something else', 'alrenas' ) ),
			),
		),
		'role'      => array(
			'label'   => __( 'Where will they train?', 'alrenas' ),
			'type'    => 'single',
			'options' => array(
				'hospital' => array( 'icon' => 'hospital', 'label' => __( 'Hospital', 'alrenas' ) ),
				'clinic' => array( 'icon' => 'stethoscope', 'label' => __( 'Rehab or physio clinic', 'alrenas' ) ),
				'sports' => array( 'icon' => 'running-round', 'label' => __( 'Sports team or center', 'alrenas' ), 'points' => array( 'dyn' => 1 ) ),
				'research' => array( 'icon' => 'square-academic-cap', 'label' => __( 'University or lab', 'alrenas' ), 'points' => array( 'stabilometric' => 1 ) ),
				'home' => array( 'icon' => 'home', 'label' => __( 'At home', 'alrenas' ), 'points' => array( 'sbt' => 1 ) ),
				'distributor' => array( 'icon' => 'global', 'label' => __( 'I’m a distributor', 'alrenas' ) ),
			),
		),
		'timeline'  => array(
			'label'   => __( 'When do you want to start?', 'alrenas' ),
			'type'    => 'single',
			'options' => array(
				'1m' => array( 'label' => __( 'In one month', 'alrenas' ) ),
				'3m' => array( 'label' => __( 'In 3 months', 'alrenas' ) ),
				'1y' => array( 'label' => __( 'In a year', 'alrenas' ) ),
				'unsure' => array( 'label' => __( 'Not sure', 'alrenas' ) ),
				'now' => array( 'label' => __( 'Now', 'alrenas' ), 'retired' => true ),
				'later' => array( 'label' => __( 'Later or not sure', 'alrenas' ), 'retired' => true ),
			),
		),
		// Not asked on the form. A link with ?request=demo or ?request=loan fills it in (assets/js/guided-form.js).
		'want'      => array(
			'label'   => __( 'Asked for', 'alrenas' ),
			'type'    => 'multi',
			'options' => array(
				'quote' => array( 'label' => __( 'A price quote', 'alrenas' ) ),
				'demo' => array( 'label' => __( 'A live online demo', 'alrenas' ) ),
				'loan' => array( 'label' => __( 'Research support', 'alrenas' ) ),
				'catalog' => array( 'label' => __( 'The product catalog', 'alrenas' ), 'retired' => true ),
			),
		),
		// No longer asked. Kept so requests that already have these answers still show them.
		'challenge' => array(
			'label'   => __( 'What do you need help with?', 'alrenas' ),
			'type'    => 'multi',
			'retired' => true,
			'options' => array(
				'standing' => array( 'label' => __( 'Patients can’t stand on their own after a stroke or injury', 'alrenas' ) ),
				'scores' => array( 'label' => __( 'We need objective fall-risk and balance scores, not stopwatch tests', 'alrenas' ) ),
				'bored' => array( 'label' => __( 'Patients get bored and skip their balance exercises', 'alrenas' ) ),
				'hard' => array( 'label' => __( 'Athletes or advanced patients need harder balance work', 'alrenas' ) ),
				'data' => array( 'label' => __( 'We need data and reports for doctors, insurers or research', 'alrenas' ) ),
				'replace' => array( 'label' => __( 'Our current system is too expensive, outdated or unsupported', 'alrenas' ) ),
			),
		),
		'volume'    => array(
			'label'   => __( 'How many patients or athletes a week?', 'alrenas' ),
			'type'    => 'single',
			'retired' => true,
			'options' => array(
				'lt10' => array( 'label' => __( 'Fewer than 10', 'alrenas' ) ),
				'10-30' => array( 'label' => __( '10 to 30', 'alrenas' ) ),
				'30+' => array( 'label' => __( 'More than 30', 'alrenas' ) ),
			),
		),
	);
}

/**
 * The options a question still offers.
 *
 * @param array $question Question.
 * @return array
 */
function alrenas_guided_open_options( $question ) {
	return array_filter( $question['options'], static function ( $option ) { return empty( $option['retired'] ); } );
}

/**
 * Keep only known option keys from a submitted answer set.
 *
 * @param array $raw Raw $_POST['lead'] array.
 * @return array question key => string|string[]
 */
function alrenas_guided_clean_answers( $raw ) {
	$clean = array();

	foreach ( alrenas_guided_questions() as $key => $question ) {
		if ( ! empty( $question['retired'] ) || ! isset( $raw[ $key ] ) ) {
			continue;
		}
		$values = array_map( 'sanitize_key', (array) wp_unslash( $raw[ $key ] ) );
		$values = array_values( array_intersect( $values, array_keys( alrenas_guided_open_options( $question ) ) ) );
		if ( ! $values ) {
			continue;
		}
		$clean[ $key ] = 'single' === $question['type'] ? $values[0] : $values;
	}

	return $clean;
}

/**
 * Pick a product from the answers.
 *
 * @param array $answers Clean answers.
 * @return array { key, reason, matched: false when no answer points to a device }
 */
function alrenas_guided_recommend( $answers ) {
	$questions = alrenas_guided_questions();
	$scores    = array( 'stabilometric' => 0, 'dyn' => 0, 'sbt' => 0 );
	$reasons   = array();

	foreach ( $answers as $key => $values ) {
		foreach ( (array) $values as $value ) {
			$option = $questions[ $key ]['options'][ $value ];
			foreach ( isset( $option['points'] ) ? $option['points'] : array() as $product => $points ) {
				$scores[ $product ] += $points;
				if ( isset( $option['reason'] ) ) {
					$reasons[ $product ][] = array( $points, $option['reason'] );
				}
			}
		}
	}

	arsort( $scores ); // Ties keep the order above: Stabilometric, DYN, SBT.
	$best = key( $scores );

	$reason = '';
	if ( ! empty( $reasons[ $best ] ) ) {
		usort( $reasons[ $best ], static function ( $a, $b ) { return $b[0] - $a[0]; } );
		$reason = $reasons[ $best ][0][1];
	}

	return array( 'key' => $best, 'reason' => $reason, 'matched' => $scores[ $best ] > 0 );
}

/**
 * Human-readable lines for the admin screen and email.
 *
 * @param WC_Order $order Order.
 * @return array label => value
 */
function alrenas_guided_lead_lines( $order ) {
	$answers = $order->get_meta( '_alrenas_lead_answers' );
	$lines   = array();

	if ( is_array( $answers ) ) {
		foreach ( alrenas_guided_questions() as $key => $question ) {
			if ( empty( $answers[ $key ] ) ) {
				continue;
			}
			$labels = array();
			foreach ( (array) $answers[ $key ] as $value ) {
				if ( isset( $question['options'][ $value ] ) ) {
					$labels[] = $question['options'][ $value ]['label'];
				}
			}
			$lines[ $question['label'] ] = implode( '; ', $labels );
		}
	}

	$extra = array(
		'_alrenas_lead_country'        => __( 'Country', 'alrenas' ),
		'_alrenas_lead_phone_country'  => __( 'Phone country', 'alrenas' ),
		'_alrenas_lead_recommendation' => __( 'Recommended product', 'alrenas' ),
		'_alrenas_lead_source'         => __( 'Sent from', 'alrenas' ),
		'_alrenas_lead_referrer'       => __( 'Came from', 'alrenas' ),
		'_alrenas_lead_utm'            => __( 'Campaign (UTM)', 'alrenas' ),
	);
	foreach ( $extra as $meta => $label ) {
		$value = $order->get_meta( $meta );
		if ( $value ) {
			$lines[ $label ] = $value;
		}
	}

	return $lines;
}

/**
 * "Lead details" box on the order-edit screen.
 */
function alrenas_register_lead_meta_box() {
	$screen = 'shop_order';
	if ( class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) ) {
		$screen = \Automattic\WooCommerce\Utilities\OrderUtil::get_order_admin_screen();
	}
	add_meta_box( 'alrenas-lead-details', __( 'Lead details', 'alrenas' ), 'alrenas_render_lead_meta_box', $screen, 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'alrenas_register_lead_meta_box' );

/**
 * Render the lead details box.
 *
 * @param WP_Post|WC_Order $post_or_order Screen object.
 */
function alrenas_render_lead_meta_box( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	$lines = $order ? alrenas_guided_lead_lines( $order ) : array();

	if ( ! $lines ) {
		echo '<p>' . esc_html__( 'No guided-form answers on this request.', 'alrenas' ) . '</p>';
		return;
	}

	echo '<table class="widefat striped"><tbody>';
	foreach ( $lines as $label => $value ) {
		printf( '<tr><th style="width:240px">%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ) );
	}
	echo '</tbody></table>';
}

<?php
/**
 * Competitor comparison tables on product pages
 * (template-parts/product/comparison.php), keyed by product slug.
 *
 * Only rows where our device comes out ahead: [ label, ours, theirs,
 * benefit ]. The benefit line is the selling point shown under our value.
 * Sources and dates stay here (not shown on the page). Every competitor
 * figure needs a source in the project's competitor spec
 * file. A dash means the checked documents don't say, never that the device
 * lacks it. Competitor photos are only shown once one with
 * permission to use it is set: Media Library attachment ID in the option
 * alrenas_compare_image_{product slug}.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Comparison tables, keyed by product slug.
 *
 * @return array<string,array>
 */
function alrenas_comparisons() {
	$sd_sources = array(
		array( 'Biodex Balance System SD product page', 'https://biodexrehab.com/products/balance-system-sd/' ),
		array( 'Balance System SD brochure (2019)', 'https://www.lifetecinc.com/documents/files/brochure_balance-system-sd_15380.pdf' ),
	);
	$biosway_sources = array(
		array( 'Biodex BioSway product page', 'https://biodexrehab.com/products/biosway/' ),
		array( 'BioSway brochure (2015)', 'https://www.lifetecinc.com/documents/files/brochure_biosway_15379.pdf' ),
	);
	$note = 'Competitor figures checked December 2026. A dash means the documents we checked do not say. Specifications can change, so confirm them with each manufacturer.';
	$legal = 'Biodex, Balance System SD and BioSway are trademarks of their owner. Alrenas is not affiliated with Biodex.';

	return array(
		'al-balance-dyn'           => array(
			'heading'    => 'Al Balance DYN vs similar balance systems',
			'lead'       => 'Where the DYN gives your clinic more.',
			'competitor' => 'Biodex Balance System SD',
			'rows'       => array(
				array( 'Difficulty settings', 'Tilt and resistance set separately', '12 dynamic levels, plus locked', 'Limit the tilt from 1° to 15° in 1° steps, then pick one of 50 resistance levels.' ),
				array( 'Touchscreen', '24″', '15.6″', 'Larger targets and games for patients to follow.' ),
				array( 'Warranty', '2 years parts and labor', '2 years parts, 1 year labor', 'Labor is covered for the second year too.' ),
				array( 'Spare parts', 'Available for 10 years', '–', 'Plan a long service life with parts guaranteed.' ),
			),
			'note'       => $note,
			'sources'    => $sd_sources,
			'legal'      => $legal,
		),
		'al-balance-stabilometric' => array(
			'heading'    => 'Al Balance Stabilometric vs similar balance systems',
			'lead'       => 'Where the Stabilometric gives your clinic more.',
			'competitor' => 'Biodex BioSway',
			'rows'       => array(
				array( 'Warranty', '2 years parts and labor', '1 year parts and labor (2015 brochure)', 'Twice the warranty period.' ),
				array( 'Touchscreen', '24″', '15.6″', 'Larger targets and games for patients to follow.' ),
				array( 'Spare parts', 'Available for 10 years', '–', 'Plan a long service life with parts guaranteed.' ),
				array( 'Balance tests', 'Limits of Stability, postural stability, motor control, fall risk, mCTSIB, BESS, bilateral comparison', 'Limits of stability, postural stability, fall risk, CTSIB, modified BESS', 'Motor control and left–right comparison included.' ),
			),
			'note'       => $note,
			'sources'    => $biosway_sources,
			'legal'      => $legal,
		),
		'standing-balance-trainer' => array(
			'heading'    => 'SBT vs similar standing frames',
			'lead'       => 'Where the SBT gives your patients and staff more.',
			'competitor' => 'THERA-Trainer balo',
			'rows'       => array(
				array( 'Balance table incline', '3, 6, 9 or 12°', '–', 'Make standing harder as the patient improves.' ),
				array( 'Platform resistance', '5 or 7 levels', 'Spring resistance', 'Set how much the platform moves under the patient.' ),
				array( 'Patient lift control', 'Remote control or the patient’s own breath sensor', '–', 'Patients with little hand function can run the lift themselves.' ),
				array( 'Step exercises', 'Removable knee supports and a base extension', '–', 'Practice stepping while the patient is still supported.' ),
				array( 'Screen', 'Works on your own computer monitor or TV', '49″ display on an optional media station', 'No extra screen to buy.' ),
				array( 'Width', '75 cm', 'Up to 89 cm', 'Easier to move through doors and between rooms.' ),
				array( 'Service life', '10 years', '10 years, balance unit replaced after 5 years', 'Built for 10 years of use.' ),
			),
			'note'       => 'SBT figures from our 2026 brochure. Competitor figures checked December 2026. A dash means the documents we checked do not say. Specifications can change, so confirm them with each manufacturer.',
			'sources'    => array(
				array( 'THERA-Trainer balo product page', 'https://thera-trainer.com/en-uk/products/balo/' ),
				array( 'balo product specification', 'https://thera-trainer.com/wp-content/uploads/2023/09/THERA-Trainer_product-specification_balo_536_EN.pdf' ),
				array( 'THERA-soft page', 'https://thera-trainer.com/en/products/thera-soft/' ),
			),
			'legal'      => 'THERA-Trainer and balo are trademarks of their owner. Alrenas is not affiliated with THERA-Trainer.',
		),
	);
}

/**
 * Comparison table for a product, or an empty array.
 *
 * @param WC_Product $product Product.
 * @return array
 */
function alrenas_product_comparison( $product ) {
	$all = alrenas_comparisons();
	return $all[ $product->get_slug() ] ?? array();
}

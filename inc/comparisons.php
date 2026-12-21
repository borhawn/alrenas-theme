<?php
/**
 * Competitor comparison tables on product pages
 * (template-parts/product/comparison.php), keyed by product slug.
 *
 * Rows chosen by the client (Dec 2026), mostly where we come out ahead: [ label, ours, theirs,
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
				array( 'Dynamic platform tilt adjustment', '1° to 15° in precise 1° steps', 'Up to 20°, with 12 preset dynamic stability levels', 'Set the exact tilt each patient needs.' ),
				array( 'Platform resistance adjustment', '50 pneumatic resistance levels, set independently', 'Spring-based, without independent resistance adjustment', 'Change the resistance without changing the tilt.' ),
				array( 'Personalized games and exercises', 'Set automatically from each patient’s assessment', '–', 'Games and exercises adjust to each patient’s balance results and abilities.' ),
				array( 'Interactive games and cognitive training', 'Tennis, 3D maze, plane, cognitive memory, cognitive target, therapeutic exercises and more', 'Limited', 'New games and exercises added free of charge.' ),
				array( 'Touchscreen size', '24″', '15.6″', 'Better visibility of targets, exercises and games.' ),
				array( 'Free remote software updates', 'Included', '–', 'Updates, new features and improvements sent remotely at no extra cost.' ),
				array( 'Patient progress tracking', 'Pre- and post-treatment comparison', '–', 'Compare results to show each patient’s progress.' ),
				array( 'Data export and reporting', 'Detailed PDF reports and Excel files for each patient', 'Excel, printed reports', 'Take each patient’s results into your own analysis.' ),
				array( 'Warranty', '2 years parts and labor', '2 years parts, 1 year labor', 'Labor is covered for the second year too.' ),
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
				array( 'Balance tests', 'Limits of Stability, Postural Stability, Motor Control, Fall Risk, mCTSIB, BESS and Bilateral Comparison', 'Limits of stability, postural stability, fall risk, CTSIB, modified BESS', 'Motor control and left–right comparison included.' ),
				array( 'Interactive games and exercises', 'Tennis, 3D maze, plane, cognitive memory, cognitive target, therapeutic exercises and more', 'Limited', 'New games and exercises added free of charge.' ),
				array( 'Personalized games and exercises', 'Set for each patient', '–', 'Games and exercises adjust to each patient’s abilities and rehabilitation needs.' ),
				array( 'Touchscreen size', '24″', '15.6″', 'Better visibility of targets, exercises and games.' ),
				array( 'Free remote software updates', 'Included', '–', 'Updates, new features and improvements sent remotely at no extra cost.' ),
				array( 'Patient progress tracking', 'Pre- and post-treatment comparison', '–', 'Compare results to show each patient’s progress.' ),
				array( 'Data export and reporting', 'Detailed PDF reports and Excel files for each patient', 'Excel, printed reports', 'Take each patient’s results into your own analysis.' ),
				array( 'Warranty', '2 years parts and labor', '1 year parts and labor', 'Twice the warranty period.' ),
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
				array( 'Motorized balance adjustment', '6° or 12° by remote control', 'Manual mechanical locking and separate software setup', 'No extra software settings needed.' ),
				array( 'Range of motion adjustment', 'Motorized angle adjustment', 'Manual mechanical adjustment', 'Change the angle without adjusting the frame by hand.' ),
				array( 'Personalized exercises', 'Set for each patient', '–', 'Exercises adjust to each patient’s abilities and rehabilitation needs.' ),
				array( 'Patient lifting system', 'Optional', 'Optional', '' ),
				array( 'Pediatric and geriatric systems', 'Available', 'Available', '' ),
				array( 'Maximum patient weight', '150 kg', '140 kg', 'Room for heavier patients.' ),
				array( 'Interactive games and cognitive training', 'Brick breaker, treasure hunt, submarine, target, radial exercises, cognitive training and more', 'Limited', 'A wider variety of rehabilitation games and cognitive training.' ),
				array( 'Data export and reporting', 'Detailed PDF reports and Excel files for each patient', '–', 'Take each patient’s results into your own analysis.' ),
				array( 'Warranty', '2 years parts and labor', '–', 'Parts and labor covered for 2 years.' ),
			),
			'note'       => 'SBT figures from the client (December 2026). Competitor figures checked December 2026. A dash means the documents we checked do not say. Specifications can change, so confirm them with each manufacturer.',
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

<?php
/**
 * Single product template override.
 *
 * Bypasses WooCommerce's default single-product content template (and its
 * long woocommerce_before/after_single_product_summary hook chain) in
 * favor of the theme's own curated layout, matching the al-balance-dyn /
 * al-balance-stabilometric / standing-balance-trainer reference pages.
 * Cart/pricing/checkout are intentionally absent -- this business quotes
 * rather than sells online, matching every other product touchpoint in
 * the theme (homepage, /products).
 *
 * @package Alrenas
 */

get_header();
?>
<main id="primary" class="site-main product-page<?php echo alrenas_showcase( wc_get_product( get_queried_object_id() ) ) ? ' product-page--showcase' : ''; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		$is_showcase = (bool) alrenas_showcase( $GLOBALS['product'] );

		if ( $is_showcase && alrenas_is_chapters() ) :
			// A few topics in the order buyers decide, see inc/chapters.php.
			get_template_part( 'template-parts/product/hero' );
			get_template_part( 'template-parts/product/chapters' );
		elseif ( $is_showcase ) :
			// Shown, not described: play first, then who it suits, how the platform
			// works, then test, results and training in the order a clinic does them. Reference material
			// (specs, comparison, FAQ) follows for visitors who are already interested.
			get_template_part( 'template-parts/product/hero' );
			get_template_part( 'template-parts/product/showcase/games' );
			get_template_part( 'template-parts/product/showcase/touch' );
			get_template_part( 'template-parts/product/showcase/people' );
			get_template_part( 'template-parts/product/showcase/platform' );
			get_template_part( 'template-parts/product/showcase/tests' );
			get_template_part( 'template-parts/product/showcase/records' );
			get_template_part( 'template-parts/product/showcase/training' );
			get_template_part( 'template-parts/product/video' );
			get_template_part( 'template-parts/product/gallery' );
		else :
			// Ordered for engagement, not gatekeeping: hook with proof + purpose,
			// pay it off fast with video/gallery while interest is highest, then
			// go deeper (how it works, features, where it fits) before easing
			// into reference material (specs, before-you-quote, FAQ, docs) and
			// the conversion actions -- so nothing substantial is stranded at
			// the very top or buried at the very bottom.
			get_template_part( 'template-parts/product/hero' );
			get_template_part( 'template-parts/product/proof' );
			get_template_part( 'template-parts/product/purpose' );
			get_template_part( 'template-parts/product/video' );
			get_template_part( 'template-parts/product/gallery' );
			get_template_part( 'template-parts/product/workflow' );
			get_template_part( 'template-parts/product/story' );
			get_template_part( 'template-parts/product/software' );
			get_template_part( 'template-parts/product/applications' );
			get_template_part( 'template-parts/product/note-band' );
		endif;

		if ( ! alrenas_is_chapters() ) :
			get_template_part( 'template-parts/product/details' );
			get_template_part( 'template-parts/product/comparison' );
			get_template_part( 'template-parts/product/procurement' );
			get_template_part( 'template-parts/product/faq' );
			get_template_part( 'template-parts/product/documentation' );
		endif;
		get_template_part( 'template-parts/product/related-products' );
		get_template_part( 'template-parts/product/product-inquiry' );
		get_template_part( 'template-parts/product/quote-modal' );
	endwhile;
	?>
</main>
<?php
get_footer();

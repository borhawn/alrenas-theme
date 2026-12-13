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
<main id="primary" class="site-main product-page">
	<?php
	while ( have_posts() ) :
		the_post();
		// Ordered the way a buyer decides, one short visual section per
		// selling point: what it is (hero + proof), the games (clip cards),
		// the feature sections (platform, touchscreen, profiles, support),
		// why clinics choose it, the evidence, who it's for, photos, how it
		// compares, the numbers, then how to get a quote. Headings say
		// plainly what each thing is, in the words buyers search with.
		get_template_part( 'template-parts/product/hero' );
		get_template_part( 'template-parts/product/proof' );
		get_template_part( 'template-parts/product/workflow' );
		get_template_part( 'template-parts/product/software' );
		get_template_part( 'template-parts/product/features' );
		get_template_part( 'template-parts/product/benefits' );
		get_template_part( 'template-parts/product/note-band' );
		get_template_part( 'template-parts/product/applications' );
		get_template_part( 'template-parts/product/gallery' );
		get_template_part( 'template-parts/product/video' );
		get_template_part( 'template-parts/product/compare' );
		get_template_part( 'template-parts/product/details' );
		get_template_part( 'template-parts/product/procurement' );
		get_template_part( 'template-parts/product/faq' );
		get_template_part( 'template-parts/product/related-products' );
		get_template_part( 'template-parts/product/product-inquiry' );
		get_template_part( 'template-parts/product/quote-modal' );
		get_template_part( 'template-parts/product/sticky-cta' );
	endwhile;
	?>
</main>
<?php
get_footer();

<?php
/**
 * Front-page template.
 *
 * @package Alrenas
 */

get_header();
?>
<main id="primary" class="site-main">
	<?php if ( have_posts() ) { the_post(); } ?>
	<?php
	// Buyer order: what Alrenas makes, proof, the three systems, how a
	// session works, why choose Alrenas, the evidence, who uses it, the
	// questions buyers ask, then contact.
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/proof' );
	get_template_part( 'template-parts/home/products' );
	get_template_part( 'template-parts/home/rehabilitation-intro' );
	get_template_part( 'template-parts/home/why-alrenas' );
	get_template_part( 'template-parts/home/evidence' );
	get_template_part( 'template-parts/home/disciplines' );
	if ( is_page() ) {
		get_template_part( 'template-parts/content/page-content' );
	}
	get_template_part( 'template-parts/home/faq' );
	get_template_part( 'template-parts/home/latest-posts' );
	get_template_part( 'template-parts/home/contact' );
	?>
</main>
<?php
get_footer();

<?php
/**
 * Archive template: category, tag, author and date listings of posts.
 * Built from the blog's own parts (breadcrumbs, article cards, CTA) under a
 * compact hero that names the archive, followed by every post in it.
 *
 * @package Alrenas
 */

get_header();

$blog_page_id = (int) get_option( 'page_for_posts' );
$blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : home_url( '/' );
$blog_label   = $blog_page_id ? get_the_title( $blog_page_id ) : __( 'Blog', 'alrenas' );

if ( is_category() ) {
	$archive_eyebrow = __( 'Category', 'alrenas' );
} elseif ( is_tag() ) {
	$archive_eyebrow = __( 'Topic', 'alrenas' );
} elseif ( is_author() ) {
	$archive_eyebrow = __( 'Author', 'alrenas' );
} else {
	$archive_eyebrow = __( 'Archive', 'alrenas' );
}

// The plain name, without WordPress's "Category:" prefix.
$archive_title = is_category() || is_tag() || is_tax() ? single_term_title( '', false ) : get_the_archive_title();
$archive_lead  = wp_strip_all_tags( get_the_archive_description() );
if ( '' === $archive_lead ) {
	$found = (int) $GLOBALS['wp_query']->found_posts;
	/* translators: %d: number of articles */
	$archive_lead = sprintf( _n( '%d article on this subject from the Alrenas rehabilitation library.', '%d articles on this subject from the Alrenas rehabilitation library.', $found, 'alrenas' ), $found );
}
?>
<main id="primary" class="site-main">
	<section class="page-hero archive-hero">
		<div class="container">
			<div class="page-hero-copy">
				<?php
				get_template_part(
					'template-parts/global/breadcrumbs',
					null,
					array(
						'current_label' => wp_strip_all_tags( $archive_title ),
						'parent_label'  => $blog_label,
						'parent_url'    => $blog_url,
					)
				);
				?>
				<span class="eyebrow"><?php echo esc_html( $archive_eyebrow ); ?></span>
				<h1><?php echo esc_html( wp_strip_all_tags( $archive_title ) ); ?></h1>
				<p class="lead"><?php echo esc_html( $archive_lead ); ?></p>
			</div>
		</div>
	</section>

	<section class="section resources archive-list">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="article-grid">
					<?php while ( have_posts() ) : ?>
						<?php the_post(); ?>
						<?php get_template_part( 'template-parts/content/blog-card' ); ?>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/global/site-cta' ); ?>
</main>
<?php
get_footer();

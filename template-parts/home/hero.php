<?php
/**
 * Homepage hero — editable text beside one large picture (Site Content >
 * Home — Hero), with the clinical fields as glass tags that take turns on it.
 *
 * @package Alrenas
 */

$eyebrow            = alrenas_get_site_content( 'hero_eyebrow', esc_html__( 'Rehabilitation technology for clinical care', 'alrenas' ) );
$headline           = alrenas_get_site_content( 'hero_headline', esc_html__( 'Helping patients move with more', 'alrenas' ) );
$headline_highlight = alrenas_get_site_content( 'hero_headline_highlight', esc_html__( 'confidence.', 'alrenas' ) );
$lead               = alrenas_get_site_content( 'hero_lead', esc_html__( 'Advanced rehabilitation systems for balance assessment, physiotherapy and guided training — designed to support safer, measurable recovery.', 'alrenas' ) );
$primary_label      = alrenas_get_site_content( 'hero_primary_label', esc_html__( 'Explore Rehabilitation Devices', 'alrenas' ) );
$primary_url        = alrenas_get_site_content( 'hero_primary_url', '#products' );
$secondary_label    = alrenas_get_site_content( 'hero_secondary_label', esc_html__( 'Talk to Our Team', 'alrenas' ) );
$secondary_url      = alrenas_get_site_content( 'hero_secondary_url', '#contact' );
$tags               = array_filter( array_map( 'trim', explode( ',', alrenas_get_site_content( 'hero_tags', esc_html__( 'Physiotherapy, Neurological Rehab, Orthopedic Rehab, Geriatrics', 'alrenas' ) ) ) ) );

$configured_slides = array_slice( alrenas_get_site_content( 'hero_slides', array() ), 0, ALRENAS_HERO_SLIDE_COUNT );
$slides             = array();

foreach ( $configured_slides as $slide ) {
	if ( ! empty( $slide['image_id'] ) ) {
		$slides[] = array( 'image_id' => (int) $slide['image_id'] );
	}
}

// Fall back to the previous single-image behavior when nothing is configured yet.
if ( ! $slides ) {
	$fallback_image = get_post_thumbnail_id( (int) get_queried_object_id() );

	$slides[] = array(
		'image_id'   => $fallback_image,
		'image_html' => $fallback_image ? '' : sprintf(
			'<img src="%s" alt="%s">',
			esc_url( get_theme_file_uri( 'assets/images/rehab-session.webp' ) ),
			esc_attr__( 'Patient using an Alrenas rehabilitation system during balance training', 'alrenas' )
		),
	);
}
?>
<section class="hero">
	<div class="container hero-grid">
		<div class="hero-soft-shape" aria-hidden="true"></div>
		<div class="hero-copy">
			<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<h1><?php echo esc_html( $headline ); ?> <span><?php echo esc_html( $headline_highlight ); ?></span></h1>
			<p class="hero-lead"><?php echo esc_html( $lead ); ?></p>
			<div class="hero-actions">
				<?php if ( $primary_label && $primary_url ) : ?>
					<a href="<?php echo esc_url( $primary_url ); ?>" class="btn btn-primary"><?php echo esc_html( $primary_label ); ?></a>
				<?php endif; ?>
				<?php if ( $secondary_label && $secondary_url ) : ?>
					<a href="<?php echo esc_url( $secondary_url ); ?>" class="btn btn-secondary"><?php echo esc_html( $secondary_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="hero-media">
			<?php foreach ( $slides as $i => $slide ) : ?>
				<?php
				// A square or upright picture is taken for a cut-out product: it is shown whole, not cropped.
				$meta      = $slide['image_id'] ? wp_get_attachment_metadata( $slide['image_id'] ) : array();
				$is_cutout = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && $meta['width'] / $meta['height'] < 1.2;
				?>
				<div class="hero-photo<?php echo 0 === $i ? ' is-active' : ''; ?><?php echo $is_cutout ? ' is-cutout' : ''; ?>" data-hero-slide="<?php echo esc_attr( $i ); ?>">
					<?php echo ! empty( $slide['image_html'] ) ? $slide['image_html'] : wp_get_attachment_image( $slide['image_id'], 'full', false, array_merge( array( 'sizes' => '(max-width: 860px) 100vw, 62vw' ), 0 === $i ? array( 'fetchpriority' => 'high', 'loading' => 'eager' ) : array( 'fetchpriority' => 'low', 'loading' => 'lazy' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- image_html is built with esc_url()/esc_attr() above; wp_get_attachment_image() is self-escaping. ?>
				</div>
			<?php endforeach; ?>
			<?php if ( $tags ) : ?>
				<?php // brand.js shows one at a time, every four seconds; without it the first stays. ?>
				<ul class="hero-tags" aria-label="<?php esc_attr_e( 'Clinical fields', 'alrenas' ); ?>" data-hero-tags>
					<?php foreach ( $tags as $i => $tag ) : ?>
						<li class="hero-tag<?php echo 0 === $i ? ' is-visible' : ''; ?>"><span class="hero-status-dot" aria-hidden="true"></span><?php echo esc_html( $tag ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>

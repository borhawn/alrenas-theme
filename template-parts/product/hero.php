<?php
/**
 * Single-product hero.
 *
 * @package Alrenas
 */

global $product;

if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}

if ( ! $product ) {
	return;
}

$product_id = $product->get_id();
$kicker     = alrenas_get_product_meta( $product_id, 'hero_kicker' );
$badge_title    = alrenas_get_product_meta( $product_id, 'hero_badge_title' );
$badge_subtitle = alrenas_get_product_meta( $product_id, 'hero_badge_subtitle' );
$stat_value = alrenas_get_product_meta( $product_id, 'hero_stat_value' );
$stat_label = alrenas_get_product_meta( $product_id, 'hero_stat_label' );

// The H1 can carry a descriptive, searchable name; the product title (model name) stays everywhere else.
$title       = alrenas_get_product_meta( $product_id, 'hero_heading' );
$title       = $title ? $title : $product->get_name();
$showcase    = alrenas_showcase( $product );
$page_name   = $showcase ? $product->get_name() : $title;
$image_alt   = empty( $showcase['type_name'] ) ? $title : $product->get_name() . ' ' . $showcase['type_name'];
$title_words = explode( ' ', $title );
$title_last  = array_pop( $title_words );
$title_rest  = implode( ' ', $title_words );

$lead = $product->get_short_description();
$tags = wc_get_product_tag_list( $product_id, ',' );
$tags = $tags ? array_filter( array_map( 'trim', explode( ',', wp_strip_all_tags( $tags ) ) ) ) : array();

$primary_label   = alrenas_get_site_content( 'sp_primary_label', esc_html__( 'Get a Quote', 'alrenas' ) );

$document_id  = (int) alrenas_get_product_meta( $product_id, 'document_id', 0 );
$document_url = $document_id ? wp_get_attachment_url( $document_id ) : '';

if ( $document_url ) {
	$secondary_label = alrenas_get_site_content( 'sp_documentation_download_label', esc_html__( 'Download Documentation', 'alrenas' ) );
	$secondary_url   = $document_url;
	$secondary_attrs = 'target="_blank" rel="noopener"';
	$secondary_icon  = 'download-minimalistic';
} else {
	$secondary_label = alrenas_get_site_content( 'sp_documentation_request_label', esc_html__( 'Request Documentation', 'alrenas' ) );
	$secondary_url   = '#inquiry';
	$secondary_attrs = 'data-inquiry-intent="quote"';
	$secondary_icon  = 'file-text';
}

// On phones the two buttons share one row, so everything but the last word of the secondary
// label ("Download" in "Download Documentation") is hidden there; the icon carries that meaning.
$secondary_words = preg_split( '/\s+/', trim( $secondary_label ) );
$secondary_last  = array_pop( $secondary_words );
$secondary_lead  = implode( ' ', $secondary_words );

$image_id  = $product->get_image_id();
$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : wc_placeholder_img_src( 'large' );
$callouts  = $image_id ? alrenas_hero_callouts( $product ) : array();
$quote_modal_image = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : wc_placeholder_img_src( 'thumbnail' );
?>
<section class="product-hero<?php echo $callouts ? ' product-hero--callouts' : ''; ?>">
	<div class="container product-hero-grid">
		<div class="product-hero-copy">
			<?php get_template_part( 'template-parts/global/breadcrumbs', null, array(
				'current_label' => $page_name,
				'parent_label'  => esc_html__( 'Products', 'alrenas' ),
				'parent_url'    => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '',
			) ); ?>
			<?php if ( $kicker ) : ?><span class="eyebrow<?php echo $showcase ? ' eyebrow--plain' : ''; ?>"><?php echo esc_html( $kicker ); ?></span><?php endif; ?>
			<h1><?php echo esc_html( $title_rest ? $title_rest . ' ' : '' ); ?><span><?php echo esc_html( $title_last ); ?></span></h1>
			<?php if ( $lead ) : ?><p class="product-hero-lead"><?php echo esc_html( wp_strip_all_tags( $lead ) ); ?></p><?php endif; ?>

			<div class="product-hero-actions">
				<a href="#inquiry" class="btn btn-primary" data-quote-trigger data-product-id="<?php echo esc_attr( $product_id ); ?>" data-product-name="<?php echo esc_attr( $product->get_name() ); ?>" data-product-image="<?php echo esc_url( $quote_modal_image ); ?>"><?php echo alrenas_icon( 'tag-price' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?><span><?php echo esc_html( $primary_label ); ?></span></a>
				<a href="<?php echo esc_url( $secondary_url ); ?>" class="btn btn-secondary" <?php echo $secondary_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string, not user input. ?>><?php echo alrenas_icon( $secondary_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?><span><?php if ( $secondary_lead ) : ?><span class="btn-label-lead"><?php echo esc_html( $secondary_lead ); ?> </span><?php endif; ?><?php echo esc_html( $secondary_last ); ?></span></a>
			</div>

			<?php if ( $tags ) : ?>
				<div class="product-clinical-tags" aria-label="<?php esc_attr_e( 'Clinical capabilities', 'alrenas' ); ?>">
					<?php foreach ( $tags as $tag ) : ?><span><?php echo esc_html( $tag ); ?></span><?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="product-hero-media">
			<div class="product-hero-visual<?php echo $callouts ? '' : ' has-sway'; ?>">
				<?php echo $callouts ? alrenas_product_shadow( $product->get_slug() ) : alrenas_signature( 'sig-platform' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup. ?>
				<?php if ( $image_id ) : ?>
					<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'alt' => $image_alt, 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '(max-width: 480px) 92vw, (max-width: 1024px) 500px, 600px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() is self-escaping. ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
				<?php endif; ?>
				<?php if ( $callouts ) : ?>
					<ul class="hero-callouts">
						<?php foreach ( $callouts as $i => $callout ) : ?>
							<li style="--x:<?php echo esc_attr( $callout['x'] ); ?>;--y:<?php echo esc_attr( $callout['y'] ); ?>;--i:<?php echo esc_attr( $i ); ?>"><?php if ( isset( $callout['from'] ) ) : ?><i style="--from:<?php echo esc_attr( $callout['from'] ); ?>" aria-hidden="true"></i><?php endif; ?><span><strong><?php echo esc_html( $callout['value'] ); ?></strong> <?php echo esc_html( $callout['label'] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php elseif ( $badge_title || $stat_value ) : ?>
					<?php // One glass tag at a time, like the homepage hero: brand.js turns them every four seconds. ?>
					<div class="product-hero-tags" data-hero-tags>
						<?php if ( $badge_title ) : ?>
							<div class="clinical-badge clinical-badge--top is-visible">
								<span class="status-dot" aria-hidden="true"></span>
								<div><strong><?php echo esc_html( $badge_title ); ?></strong><small><?php echo esc_html( $badge_subtitle ); ?></small></div>
							</div>
						<?php endif; ?>
						<?php if ( $stat_value ) : ?>
							<div class="clinical-badge clinical-badge--bottom<?php echo $badge_title ? '' : ' is-visible'; ?>">
								<strong><?php echo esc_html( $stat_value ); ?></strong>
								<span><?php echo esc_html( $stat_label ); ?></span>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

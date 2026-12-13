<?php
/**
 * Homepage FAQ: short direct answers to the questions buyers ask search
 * engines and AI assistants (Site Content > Home — FAQ). The same pairs are
 * published as FAQPage structured data by inc/schema.php.
 *
 * @package Alrenas
 */

$items = alrenas_site_content_pairs( 'home_faq' );

if ( ! $items ) {
	return;
}

$heading = alrenas_get_site_content( 'home_faq_heading', __( 'Questions buyers ask', 'alrenas' ) );
?>
<section class="section home-faq" id="faq">
	<div class="container home-faq-grid">
		<div class="section-heading reveal">
			<h2><?php echo esc_html( $heading ); ?></h2>
		</div>
		<div class="home-faq-list reveal">
			<?php foreach ( $items as $i => $item ) : ?>
				<details class="home-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $item[0] ); ?><i aria-hidden="true"></i></summary>
					<p><?php echo esc_html( $item[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

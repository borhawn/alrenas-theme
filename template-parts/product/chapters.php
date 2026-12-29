<?php
/**
 * Product page in chapters. Copy: inc/chapters.php. Facts and media: inc/showcase.php.
 *
 * @package Alrenas
 */

global $product;

$show = alrenas_showcase( $product );
$chap = alrenas_chapters_content();
$arrow = '<i class="chap-arrow" aria-hidden="true"></i>';

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- media, icon and heading helpers return escaped markup.

// Every chapter opens the same way: what it is, why it matters, then the detail.
$head = function ( $c ) {
	return '<div class="chap-head reveal"><h2>' . esc_html( $c['heading'] ) . '</h2>'
		. ( empty( $c['lead'] ) ? '' : '<p><strong>' . esc_html( $c['strong'] ) . '</strong> ' . esc_html( $c['lead'] ) . '</p>' ) . '</div>';
};

// One screen at a time, chosen with buttons.
$picker = function ( $id, $items, $label ) {
	$tabs = '';
	$panels = '';
	foreach ( $items as $i => $item ) {
		$tabs   .= '<button type="button" role="tab" id="' . $id . '-tab-' . $i . '" aria-controls="' . $id . '-panel-' . $i . '" aria-selected="' . ( $i ? 'false' : 'true' ) . '" class="chap-pick' . ( $i ? '' : ' is-active' ) . '" data-tab="' . $id . '-' . $i . '">'
			. ( empty( $item['icon'] ) ? '' : '<span class="show-icon">' . alrenas_icon( $item['icon'] ) . '</span>' ) . '<span>' . esc_html( $item['title'] ) . '</span></button>';
		$panels .= '<div id="' . $id . '-panel-' . $i . '" role="tabpanel" aria-labelledby="' . $id . '-tab-' . $i . '" data-panel="' . $id . '-' . $i . '"' . ( $i ? ' hidden' : '' ) . '>'
			. '<div class="show-screen">' . alrenas_showcase_clip( $item['clip'] ) . '</div>'
			. ( empty( $item['text'] ) ? '' : '<p class="chap-caption">' . esc_html( $item['text'] )
				. ( empty( $item['measure'] ) ? '' : '<span>' . esc_html__( 'Measures', 'alrenas' ) . ' <strong>' . esc_html( $item['measure'] ) . '</strong></span>' ) . '</p>' ) . '</div>';
	}
	return '<div class="chap-picker chap-picker--' . $id . ' reveal" data-tabs><div class="chap-picks" role="tablist" aria-label="' . esc_attr( $label ) . '">' . $tabs . '</div><div class="chap-panels">' . $panels . '</div></div>';
};

$document_id = (int) alrenas_get_product_meta( $product->get_id(), 'document_id', 0 );
?>
<nav class="chap-bar" aria-label="<?php esc_attr_e( 'On this page', 'alrenas' ); ?>" data-chapters>
	<div class="container">
		<strong><?php echo esc_html( $product->get_name() ); ?></strong>
		<div class="chap-links">
			<?php foreach ( $chap['nav'] as $id => $label ) : ?><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a><?php endforeach; ?>
		</div>
		<a href="#inquiry" class="btn btn-primary" data-quote-trigger data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" data-product-name="<?php echo esc_attr( $product->get_name() ); ?>" data-product-image="<?php echo esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) ); ?>"><?php esc_html_e( 'Get a Quote', 'alrenas' ); ?></a>
	</div>
</nav>

<section class="show chap chap--tint" id="overview">
	<div class="container">
		<?php echo $head( $chap['overview'] ); ?>
		<div class="chap-tiles reveal" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Assess, train and track', 'alrenas' ); ?>">
			<?php foreach ( $chap['overview']['tiles'] as $tile ) : ?>
				<a class="chap-tile" href="#<?php echo esc_attr( $tile['to'] ); ?>"><span><strong><?php echo esc_html( $tile['title'] ); ?></strong><?php echo esc_html( $tile['text'] ); ?></span><?php echo alrenas_showcase_clip( $tile['clip'] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/product/showcase/platform', null, array( 'chapter' => $head( $chap['platform'] ) ) ); ?>

<?php get_template_part( 'template-parts/product/video' ); ?>

<section class="show chap chap--tint" id="test">
	<div class="container">
		<?php echo $head( $chap['test'] ); ?>
		<?php echo $picker( 'test', $show['tests']['items'], __( 'Balance tests', 'alrenas' ) ); ?>
	</div>
</section>

<section class="show chap" id="train">
	<div class="container">
		<?php echo $head( $chap['train'] ); ?>
		<div class="chap-train">
			<div class="chap-patient reveal"><?php echo alrenas_showcase_clip( $show['games']['patient'] ); ?></div>
			<?php echo $picker( 'game', $show['games']['items'], __( 'Games', 'alrenas' ) ); ?>
		</div>
		<ul class="show-facts chap-facts reveal">
			<?php foreach ( $show['games']['facts'] as $fact ) : ?>
				<li><span class="show-icon"><?php echo alrenas_icon( $fact[0] ); ?></span><div><h3><?php echo esc_html( $fact[1] ); ?></h3><p><?php echo esc_html( $fact[2] ); ?></p></div></li>
			<?php endforeach; ?>
		</ul>
		<div class="chap-head chap-head--sub reveal" id="touchscreen"><h3><?php echo esc_html( $show['touch']['heading'] ); ?></h3><p><?php echo esc_html( $show['touch']['lead'] ); ?></p></div>
		<div class="chap-train chap-train--touch">
			<div class="chap-patient reveal"><?php echo alrenas_showcase_clip( $show['touch']['patient'] ); ?></div>
			<?php echo $picker( 'touch', $show['touch']['items'], __( 'Touchscreen games', 'alrenas' ) ); ?>
		</div>
		<div class="chap-head chap-head--sub reveal" id="exercises"><h3><?php echo esc_html( $chap['train']['exercises'] ); ?></h3></div>
		<?php echo $picker( 'exercise', $show['training']['items'], __( 'Exercises', 'alrenas' ) ); ?>
	</div>
</section>

<section class="show chap chap--tint" id="track">
	<div class="container">
		<?php echo $head( $chap['track'] ); ?>
		<div class="chap-track">
			<div class="chap-swipe chap-swipe--results reveal" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Result screens', 'alrenas' ); ?>">
				<?php foreach ( $show['records']['screens'] as $item ) : ?>
					<figure><div class="show-screen"><?php echo alrenas_showcase_photo( $item['photo'], '(max-width: 860px) 90vw, 700px' ); ?></div><figcaption><?php echo esc_html( $item['title'] ); ?></figcaption></figure>
				<?php endforeach; ?>
			</div>
			<ul class="chap-list reveal">
				<?php foreach ( $show['records']['items'] as $fact ) : ?><li><span class="show-icon"><?php echo alrenas_icon( $fact[0] ); ?></span><div><strong><?php echo esc_html( $fact[1] ); ?></strong><?php echo esc_html( $fact[2] ); ?></div></li><?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section class="show chap" id="who">
	<div class="container">
		<?php echo $head( $chap['who'] ); ?>
		<div class="chap-roles reveal" data-tabs>
			<div class="chap-role-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Your role', 'alrenas' ); ?>">
				<?php foreach ( $chap['who']['roles'] as $i => $chap_role ) : ?>
					<button type="button" role="tab" id="role-tab-<?php echo esc_attr( $i ); ?>" aria-controls="role-panel-<?php echo esc_attr( $i ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" class="<?php echo $i ? '' : 'is-active'; ?>" data-tab="role-<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $chap_role['title'] ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $chap['who']['roles'] as $i => $chap_role ) : ?>
				<div class="chap-role" id="role-panel-<?php echo esc_attr( $i ); ?>" role="tabpanel" aria-labelledby="role-tab-<?php echo esc_attr( $i ); ?>" data-panel="role-<?php echo esc_attr( $i ); ?>"<?php echo $i ? ' hidden' : ''; ?>>
					<div class="chap-role-photo"><?php echo alrenas_showcase_photo( $chap_role['photo'], '(max-width: 860px) 100vw, 600px' ); ?></div>
					<ul>
						<?php foreach ( $chap_role['points'] as $point ) : ?>
							<li><a href="#<?php echo esc_attr( $point[2] ); ?>"><span><strong><?php echo esc_html( $point[0] ); ?></strong><?php echo esc_html( $point[1] ); ?></span><?php echo $arrow; ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
		<h3 class="chap-sub reveal" id="patients"><?php echo esc_html( $chap['who']['patients'] ); ?></h3>
		<div class="chap-swipe reveal" tabindex="0" role="region" aria-labelledby="patients">
			<?php foreach ( $show['people']['items'] as $item ) : ?>
				<article><div class="chap-photo" style="--focus:<?php echo esc_attr( $item['focus'] ); ?>"><?php echo alrenas_showcase_photo( $item['photo'], '(max-width: 860px) 110vw, 420px', $item['alt'] ); ?></div><h4><?php echo esc_html( $item['title'] ); ?></h4><p><?php echo esc_html( $item['text'] ); ?></p></article>
			<?php endforeach; ?>
		</div>
		<p class="chap-note reveal"><?php echo esc_html( $show['people']['note'] ); ?> <a href="<?php echo esc_url( home_url( '/contact/?request=loan#inquiry' ) ); ?>"><?php echo esc_html( $show['people']['link'] ); ?></a></p>
	</div>
</section>

<section class="show chap chap--tint" id="specs">
	<div class="container">
		<?php echo $head( $chap['specs'] ); ?>
		<div class="chap-gallery"><?php get_template_part( 'template-parts/product/gallery', null, array( 'embed' => true ) ); ?></div>
		<div class="certificates chap-certificates reveal">
			<h3><?php echo esc_html( $show['certificates']['heading'] ); ?></h3>
			<ul>
				<?php foreach ( $show['certificates']['items'] as $item ) : ?>
					<li><?php echo wp_get_attachment_image( alrenas_media_id( $item['photo'] ), 'medium', false, array( 'sizes' => '72px' ) ); ?><div><strong><?php echo esc_html( $item['title'] ); ?></strong><span><?php echo esc_html( $item['text'] ); ?></span></div></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<h3 class="chap-sub reveal"><?php echo esc_html( $chap['specs']['details'] ); ?></h3>
		<div class="chap-specs reveal">
			<?php foreach ( alrenas_get_grouped_product_attributes( $product ) as $group ) : ?>
				<article>
					<h4><?php echo esc_html( 'Other' === $group['label'] ? $chap['specs']['other'] : $group['label'] ); ?></h4>
					<dl class="spec-list">
						<?php foreach ( $group['specs'] as $spec ) : ?><div><dt><?php echo esc_html( $spec['label'] ); ?></dt><dd><?php echo esc_html( $spec['value'] ); ?></dd></div><?php endforeach; ?>
					</dl>
				</article>
			<?php endforeach; ?>
		</div>
		<details class="chap-more reveal"><summary><?php echo esc_html( $chap['specs']['quote'] ); ?><i></i></summary><?php get_template_part( 'template-parts/product/procurement' ); ?></details>
		<?php if ( $document_id ) : ?><a class="btn btn-secondary chap-catalog" href="<?php echo esc_url( wp_get_attachment_url( $document_id ) ); ?>" target="_blank" rel="noopener"><?php echo alrenas_icon( 'download-minimalistic' ); ?><span><?php echo esc_html( $chap['specs']['catalog'] ); ?></span></a><?php endif; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/product/comparison' ); ?>
<?php get_template_part( 'template-parts/product/faq' ); ?>

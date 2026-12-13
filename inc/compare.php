<?php
/**
 * Side-by-side comparison of the Alrenas systems. Each product stores its
 * own cells (Alrenas: Comparison table box); the rows are fixed here so
 * every column lines up. Used on single product pages and on /products/.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Comparison rows: meta sub-key => row label. 'best_for' reads the hero's
 * "Best for" field so the two never disagree.
 *
 * @return array<string,string>
 */
function alrenas_compare_rows() {
	return array(
		'best_for'   => __( 'Best for', 'alrenas' ),
		'platform'   => __( 'Platform', 'alrenas' ),
		'tilt'       => __( 'Tilt or incline', 'alrenas' ),
		'resistance' => __( 'Resistance', 'alrenas' ),
		'support'    => __( 'Patient support', 'alrenas' ),
		'tests'      => __( 'Assessment', 'alrenas' ),
		'games'      => __( 'Training and games', 'alrenas' ),
		'user'       => __( 'User limits', 'alrenas' ),
		'footprint'  => __( 'Footprint', 'alrenas' ),
	);
}

/**
 * Published products that have comparison data, in the homepage's product
 * order (Site Content > Homepage > Products), then any others.
 *
 * @return WC_Product[]
 */
function alrenas_compare_products() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$products = wc_get_products( array( 'status' => 'publish', 'limit' => 6, 'orderby' => 'menu_order', 'order' => 'ASC' ) );

	$products = array_values( array_filter( $products, static fn( $p ) => (bool) get_post_meta( $p->get_id(), '_alrenas_compare', true ) ) );
	$order    = array_map( static fn( $slot ) => (int) ( $slot['product_id'] ?? 0 ), array_values( (array) alrenas_get_site_content( 'home_products', array() ) ) );

	usort(
		$products,
		static function ( $a, $b ) use ( $order ) {
			$ia = array_search( $a->get_id(), $order, true );
			$ib = array_search( $b->get_id(), $order, true );
			return ( false === $ia ? 99 : $ia ) <=> ( false === $ib ? 99 : $ib );
		}
	);

	return $products;
}

/**
 * The comparison table markup.
 *
 * @param int $current_id Product to highlight (0 for none).
 * @return string
 */
function alrenas_compare_table_html( $current_id = 0 ) {
	$products = alrenas_compare_products();

	if ( count( $products ) < 2 ) {
		return '';
	}

	ob_start();
	?>
	<div class="compare-scroll reveal">
		<table class="compare-table">
			<thead>
				<tr>
					<td></td>
					<?php foreach ( $products as $p ) : ?>
						<th scope="col" class="<?php echo $p->get_id() === (int) $current_id ? 'is-current' : ''; ?>">
							<a href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>">
								<?php echo $p->get_image_id() ? wp_get_attachment_image( $p->get_image_id(), 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- self-escaping. ?>
								<span><?php echo esc_html( $p->get_name() ); ?></span>
							</a>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( alrenas_compare_rows() as $key => $label ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $label ); ?></th>
						<?php foreach ( $products as $p ) : ?>
							<?php
							$cells = (array) get_post_meta( $p->get_id(), '_alrenas_compare', true );
							$value = 'best_for' === $key ? get_post_meta( $p->get_id(), '_alrenas_best_for', true ) : ( $cells[ $key ] ?? '' );
							?>
							<td class="<?php echo $p->get_id() === (int) $current_id ? 'is-current' : ''; ?>"><?php echo esc_html( $value ? $value : '–' ); ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
	return ob_get_clean();
}

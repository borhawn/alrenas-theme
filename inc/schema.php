<?php
/**
 * Structured data: one connected Rank Math @graph per page.
 *
 * - Product pages: Rank Math's Organization / WebSite / WebPage entities are
 *   kept (they are skipped when a product has no Rank Math rich snippet),
 *   the WebPage becomes an ItemPage about a MedicalDevice node, and the FAQ
 *   joins the same graph. MedicalDevice, not Product: the devices are quoted,
 *   never priced, and Google rejects Product markup without offers, reviews
 *   or a rating.
 * - Blog posts: the article's author is the Organization, not the WordPress
 *   login that happened to publish it.
 * - Breadcrumbs: products sit under the Products page, not the noindexed
 *   product category.
 *
 * @package Alrenas
 */

/**
 * Peer-reviewed studies to attach to a device's schema, keyed by product slug.
 * Each entry is a ScholarlyArticle. Filterable via `alrenas_product_schema_studies`.
 *
 * @return array<string,array<int,array>>
 */
function alrenas_product_schema_studies() {
	$studies = array(
		'al-balance-stabilometric' => array(
			array(
				'@type'         => 'ScholarlyArticle',
				'headline'      => 'Construct Validity and Test–Retest Reliability of the Al Balance Stabilometric System in Healthy Young Adults',
				'datePublished' => '2026-10-26',
				'url'           => 'https://doi.org/10.3390/s26216757',
				'sameAs'        => 'https://doi.org/10.3390/s26216757',
				'isPartOf'      => array(
					'@type' => 'Periodical',
					'name'  => 'Sensors',
				),
			),
		),
	);

	return apply_filters( 'alrenas_product_schema_studies', $studies );
}

/**
 * Medical specialties a device is used in, keyed by product slug
 * (schema.org MedicalSpecialty members).
 *
 * @return array<string,string[]>
 */
function alrenas_product_schema_specialties() {
	$balance = array( 'Physiotherapy', 'Neurologic', 'Geriatric', 'Musculoskeletal' );

	return apply_filters(
		'alrenas_product_schema_specialties',
		array(
			'al-balance-stabilometric' => $balance,
			'al-balance-dyn'           => $balance,
			'standing-balance-trainer' => array( 'Physiotherapy', 'Neurologic', 'Geriatric' ),
		)
	);
}

/**
 * The value of a product's visible attribute whose label matches, or ''.
 *
 * @param WC_Product $product Product.
 * @param string     $label   Attribute label, case-insensitive.
 * @return string
 */
function alrenas_schema_product_attribute( $product, $label ) {
	foreach ( alrenas_get_grouped_product_attributes( $product ) as $group ) {
		foreach ( $group['specs'] as $spec ) {
			if ( 0 === strcasecmp( trim( $spec['label'] ), $label ) ) {
				return trim( wp_strip_all_tags( $spec['value'] ) );
			}
		}
	}
	return '';
}

/**
 * Keep Rank Math's global entities (Organization, WebSite, WebPage) on
 * product pages, which have no Rank Math rich snippet of their own.
 *
 * @param bool $add Whether to add them.
 * @return bool
 */
function alrenas_schema_keep_global_entities( $add ) {
	if ( function_exists( 'is_product' ) && is_product() ) {
		return true;
	}
	return $add;
}
add_filter( 'rank_math/schema/add_global_entities', 'alrenas_schema_keep_global_entities' );

/**
 * Decode HTML entities (&amp;, &#8211;) that WordPress titles and options
 * carry into JSON-LD strings, where they would be read literally.
 *
 * @param mixed $value Graph value.
 * @return mixed
 */
function alrenas_schema_decode_entities( $value ) {
	if ( is_array( $value ) ) {
		return array_map( 'alrenas_schema_decode_entities', $value );
	}
	return is_string( $value ) ? html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : $value;
}

/**
 * Add the device and its FAQ to a product page's graph; make the
 * Organization the author of blog posts.
 *
 * @param array $data Rank Math JSON-LD entities, keyed by name.
 * @return array
 */
function alrenas_schema_graph( $data ) {
	$org_id = home_url( '/#organization' );

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( ! $product instanceof WC_Product ) {
			return $data;
		}

		$url     = get_permalink( $product->get_id() );
		$slug    = $product->get_slug();
		$page_id = $url . '#webpage';

		$device = array(
			'@type'            => 'MedicalDevice',
			'@id'              => $url . '#device',
			'name'             => $product->get_name(),
			'description'      => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
			'url'              => $url,
			'mainEntityOfPage' => array( '@id' => $page_id ),
		);

		// The descriptive page heading is how buyers search for the device.
		$alt_name = function_exists( 'alrenas_get_product_meta' ) ? alrenas_get_product_meta( $product->get_id(), 'hero_heading' ) : '';
		$showcase = alrenas_showcase( $product );
		$alt_name = $showcase['type_name'] ?? $alt_name;
		if ( $alt_name && $alt_name !== $product->get_name() ) {
			$device['alternateName'] = $alt_name;
		}

		$image_url = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'large' ) : '';
		if ( $image_url ) {
			$device['image'] = $image_url;
		}

		$specialties = alrenas_product_schema_specialties();
		if ( ! empty( $specialties[ $slug ] ) ) {
			$device['relevantSpecialty'] = array_values( $specialties[ $slug ] );
		}

		// Only conformity marks the product's own Standards attribute names
		// (that field can also list harmonised standards, which are not marks).
		$standards = alrenas_schema_product_attribute( $product, 'Standards' );
		preg_match_all( '/\b(CE|UKCA)\b/', $standards, $marks );
		$marks = array_unique( $marks[1] );
		if ( $marks ) {
			$device['legalStatus'] = sprintf( '%s marked', implode( ' and ', $marks ) );
		}

		$studies = alrenas_product_schema_studies();
		if ( ! empty( $studies[ $slug ] ) ) {
			$device['subjectOf'] = $studies[ $slug ];
		}

		$data['alrenasDevice'] = $device;

		// The page node: an ItemPage about the device. With FAQs it is also
		// an FAQPage whose mainEntity is the questions (one page node, as
		// Rank Math itself does), so no separate FAQPage node competes with it.
		$page_key = null;
		foreach ( $data as $key => $node ) {
			if ( is_array( $node ) && isset( $node['@id'] ) && $page_id === $node['@id'] ) {
				$page_key = $key;
				break;
			}
		}
		if ( null !== $page_key ) {
			$questions = array();
			foreach ( alrenas_get_product_faq_items( $product->get_id() ) as $item ) {
				$questions[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $item['question'] ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( $item['answer'] ),
					),
				);
			}

			$page              = $data[ $page_key ];
			$page['@type']     = $questions ? array( 'ItemPage', 'FAQPage' ) : 'ItemPage';
			$page['about']     = array( '@id' => $url . '#device' );
			$page['publisher'] = array( '@id' => $org_id );
			if ( $questions ) {
				$page['mainEntity'] = $questions;
			} else {
				$page['mainEntity'] = array( '@id' => $url . '#device' );
			}
			unset( $page['author'] );
			$data[ $page_key ] = $page;
		}

		// The device node replaces any Product schema saved in a product's
		// Rank Math Schema tab (Product without offers is a Google error), and
		// any other FAQPage node would duplicate the FAQ.
		foreach ( $data as $key => $node ) {
			if ( $key === $page_key || ! is_array( $node ) || empty( $node['@type'] ) ) {
				continue;
			}
			$types = (array) $node['@type'];
			if ( in_array( 'Product', $types, true ) || in_array( 'FAQPage', $types, true ) ) {
				unset( $data[ $key ] );
			}
		}
	}

	if ( is_singular( 'post' ) || ( function_exists( 'is_product' ) && is_product() ) ) {
		// The Organization speaks for the site; drop the WordPress-login Person.
		foreach ( $data as $key => $node ) {
			if ( ! is_array( $node ) || empty( $node['@type'] ) ) {
				continue;
			}
			$types = (array) $node['@type'];
			if ( in_array( 'Person', $types, true ) && isset( $node['@id'] ) && false !== strpos( $node['@id'], '#author' ) ) {
				unset( $data[ $key ] );
				continue;
			}
			if ( isset( $node['author'] ) ) {
				$data[ $key ]['author'] = array(
					'@type' => 'Organization',
					'@id'   => $org_id,
					'name'  => get_bloginfo( 'name' ),
				);
			}
		}
	}

	return alrenas_schema_decode_entities( $data );
}
// After Rank Math's own clean-up at 99, so nothing re-merges these nodes.
add_filter( 'rank_math/json_ld', 'alrenas_schema_graph', 200 );

/**
 * Products sit under the Products page in breadcrumbs (visible and
 * BreadcrumbList), not under the product category, which is noindexed.
 *
 * @param array $crumbs Rank Math crumbs: [ label, url, ... ].
 * @return array
 */
function alrenas_schema_product_breadcrumbs( $crumbs ) {
	if ( ! function_exists( 'is_product' ) || ! is_product() || ! function_exists( 'wc_get_page_id' ) ) {
		return $crumbs;
	}

	$shop_id = wc_get_page_id( 'shop' );
	if ( $shop_id <= 0 ) {
		return $crumbs;
	}

	$shop_url = get_permalink( $shop_id );
	$terms    = get_the_terms( get_queried_object_id(), 'product_cat' );
	$cat_urls = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$cat_urls[] = trailingslashit( get_term_link( $term ) );
	}

	$out      = array();
	$has_shop = false;
	foreach ( $crumbs as $crumb ) {
		$link = isset( $crumb[1] ) ? trailingslashit( $crumb[1] ) : '';
		if ( $link && in_array( $link, $cat_urls, true ) ) {
			if ( ! $has_shop ) {
				$out[]    = array( get_the_title( $shop_id ), $shop_url );
				$has_shop = true;
			}
			continue;
		}
		if ( $link && trailingslashit( $shop_url ) === $link ) {
			$has_shop = true;
		}
		$out[] = $crumb;
	}

	return $out;
}
add_filter( 'rank_math/frontend/breadcrumb/items', 'alrenas_schema_product_breadcrumbs' );

/**
 * Leave price and stock out of link previews. Products are quoted, so Rank Math would send
 * "Price 0,00$" and "In stock" with every shared product link. An empty value drops the tag.
 *
 * @param string $content Tag content.
 * @return string
 */
function alrenas_social_drop_price_tag( $content ) {
	return is_singular( 'product' ) ? '' : $content;
}
add_filter( 'rank_math/opengraph/facebook/product_price_amount', 'alrenas_social_drop_price_tag' );
add_filter( 'rank_math/opengraph/facebook/product_price_currency', 'alrenas_social_drop_price_tag' );
add_filter( 'rank_math/opengraph/facebook/product_availability', 'alrenas_social_drop_price_tag' );

/**
 * The same for the label and value pairs that Slack shows under a link.
 *
 * @param array $data Label => value.
 * @return array
 */
function alrenas_social_drop_price_labels( $data ) {
	return is_singular( 'product' ) ? array() : $data;
}
add_filter( 'rank_math/opengraph/slack_enhanced_data', 'alrenas_social_drop_price_labels' );

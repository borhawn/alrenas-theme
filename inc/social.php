<?php
/**
 * Social profiles: one list, kept in Rank Math (Titles & Meta → Social Meta:
 * Facebook Page URL + Additional Profiles). The same URLs feed the
 * Organization's sameAs in the schema, the footer and the Contact details.
 *
 * @package Alrenas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Networks the theme can show, keyed by slug: host pattern and visible name.
 *
 * @return array<string,array{host:string,name:string}>
 */
function alrenas_social_networks() {
	return array(
		'linkedin'  => array( 'host' => '/(^|\.)linkedin\.com$/', 'name' => 'LinkedIn' ),
		'instagram' => array( 'host' => '/(^|\.)instagram\.com$/', 'name' => 'Instagram' ),
		'youtube'   => array( 'host' => '/(^|\.)(youtube\.com|youtu\.be)$/', 'name' => 'YouTube' ),
		'facebook'  => array( 'host' => '/(^|\.)facebook\.com$/', 'name' => 'Facebook' ),
	);
}

/**
 * The site's social profiles in network order, each with network, name and url.
 * Unknown networks are left out (no icon to show for them).
 *
 * @return array<int,array{network:string,name:string,url:string}>
 */
function alrenas_get_social_profiles() {
	$urls   = array();
	$titles = get_option( 'rank-math-options-titles', array() );
	if ( ! empty( $titles['social_url_facebook'] ) ) {
		$urls[] = $titles['social_url_facebook'];
	}
	if ( ! empty( $titles['social_additional_profiles'] ) ) {
		$urls = array_merge( $urls, preg_split( '/\s+/', (string) $titles['social_additional_profiles'] ) );
	}

	$found = array();
	foreach ( $urls as $url ) {
		$url  = esc_url_raw( trim( $url ) );
		$host = $url ? strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) ) : '';
		foreach ( alrenas_social_networks() as $slug => $network ) {
			if ( $host && ! isset( $found[ $slug ] ) && preg_match( $network['host'], $host ) ) {
				$found[ $slug ] = array(
					'network' => $slug,
					'name'    => $network['name'],
					'url'     => $url,
				);
			}
		}
	}

	$ordered = array();
	foreach ( array_keys( alrenas_social_networks() ) as $slug ) {
		if ( isset( $found[ $slug ] ) ) {
			$ordered[] = $found[ $slug ];
		}
	}

	return apply_filters( 'alrenas_social_profiles', $ordered );
}

/**
 * A network's logo as inline SVG, drawn as a 1.5px outline to sit with the
 * Solar "Linear" icons. Empty string for an unknown network.
 *
 * @param string $network Network slug.
 * @return string
 */
function alrenas_social_icon( $network ) {
	$drawings = array(
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".75" fill="currentColor" stroke="none"/>',
		'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="4"/><path stroke-linecap="round" d="M7.5 10.5v6M11 16.5v-6m0 2.75c0-1.5 1-2.75 2.5-2.75s2.5 1 2.5 2.5v3.5"/><circle cx="7.5" cy="7.5" r=".9" fill="currentColor" stroke="none"/>',
		'youtube'   => '<path d="M2.5 12c0-3 .3-4.6 1-5.3C4.3 6 6 5.8 12 5.8s7.7.2 8.5.9c.7.7 1 2.3 1 5.3s-.3 4.6-1 5.3c-.8.7-2.5.9-8.5.9s-7.7-.2-8.5-.9c-.7-.7-1-2.3-1-5.3z"/><path stroke-linejoin="round" d="M10.25 9.5v5l4.25-2.5z"/>',
		'facebook'  => '<path stroke-linejoin="round" d="M14.5 8H16V5h-2.5A3.5 3.5 0 0 0 10 8.5V11H8v3h2v7h3v-7h2.25l.5-3H13V9.5A1.5 1.5 0 0 1 14.5 8z"/>',
	);

	if ( ! isset( $drawings[ $network ] ) ) {
		return '';
	}

	return '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1.5">' . $drawings[ $network ] . '</g></svg>';
}

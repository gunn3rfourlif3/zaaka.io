<?php
/**
 * Search and share metadata: description, canonical for archives, Open Graph
 * and the Twitter card.
 *
 * Without these, a zaaka.io link pasted into WhatsApp, LinkedIn or Slack
 * unfurls as a bare URL — no image, no line of copy — which for a studio that
 * wins work through referral is the first impression of the portfolio. Search
 * engines likewise had to guess a snippet for every page.
 *
 * Sources, in order: a project's hand-written excerpt and featured image; a
 * page's first paragraph; the site tagline and a default card. Every
 * description is text already on the page, except the one-line fallback for a
 * discipline or sector that has no description of its own.
 *
 * Done in the theme rather than with an SEO plugin because there are eight
 * pages and six projects. If a plugin is ever installed, remove this file:
 * two sets of tags is worse than either.
 *
 * @package Zaaka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Trim to a snippet length at a word boundary. */
function zaaka_meta_trim( $text, $max = 160 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' ) ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max - 1 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, " ,.;:—–-" ) . '…';
}

/** The first paragraph block of a post's content: a page's own lede. */
function zaaka_meta_first_paragraph( $post ) {
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		$stack = array( $block );
		while ( $stack ) {
			$b = array_shift( $stack );
			if ( 'core/paragraph' === $b['blockName'] ) {
				$text = trim( wp_strip_all_tags( $b['innerHTML'] ) );
				// Skip eyebrows and one-word labels; a lede is a sentence.
				if ( mb_strlen( $text ) >= 40 ) {
					return $text;
				}
			}
			if ( ! empty( $b['innerBlocks'] ) ) {
				$stack = array_merge( $b['innerBlocks'], $stack );
			}
		}
	}
	return '';
}

function zaaka_meta_description() {
	if ( is_front_page() ) {
		return get_bloginfo( 'description' );
	}
	if ( is_post_type_archive( 'project' ) ) {
		return __( 'Each entry states exactly what we did on it. Where we contributed to something rather than built it, we say so.', 'zaaka-studio' );
	}
	if ( is_tax( array( 'discipline', 'sector' ) ) ) {
		$term = get_queried_object();
		return $term->description
			? $term->description
			/* translators: %s: discipline or sector name. */
			: sprintf( __( '%s projects by Zaaka: what we built, and what it changed.', 'zaaka-studio' ), $term->name );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( has_excerpt( $post ) ) {
			return $post->post_excerpt;
		}
		$lede = zaaka_meta_first_paragraph( $post );
		if ( $lede ) {
			return $lede;
		}
	}
	return get_bloginfo( 'description' );
}

/** The URL this view should be known by, or '' to leave it to core. */
function zaaka_meta_url() {
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_post_type_archive( 'project' ) ) {
		$url = get_post_type_archive_link( 'project' );
	} elseif ( is_tax( array( 'discipline', 'sector' ) ) ) {
		$url = get_term_link( get_queried_object() );
	} else {
		return '';
	}
	if ( is_wp_error( $url ) ) {
		return '';
	}
	return $paged > 1 ? trailingslashit( $url ) . 'page/' . $paged . '/' : $url;
}

/** [url, width, height] of the share image. */
function zaaka_meta_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $img ) {
			return array( $img[0], (int) $img[1], (int) $img[2] );
		}
	}
	return array( get_template_directory_uri() . '/assets/img/og-default.jpg?ver=' . ZAAKA_VERSION, 1200, 630 );
}

function zaaka_meta_tags() {
	if ( is_404() || is_search() || is_feed() ) {
		return;
	}

	$description = zaaka_meta_trim( zaaka_meta_description() );
	$url         = zaaka_meta_url();
	list( $image, $w, $h ) = zaaka_meta_image();
	$title       = wp_get_document_title();

	// Core prints rel=canonical on singular views only; archives had none.
	if ( $url && ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}

	$tags = array(
		'description'     => $description,
		'og:type'         => is_singular( 'project' ) ? 'article' : 'website',
		'og:site_name'    => get_bloginfo( 'name' ),
		'og:locale'       => str_replace( '-', '_', get_bloginfo( 'language' ) ),
		'og:title'        => $title,
		'og:description'  => $description,
		'og:url'          => $url ? $url : home_url( add_query_arg( array() ) ),
		'og:image'        => $image,
		'og:image:width'  => (string) $w,
		'og:image:height' => (string) $h,
		'twitter:card'    => 'summary_large_image',
	);

	foreach ( $tags as $key => $value ) {
		if ( '' === $value ) {
			continue;
		}
		$attr = 0 === strpos( $key, 'og:' ) ? 'property' : 'name';
		printf( '<meta %s="%s" content="%s">' . "\n", $attr, esc_attr( $key ), esc_attr( $value ) );
	}
}
add_action( 'wp_head', 'zaaka_meta_tags', 2 );

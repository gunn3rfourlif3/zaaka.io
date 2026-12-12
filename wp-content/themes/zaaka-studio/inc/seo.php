<?php
/**
 * Search: titles, what gets indexed, structured data, image loading.
 *
 * Companion to inc/meta.php (descriptions and share tags). Same rule applies:
 * if an SEO plugin is ever installed, remove both files.
 *
 * - Titles. Core gives "About – Zaaka.io", which says nothing to someone
 *   scanning results. Any page or project can carry its own search title in
 *   the `zaaka_seo_title` field (REST or the Custom Fields panel); projects
 *   without one get "<Name> case study". Archives get readable names.
 * - Index. The site has no blog, so the WordPress sample post and its
 *   category are out of the sitemap and marked noindex; a discipline or
 *   sector with a single project is a near-copy of that project's card, so
 *   it is noindex until a second project joins it. The /work/ archive, which
 *   core leaves out of the sitemap, is added.
 * - Structured data. Organization gains its address and email; projects get
 *   CreativeWork and a breadcrumb trail; other pages get the breadcrumb.
 * - Images. The case-study hero is the largest paint on the page, so it is
 *   fetched first; the "Keep reading" cards below the fold load lazily.
 *
 * @package Zaaka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------- titles -- */

function zaaka_seo_register_meta() {
	foreach ( array( 'page', 'project' ) as $type ) {
		register_post_meta(
			$type,
			'zaaka_seo_title',
			array(
				'type'          => 'string',
				'description'   => __( 'Search title. Shown in results and share cards. Around 50–60 characters.', 'zaaka-studio' ),
				'single'        => true,
				'default'       => '',
				'show_in_rest'  => true,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'zaaka_seo_register_meta' );

/** "Fintech projects", not "Sector: Fintech". */
function zaaka_seo_term_title( $term ) {
	/* translators: %s: discipline or sector name. */
	return sprintf( __( '%s projects', 'zaaka-studio' ), $term->name );
}

function zaaka_seo_document_title( $title ) {
	if ( is_front_page() ) {
		$id = (int) get_option( 'page_on_front' );
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
	} else {
		$id = 0;
	}
	if ( $id ) {
		$custom = trim( (string) get_post_meta( $id, 'zaaka_seo_title', true ) );
		if ( '' !== $custom ) {
			return esc_html( $custom );
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'zaaka_seo_document_title' );

function zaaka_seo_title_parts( $parts ) {
	if ( is_singular( 'project' ) ) {
		/* translators: %s: project name. */
		$parts['title'] = sprintf( __( '%s case study', 'zaaka-studio' ), single_post_title( '', false ) );
	} elseif ( is_post_type_archive( 'project' ) ) {
		$parts['title'] = __( 'Work: case studies in product, platforms and e-commerce', 'zaaka-studio' );
	} elseif ( is_tax( array( 'discipline', 'sector' ) ) ) {
		$parts['title'] = zaaka_seo_term_title( get_queried_object() );
	}
	if ( is_front_page() ) {
		// The tagline is a sentence, too long for a title; this says what and where.
		return array(
			'title'   => 'Zaaka',
			'tagline' => __( 'Design and engineering studio in Johannesburg', 'zaaka-studio' ),
		);
	}
	// "Zaaka" reads as a name; "Zaaka.io" in every title reads as a URL.
	if ( isset( $parts['site'] ) ) {
		$parts['site'] = 'Zaaka';
	}
	unset( $parts['tagline'] );
	return $parts;
}
add_filter( 'document_title_parts', 'zaaka_seo_title_parts' );

function zaaka_seo_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'zaaka_seo_title_separator' );

/** The on-page heading of a discipline or sector archive. */
function zaaka_seo_archive_heading( $title ) {
	if ( is_tax( array( 'discipline', 'sector' ) ) ) {
		return esc_html( zaaka_seo_term_title( get_queried_object() ) );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'zaaka_seo_archive_heading' );

/* -------------------------------------------------------------- index -- */

/** Views that should stay out of search results. */
function zaaka_seo_is_thin() {
	if ( is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
		return true;
	}
	if ( is_tax( array( 'discipline', 'sector' ) ) ) {
		return (int) get_queried_object()->count < 2;
	}
	return false;
}

function zaaka_seo_robots( $robots ) {
	if ( zaaka_seo_is_thin() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'zaaka_seo_robots' );

function zaaka_seo_sitemap_post_types( $types ) {
	unset( $types['post'] );
	return $types;
}
add_filter( 'wp_sitemaps_post_types', 'zaaka_seo_sitemap_post_types' );

function zaaka_seo_sitemap_taxonomies( $taxonomies ) {
	unset( $taxonomies['category'], $taxonomies['post_tag'] );
	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'zaaka_seo_sitemap_taxonomies' );

function zaaka_seo_sitemap_terms( $args, $taxonomy ) {
	if ( in_array( $taxonomy, array( 'discipline', 'sector' ), true ) ) {
		// Mirrors zaaka_seo_is_thin(): only terms with two or more projects.
		$args['hide_empty'] = true;
		$ids                = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'fields'     => 'ids',
				'hide_empty' => true,
				'number'     => 0,
			)
		);
		$keep = array();
		foreach ( (array) $ids as $id ) {
			$term = get_term( $id, $taxonomy );
			if ( $term && ! is_wp_error( $term ) && $term->count >= 2 ) {
				$keep[] = (int) $id;
			}
		}
		$args['include'] = $keep ? $keep : array( 0 );
	}
	return $args;
}
add_filter( 'wp_sitemaps_taxonomies_query_args', 'zaaka_seo_sitemap_terms', 10, 2 );

/** /work/ is a real page of the site; core's sitemap only lists posts and terms. */
function zaaka_seo_sitemap_provider() {
	if ( ! class_exists( 'WP_Sitemaps_Provider' ) || ! function_exists( 'wp_register_sitemap_provider' ) ) {
		return;
	}
	if ( ! class_exists( 'Zaaka_Sitemaps_Archives' ) ) {
		/** One sitemap holding the project archive. */
		class Zaaka_Sitemaps_Archives extends WP_Sitemaps_Provider {
			public function __construct() {
				$this->name        = 'archives';
				$this->object_type = 'archive';
			}
			public function get_url_list( $page_num, $object_subtype = '' ) {
				$link = get_post_type_archive_link( 'project' );
				return ( 1 === (int) $page_num && $link ) ? array( array( 'loc' => $link ) ) : array();
			}
			public function get_max_num_pages( $object_subtype = '' ) {
				return 1;
			}
		}
	}
	wp_register_sitemap_provider( 'archives', new Zaaka_Sitemaps_Archives() );
}
add_action( 'init', 'zaaka_seo_sitemap_provider' );

/* ---------------------------------------------------- structured data -- */

function zaaka_seo_breadcrumbs() {
	$crumbs = array( array( __( 'Home', 'zaaka-studio' ), home_url( '/' ) ) );
	if ( is_singular( 'project' ) ) {
		$crumbs[] = array( __( 'Work', 'zaaka-studio' ), get_post_type_archive_link( 'project' ) );
		$crumbs[] = array( single_post_title( '', false ), get_permalink() );
	} elseif ( is_tax( array( 'discipline', 'sector' ) ) ) {
		$crumbs[] = array( __( 'Work', 'zaaka-studio' ), get_post_type_archive_link( 'project' ) );
		$crumbs[] = array( zaaka_seo_term_title( get_queried_object() ), get_term_link( get_queried_object() ) );
	} elseif ( is_post_type_archive( 'project' ) ) {
		$crumbs[] = array( __( 'Work', 'zaaka-studio' ), get_post_type_archive_link( 'project' ) );
	} elseif ( is_page() && ! is_front_page() ) {
		$crumbs[] = array( single_post_title( '', false ), get_permalink() );
	} else {
		return null;
	}

	$items = array();
	foreach ( $crumbs as $i => $crumb ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => wp_strip_all_tags( $crumb[0] ),
			'item'     => $crumb[1],
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => ( is_singular() ? get_permalink() : zaaka_meta_url() ) . '#breadcrumb',
		'itemListElement' => $items,
	);
}

function zaaka_seo_schema() {
	if ( is_front_page() || is_404() || is_search() || zaaka_seo_is_thin() ) {
		return; // The front page has its own graph in functions.php.
	}

	$graph  = array();
	$crumbs = zaaka_seo_breadcrumbs();
	if ( $crumbs ) {
		$graph[] = $crumbs;
	}

	if ( is_singular( 'project' ) ) {
		$post = get_queried_object();
		$work = array(
			'@type'       => 'CreativeWork',
			'@id'         => get_permalink( $post ) . '#work',
			'name'        => get_the_title( $post ),
			'url'         => get_permalink( $post ),
			'description' => zaaka_meta_trim( zaaka_meta_description(), 300 ),
			'creator'     => array( '@id' => home_url( '/#organization' ) ),
			'publisher'   => array( '@id' => home_url( '/#organization' ) ),
			'dateModified' => get_post_modified_time( 'c', true, $post ),
		);
		if ( has_post_thumbnail( $post ) ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'large' );
			if ( $img ) {
				$work['image'] = $img[0];
			}
		}
		$terms = wp_get_post_terms( $post->ID, array( 'discipline', 'sector' ), array( 'fields' => 'names' ) );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$work['keywords'] = implode( ', ', $terms );
		}
		$graph[] = $work;
	}

	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	) . '</script>' . "\n";
}
add_action( 'wp_head', 'zaaka_seo_schema', 21 );

/* ------------------------------------------------------------- images -- */

/**
 * The single-project template renders the hero as a featured image outside any
 * query and the related cards inside one. Core can't tell them apart reliably,
 * so this does: hero first, cards lazy.
 */
function zaaka_seo_featured_image_loading( $html, $block ) {
	if ( ! is_singular( 'project' ) || false === strpos( $html, '<img' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag( 'img' ) ) {
		return $html;
	}
	if ( isset( $block['context']['queryId'] ) || ! empty( $block['attrs']['isLink'] ) ) {
		$p->set_attribute( 'loading', 'lazy' );
		$p->remove_attribute( 'fetchpriority' );
	} else {
		$p->set_attribute( 'fetchpriority', 'high' );
		$p->remove_attribute( 'loading' );
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'zaaka_seo_featured_image_loading', 10, 2 );

/* --------------------------------------------------------------- head -- */

// No blog, no comments: the feeds, RSD and shortlink are noise in <head>.
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/** The hero headline is the largest paint; fetch its face before CSS asks. */
function zaaka_seo_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/inter-tight-var.woff2' )
	);
}
add_action( 'wp_head', 'zaaka_seo_preload_fonts', 1 );

<?php
/**
 * Small, boring hardening that a theme can do on shared hosting.
 *
 * The login name was public in three places — /wp-json/wp/v2/users,
 * /?author=1 redirecting to /author/<login>/, and the users sitemap — which
 * hands a password-guessing bot half of every attempt. None of those serve a
 * visitor: the site has one author and no author pages worth reading.
 *
 * @package Zaaka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The users endpoints, for anyone not signed in. The block editor still gets
 * them, because it runs signed in.
 */
function zaaka_hide_users_endpoint( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'zaaka_hide_users_endpoint' );

/**
 * /?author=N and /author/<login>/ go home instead of revealing the login.
 * Priority 1 so it runs before core's canonical redirect, which is the step
 * that would otherwise turn ?author=1 into /author/admin/.
 */
function zaaka_no_author_archives() {
	if ( is_admin() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only routing check.
		wp_safe_redirect( home_url( '/' ), 301, 'Zaaka' );
		exit;
	}
}
add_action( 'template_redirect', 'zaaka_no_author_archives', 1 );

/** The users sitemap lists every login name. */
function zaaka_no_users_sitemap( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'zaaka_no_users_sitemap', 10, 2 );

/**
 * Response headers. HSTS is deliberately not here: it would make a lapsed
 * certificate — or a lapsed domain, as on 12 December 2026 — impossible for a
 * visitor to click past, and the subdomains (auction., xnith.) are hosted
 * elsewhere. Add it once renewals are automated end to end.
 */
function zaaka_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	header_remove( 'X-Powered-By' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
}
add_action( 'send_headers', 'zaaka_security_headers' );

<?php
/**
 * evive #744: don't expose WordPress usernames to visitors who aren't logged in. Usernames are half of a
 * login, and bots harvest them from the places below. Nothing changes for logged-in users (the editor needs
 * the users endpoint). First built and tested for invaise.com (invaise #739).
 *
 * Opt out per site, in a child theme or plugin:
 *   add_filter( 'evive_hide_usernames', '__return_false' );   // public author archives, users in REST, sitemap and oEmbed
 *   add_filter( 'evive_disable_xmlrpc', '__return_false' );   // the site needs XML-RPC (Jetpack, the WordPress app)
 *
 * Feeds stay on: they show the author's display name, so give each author one that isn't the login name.
 *
 * @package evive
 */

defined( 'ABSPATH' ) || exit;

/** Hide usernames on this request? Only for visitors, unless $everyone (output that is the same for all). */
function evive_hide_usernames( bool $everyone = false ): bool {
	return apply_filters( 'evive_hide_usernames', true ) && ( $everyone || ! is_user_logged_in() );
}

// Users sitemap: not listed in wp-sitemap.xml, and wp-sitemap-users-1.xml is a 404.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name && evive_hide_usernames( true ) ? false : $provider;
}, 10, 2 );

// Author archives (/author/<name>/, their feeds) and ?author=N: a plain 404, before the query runs and before
// WordPress can redirect ?author=1 to /author/<name>/. REST requests also pass here (?author=N filters posts
// there) and are left alone; that check comes first, so the REST login is not determined too early.
add_action( 'parse_request', function ( $wp ) {
	if ( ! empty( $wp->query_vars['rest_route'] ) ) {
		return;
	}
	if ( ( ! empty( $wp->query_vars['author'] ) || ! empty( $wp->query_vars['author_name'] ) ) && evive_hide_usernames() ) {
		$wp->query_vars = [ 'error' => '404' ];
	}
}, 20 );

// Author links in templates and feeds go to the home page, as the archive is a 404.
add_filter( 'author_link', function ( $link ) {
	return evive_hide_usernames() ? home_url( '/' ) : $link;
} );

// REST API: the /wp/v2/users routes exist only for logged-in users.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! evive_hide_usernames() ) {
		return $endpoints;
	}
	return array_filter( $endpoints, fn( $route ) => ! str_starts_with( $route, '/wp/v2/users' ), ARRAY_FILTER_USE_KEY );
} );

// oEmbed: no author name or author URL.
add_filter( 'oembed_response_data', function ( $data ) {
	if ( evive_hide_usernames( true ) ) {
		unset( $data['author_name'], $data['author_url'] );
	}
	return $data;
} );

// Comments by a registered user carry the class comment-author-<name>.
add_filter( 'comment_class', function ( $classes ) {
	return evive_hide_usernames() ? array_values( array_filter( $classes, fn( $class ) => ! str_starts_with( $class, 'comment-author-' ) ) ) : $classes;
} );

// XML-RPC: 403 for every request (logins, system.listMethods, pingbacks), and no longer announced.
add_action( 'init', function () {
	if ( ! apply_filters( 'evive_disable_xmlrpc', true ) ) {
		return;
	}
	if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
		status_header( 403 );
		exit;
	}
	remove_action( 'wp_head', 'rsd_link' );
	add_filter( 'wp_headers', function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	} );
}, 0 );

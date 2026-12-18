<?php
/**
 * evive #778: a "Cookie settings" link in the footer while the evive Cookie Banner is switched on (mode preview
 * or live), so a visitor can change or withdraw consent as easily as it was given (GDPR). The banner itself opens
 * on a click on any link to #cookie-settings.
 *
 * The link is added when the footer is rendered, never stored: it also shows in a customer's own footer (child
 * theme or Site Editor) and is gone as soon as the plugin is. A footer that already has such a link stays as it is.
 * Place: next to the Privacy link; without one, at the end of the copyright line; without that, at the end.
 *
 * Opt out per site: add_filter( 'evive_cookie_settings_link', '__return_false' );
 *
 * @package evive
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'render_block_core/template-part', function ( $html, $block ) {
	$slug = $block['attrs']['slug'] ?? '';
	if ( ! str_starts_with( $slug, 'footer' ) && ! preg_match( '/^\s*<footer\b/i', $html ) ) {
		return $html;
	}
	// evive_cb_active() (the plugin): false when its mode is "off".
	$active = function_exists( 'evive_cb_active' ) && evive_cb_active();
	if ( ! apply_filters( 'evive_cookie_settings_link', $active ) || preg_match( '/#cookie-settings\b|data-evive-cookie-settings/', $html ) ) {
		return $html;
	}
	return evive_add_cookie_settings_link( $html );
}, 10, 2 );

/** The footer's HTML with the link added. */
function evive_add_cookie_settings_link( string $html ): string {
	$label = esc_html_x( 'Cookie settings', 'footer link', 'evive' );
	$link  = '<a class="evive-cookie-settings" href="#cookie-settings">' . $label . '</a>';

	// Next to the Privacy link: another item in a menu or list, or another link in a line of text.
	foreach ( evive_privacy_link_offsets( $html ) as [ $start, $end ] ) {
		$before = substr( $html, 0, $start );
		$after  = substr( $html, $end );

		if ( preg_match( '~<li\b[^>]*>\s*$~i', $before, $li ) && preg_match( '~^\s*</li>~i', $after, $close ) ) {
			$anchor = substr( $html, $start, $end - $start );
			$label  = str_contains( $anchor, 'wp-block-navigation-item__label' ) ? '<span class="wp-block-navigation-item__label">' . $label . '</span>' : $label;
			// The same classes and styles as the Privacy item, so it looks the same in any footer.
			$item = new WP_HTML_Tag_Processor( trim( $li[0] ) . substr( $anchor, 0, strpos( $anchor, '>' ) + 1 ) );
			while ( $item->next_tag() ) {
				foreach ( [ 'id', 'title', 'target', 'rel', 'aria-current', 'aria-label' ] as $attribute ) {
					$item->remove_attribute( $attribute );
				}
				$item->remove_class( 'current-menu-item' );
				if ( 'A' === $item->get_tag() ) {
					$item->set_attribute( 'href', '#cookie-settings' );
					$item->add_class( 'evive-cookie-settings' );
				}
			}
			return $before . $anchor . $close[0] . $item->get_updated_html() . $label . '</a></li>' . substr( $after, strlen( $close[0] ) );
		}

		if ( strripos( $before, '<p' ) > (int) strripos( $before, '</p>' ) ) {
			// Keep the separator the line already uses.
			$separator = preg_match( '~^\s*([·•|/])~u', $after, $m ) || preg_match( '~([·•|/])\s*$~u', $before, $m ) ? $m[1] : '·';
			return $before . substr( $html, $start, $end - $start ) . ' ' . $separator . ' ' . $link . $after;
		}
	}

	// At the end of the copyright line.
	if ( preg_match( '~<p\b[^>]*>(?:(?!</p>).)*(?:©|&copy;|&#169;)(?:(?!</p>).)*(?=</p>)~su', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return substr_replace( $html, ' · ' . $link, $m[0][1] + strlen( $m[0][0] ), 0 );
	}

	// A line of its own, inside the footer's outer group.
	$end = strripos( $html, '</div>' );
	$end = false === $end ? strripos( $html, '</footer>' ) : $end;
	return substr_replace( $html, '<p class="has-xs-font-size">' . $link . '</p>', false === $end ? strlen( $html ) : $end, 0 );
}

/**
 * Start and end offsets of the links to the privacy policy, best match first: the page picked under
 * Settings → Privacy, then links with "privacy" in their text or address.
 */
function evive_privacy_link_offsets( string $html ): array {
	$policy = untrailingslashit( get_privacy_policy_url() );
	$exact  = [];
	$other  = [];
	preg_match_all( '~<a\b[^>]*>.*?</a>~is', $html, $links, PREG_OFFSET_CAPTURE );
	foreach ( $links[0] as [ $link, $start ] ) {
		$tag = new WP_HTML_Tag_Processor( $link );
		$tag->next_tag();
		$href   = (string) $tag->get_attribute( 'href' );
		$offset = [ $start, $start + strlen( $link ) ];
		if ( '' !== $policy && untrailingslashit( $href ) === $policy ) {
			$exact[] = $offset;
		} elseif ( false !== stripos( wp_strip_all_tags( $link ) . ' ' . wp_parse_url( $href, PHP_URL_PATH ), 'privacy' ) ) {
			$other[] = $offset;
		}
	}
	return array_merge( $exact, $other );
}

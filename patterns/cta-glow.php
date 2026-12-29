<?php
/**
 * Title: CTA band: dark with aurora
 * Slug: evive/cta-glow
 * Categories: evive-cta
 * Keywords: cta, call to action, dark, aurora, glow, closing
 * Viewport Width: 1280
 * Description: A closing call to action on a dark section with moving colour (block style Aurora; Glow is calmer): a centred heading with one highlighted word in a gradient, one line and two buttons. Fits at the end of a page that starts with Hero: dark with glow.
 *
 * @package evive
 */

?>
<!-- wp:group {"align":"full","className":"is-style-aurora","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"46rem"}} -->
<div class="wp-block-group alignfull is-style-aurora" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"textAlign":"center","fontSize":"xxl"} -->
<h2 class="wp-block-heading has-text-align-center has-xxl-font-size"><?php echo esc_html_x( 'Ready when', 'placeholder', 'evive' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color"><?php echo esc_html_x( 'you are', 'placeholder', 'evive' ); ?></mark>.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"l"} -->
<p class="has-text-align-center has-muted-color has-text-color has-l-font-size"><?php echo esc_html_x( 'One line that takes away the last doubt.', 'placeholder', 'evive' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"backgroundColor":"accent","textColor":"accent-contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-contrast-color has-accent-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html_x( 'Primary action', 'placeholder', 'evive' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Secondary action', 'placeholder', 'evive' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

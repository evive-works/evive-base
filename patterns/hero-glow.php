<?php
/**
 * Title: Hero: dark with glow and activity card
 * Slug: evive/hero-glow
 * Categories: evive-hero
 * Keywords: hero, dark, glow, aurora, gradient, activity, live, product
 * Viewport Width: 1280
 * Description: A dark hero in the site's own colours with soft light behind it (block style Glow; switch the section to Aurora for brighter, moving colour). Pill label, H1 with one highlighted word in a gradient (Highlight format), text, two buttons, and an Activity card on the right whose steps light up one by one. Fill the card with what really happens in the product. On phones the card goes below the text.
 *
 * @package evive
 */

?>
<!-- wp:group {"align":"full","className":"is-style-glow","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-glow" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><strong><?php echo esc_html_x( 'New', 'placeholder', 'evive' ); ?></strong> <?php echo esc_html_x( 'A short line about what is new', 'placeholder', 'evive' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xxl"} -->
<h1 class="wp-block-heading has-xxl-font-size"><?php echo esc_html_x( 'A headline that ends in one', 'placeholder', 'evive' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color"><?php echo esc_html_x( 'bright word', 'placeholder', 'evive' ); ?></mark>.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"l"} -->
<p class="has-muted-color has-text-color has-l-font-size"><?php echo esc_html_x( 'Supporting text that explains the offer in plain words: what it does and for whom.', 'placeholder', 'evive' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"backgroundColor":"accent","textColor":"accent-contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-contrast-color has-accent-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html_x( 'Primary action', 'placeholder', 'evive' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Secondary action', 'placeholder', 'evive' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:evive/activity {"heading":"<?php echo esc_attr( _x( 'Today', 'placeholder', 'evive' ) ); ?>","meta":"<?php echo esc_attr( _x( 'example', 'placeholder', 'evive' ) ); ?>","meterLabel":"<?php echo esc_attr( _x( 'Progress', 'placeholder', 'evive' ) ); ?>","meterStatus":"<?php echo esc_attr( _x( 'on track', 'placeholder', 'evive' ) ); ?>","meterValues":"20,40,60,80,100","className":"is-style-tilted","style":{"spacing":{"margin":{"left":"auto"}}}} -->
<!-- wp:evive/activity-step {"title":"<?php echo esc_attr( _x( 'Someone signs up', 'placeholder', 'evive' ) ); ?>","text":"<?php echo esc_attr( _x( 'One line about what happens', 'placeholder', 'evive' ) ); ?>","time":"09:12","icon":"user"} /-->

<!-- wp:evive/activity-step {"title":"<?php echo esc_attr( _x( 'Your product does its part', 'placeholder', 'evive' ) ); ?>","text":"<?php echo esc_attr( _x( 'Automatically, without anyone stepping in', 'placeholder', 'evive' ) ); ?>","time":"09:13","icon":"check"} /-->

<!-- wp:evive/activity-step {"title":"<?php echo esc_attr( _x( 'The customer hears back', 'placeholder', 'evive' ) ); ?>","text":"<?php echo esc_attr( _x( 'Right away, in their inbox', 'placeholder', 'evive' ) ); ?>","time":"09:13","icon":"mail"} /-->

<!-- wp:evive/activity-step {"title":"<?php echo esc_attr( _x( 'The team sees it', 'placeholder', 'evive' ) ); ?>","text":"<?php echo esc_attr( _x( 'In the overview, with everything in one place', 'placeholder', 'evive' ) ); ?>","time":"09:20","icon":"chart"} /-->

<!-- wp:evive/activity-step {"title":"<?php echo esc_attr( _x( 'Next step planned', 'placeholder', 'evive' ) ); ?>","text":"<?php echo esc_attr( _x( 'By itself, at the right moment', 'placeholder', 'evive' ) ); ?>","time":"<?php echo esc_attr( _x( 'later', 'placeholder', 'evive' ) ); ?>","icon":"calendar"} /-->
<!-- /wp:evive/activity --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

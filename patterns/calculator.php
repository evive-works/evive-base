<?php
/**
 * Title: Calculator section
 * Slug: evive/calculator
 * Categories: evive-features
 * Keywords: calculator, estimate, savings, roi, sliders, chart, interactive
 * Viewport Width: 1280
 * Description: Heading, one line and a Calculator: sliders on the left, bars and sentences on the right, with a switch between "today" and "with us". The example estimates hours of manual work per weekday; replace the setup (JSON in the block settings) with a calculation that fits the product, keep the numbers honest and say it is an estimate.
 *
 * @package evive
 */

$evive_calc = [
	'inputs' => [
		[ 'name' => 'people', 'label' => _x( 'People on the team', 'placeholder', 'evive' ), 'min' => 1, 'max' => 200, 'step' => 1, 'value' => 12 ],
		[ 'name' => 'hours', 'label' => _x( 'Hours per person per week on manual work', 'placeholder', 'evive' ), 'min' => 0.5, 'max' => 20, 'step' => 0.5, 'value' => 4 ],
		[ 'name' => 'share', 'label' => _x( 'Share that can be automated', 'placeholder', 'evive' ), 'min' => 0, 'max' => 100, 'step' => 5, 'value' => 60, 'suffix' => '%' ],
	],
	'note'   => _x( 'An estimate. Replace this calculation with one that fits your product and say where the numbers come from.', 'placeholder', 'evive' ),
	'vars'   => [ 'week' => 'people * hours', 'saved' => 'people * hours * share / 100' ],
	'modes'  => [
		[
			'label' => _x( 'Today', 'placeholder', 'evive' ),
			'bars'  => array_map( fn( $d ) => [ 'label' => $d, 'value' => 'week / 5' ], [ _x( 'Mon', 'placeholder', 'evive' ), _x( 'Tue', 'placeholder', 'evive' ), _x( 'Wed', 'placeholder', 'evive' ), _x( 'Thu', 'placeholder', 'evive' ), _x( 'Fri', 'placeholder', 'evive' ) ] ),
			'lines' => [ [ 'text' => _x( 'Your team spends about **{week} hours** a week on manual work.', 'placeholder', 'evive' ) ] ],
		],
		[
			'label' => _x( 'With us', 'placeholder', 'evive' ),
			'bars'  => array_map( fn( $d ) => [ 'label' => $d, 'value' => '(week - saved) / 5' ], [ _x( 'Mon', 'placeholder', 'evive' ), _x( 'Tue', 'placeholder', 'evive' ), _x( 'Wed', 'placeholder', 'evive' ), _x( 'Thu', 'placeholder', 'evive' ), _x( 'Fri', 'placeholder', 'evive' ) ] ),
			'lines' => [ [ 'text' => _x( 'That leaves about {week - saved} hours: **{saved} hours back** every week.', 'placeholder', 'evive' ) ] ],
		],
	],
];
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'What does it mean for your team?', 'placeholder', 'evive' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html_x( 'Move the sliders and see it in your own numbers.', 'placeholder', 'evive' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:evive/calculator <?php echo wp_json_encode( [ 'config' => wp_json_encode( $evive_calc, JSON_UNESCAPED_UNICODE ), 'align' => 'wide', 'style' => [ 'spacing' => [ 'margin' => [ 'top' => 'var:preset|spacing|50' ] ] ] ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?> -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"accent","textColor":"accent-contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-contrast-color has-accent-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html_x( 'See it with your own numbers', 'placeholder', 'evive' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:evive/calculator --></div>
<!-- /wp:group -->

<?php
/**
 * evive #869: one step of the Activity card: icon (or the step number, from a CSS counter), title, line, time.
 *
 * @package evive
 * @var array $attributes
 */

defined( 'ABSPATH' ) || exit;

$evive_activity_icons = require dirname( __DIR__ ) . '/activity/icons.php';
$evive_as_icon  = (string) ( $attributes['icon'] ?? 'check' );
$evive_as_title = trim( (string) ( $attributes['title'] ?? '' ) );
$evive_as_text  = trim( (string) ( $attributes['text'] ?? '' ) );
$evive_as_time  = trim( (string) ( $attributes['time'] ?? '' ) );
if ( '' === $evive_as_title && '' === $evive_as_text ) {
	return;
}
$evive_as_svg = isset( $evive_activity_icons[ $evive_as_icon ] )
	? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $evive_activity_icons[ $evive_as_icon ] . '</svg>'
	: '';
?>
<li <?php echo get_block_wrapper_attributes( [ 'class' => 'evive-activity__step' . ( $evive_as_svg ? '' : ' is-number' ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<span class="evive-activity__icon" aria-hidden="true"><?php echo $evive_as_svg; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed list above. ?></span>
	<span class="evive-activity__body">
		<?php if ( '' !== $evive_as_title ) : ?><span class="evive-activity__title"><?php echo wp_kses( $evive_as_title, [ 'strong' => [], 'em' => [], 'br' => [] ] ); ?></span><?php endif; ?>
		<?php if ( '' !== $evive_as_text ) : ?><span class="evive-activity__text"><?php echo wp_kses( $evive_as_text, [ 'strong' => [], 'em' => [], 'br' => [] ] ); ?></span><?php endif; ?>
	</span>
	<?php if ( '' !== $evive_as_time ) : ?><span class="evive-activity__time"><?php echo esc_html( wp_strip_all_tags( $evive_as_time ) ); ?></span><?php endif; ?>
</li>

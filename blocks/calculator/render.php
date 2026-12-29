<?php
/**
 * evive #869: the Calculator. The sliders, labels and start values are rendered here, so the block has its full
 * size before view.js runs (no layout shift); view.js evaluates the setup and fills in the bars and sentences.
 * Without JavaScript visitors see the sliders and the note. Inner blocks (buttons, text) come below the outcome.
 *
 * @package evive
 * @var array  $attributes
 * @var string $content
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/config.php';
$evive_calc = evive_calculator_config( $attributes['config'] ?? '' );
if ( ! $evive_calc ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="evive-calc-empty">' . esc_html__( 'Calculator: the setup is empty or not valid JSON.', 'evive' ) . '</p>';
	}
	return;
}
$evive_calc_id   = wp_unique_id( 'evive-calc-' );
$evive_calc_bars = max( array_map( fn( $m ) => count( $m['bars'] ), $evive_calc['modes'] ) );
$evive_calc_dec  = function ( $step ) {
	$s = rtrim( rtrim( number_format( (float) $step, 6, '.', '' ), '0' ), '.' );
	return false === strpos( $s, '.' ) ? 0 : strlen( $s ) - strpos( $s, '.' ) - 1;
};
$evive_calc_attrs = get_block_wrapper_attributes( [
	'class'           => 'evive-calc',
	'data-evive-calc' => wp_json_encode( $evive_calc ),
] );
?>
<div <?php echo $evive_calc_attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- core escapes it. ?>>
	<div class="evive-calc__in">
		<?php foreach ( $evive_calc['inputs'] as $evive_calc_i => $evive_calc_in ) : $evive_calc_field = $evive_calc_id . '-' . $evive_calc_i; $evive_calc_d = $evive_calc_dec( $evive_calc_in['step'] ); ?>
		<label class="evive-calc__field" for="<?php echo esc_attr( $evive_calc_field ); ?>">
			<span class="evive-calc__label"><?php echo esc_html( $evive_calc_in['label'] ); ?>
				<output for="<?php echo esc_attr( $evive_calc_field ); ?>"><?php echo esc_html( $evive_calc_in['prefix'] . number_format_i18n( $evive_calc_in['value'], $evive_calc_d ) . $evive_calc_in['suffix'] ); ?></output></span>
			<input type="range" id="<?php echo esc_attr( $evive_calc_field ); ?>" name="<?php echo esc_attr( $evive_calc_in['name'] ); ?>" min="<?php echo esc_attr( $evive_calc_in['min'] ); ?>" max="<?php echo esc_attr( $evive_calc_in['max'] ); ?>" step="<?php echo esc_attr( $evive_calc_in['step'] ); ?>" value="<?php echo esc_attr( $evive_calc_in['value'] ); ?>" style="--evive-calc-p:<?php echo esc_attr( round( ( $evive_calc_in['value'] - $evive_calc_in['min'] ) / ( $evive_calc_in['max'] - $evive_calc_in['min'] ) * 100, 2 ) ); ?>%">
		</label>
		<?php endforeach; ?>
		<?php if ( '' !== $evive_calc['note'] ) : ?><p class="evive-calc__note"><?php echo esc_html( $evive_calc['note'] ); ?></p><?php endif; ?>
	</div>
	<div class="evive-calc__out">
		<?php if ( count( $evive_calc['modes'] ) > 1 ) : ?>
		<div class="evive-calc__switch" role="group" aria-label="<?php echo esc_attr_x( 'View', 'calculator mode switch', 'evive' ); ?>">
			<?php foreach ( $evive_calc['modes'] as $evive_calc_m => $evive_calc_mode ) : ?>
			<button type="button" aria-pressed="<?php echo 0 === $evive_calc_m ? 'true' : 'false'; ?>"><?php echo esc_html( $evive_calc_mode['label'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		<?php if ( $evive_calc_bars ) : ?>
		<div class="evive-calc__chart" aria-hidden="true">
			<div class="evive-calc__limit" hidden><span></span></div>
			<?php foreach ( $evive_calc['modes'][0]['bars'] ?: array_fill( 0, $evive_calc_bars, [ 'label' => '' ] ) as $evive_calc_bar ) : ?>
			<div class="evive-calc__col"><div class="evive-calc__bar"><b></b></div><span class="evive-calc__day"><?php echo esc_html( $evive_calc_bar['label'] ); ?></span></div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		<div class="evive-calc__result" aria-live="polite"></div>
		<?php if ( '' !== trim( $content ) ) : ?><div class="evive-calc__after"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks. ?></div><?php endif; ?>
	</div>
</div>

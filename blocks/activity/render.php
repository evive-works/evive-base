<?php
/**
 * evive #869: the Activity card. Head (live dot, heading, meta), the steps as an ordered list, and an optional
 * meter whose value follows the steps (meterValues: one number 0–100 per step, comma separated; the last one
 * is shown without JavaScript). view.js lights the steps up one by one; without it all steps are shown.
 *
 * @package evive
 * @var array  $attributes
 * @var string $content    The rendered steps.
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( $content ) ) {
	return;
}
$evive_ac_heading = trim( (string) ( $attributes['heading'] ?? '' ) );
$evive_ac_meta    = trim( (string) ( $attributes['meta'] ?? '' ) );
$evive_ac_label   = trim( (string) ( $attributes['meterLabel'] ?? '' ) );
$evive_ac_status  = trim( (string) ( $attributes['meterStatus'] ?? '' ) );
$evive_ac_values  = array_values( array_filter( array_map( 'trim', explode( ',', (string) ( $attributes['meterValues'] ?? '' ) ) ), 'is_numeric' ) );
$evive_ac_values  = array_map( fn( $v ) => max( 0, min( 100, (int) round( (float) $v ) ) ), $evive_ac_values );
$evive_ac_meter   = '' !== $evive_ac_label || $evive_ac_values;
$evive_ac_last    = $evive_ac_values ? end( $evive_ac_values ) : 0;
$evive_ac_attrs   = get_block_wrapper_attributes( [
	'class'               => 'evive-activity' . ( empty( $attributes['numbered'] ) ? '' : ' is-numbered' ),
	'data-evive-activity' => $evive_ac_values ? implode( ',', $evive_ac_values ) : '',
] );
?>
<div <?php echo $evive_ac_attrs; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( '' !== $evive_ac_heading || '' !== $evive_ac_meta ) : ?>
	<div class="evive-activity__head">
		<span class="evive-activity__live" aria-hidden="true"></span>
		<?php if ( '' !== $evive_ac_heading ) : ?><span class="evive-activity__heading"><?php echo esc_html( $evive_ac_heading ); ?></span><?php endif; ?>
		<?php if ( '' !== $evive_ac_meta ) : ?><span class="evive-activity__meta"><?php echo esc_html( $evive_ac_meta ); ?></span><?php endif; ?>
	</div>
	<?php endif; ?>
	<ol class="evive-activity__steps"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered steps. ?></ol>
	<?php if ( $evive_ac_meter ) : ?>
	<div class="evive-activity__meter">
		<?php if ( '' !== $evive_ac_label ) : ?><span class="evive-activity__meter-label"><?php echo esc_html( $evive_ac_label ); ?></span><?php endif; ?>
		<?php if ( '' !== $evive_ac_status ) : ?><span class="evive-activity__meter-status"><?php echo esc_html( $evive_ac_status ); ?></span><?php endif; ?>
		<?php if ( $evive_ac_values ) : ?>
		<span class="evive-activity__meter-value" data-evive-activity-pct><?php echo esc_html( $evive_ac_last . '%' ); ?></span>
		<span class="evive-activity__bar" aria-hidden="true"><span style="--evive-activity-v:<?php echo esc_attr( $evive_ac_last ); ?>%"></span></span>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>

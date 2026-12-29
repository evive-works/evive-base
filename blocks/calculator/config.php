<?php
/**
 * evive #869: the Calculator's setup (attribute "config", JSON), cleaned before it reaches the page.
 *
 * {
 *   "inputs": [ { "name": "people", "label": "Employees", "min": 5, "max": 1000, "step": 5, "value": 150, "prefix": "", "suffix": "" } ],
 *   "note":   "Shown under the sliders.",
 *   "vars":   { "total": "people * days" },                      helpers, evaluated in order
 *   "modes":  [ {                                                 one or more; a switch appears from two
 *       "label": "As it usually goes",
 *       "bars":  [ { "label": "Mon", "name": "Monday", "value": "min(people, total * 0.2)" } ],
 *       "limit": { "value": "desks", "label": "{desks} desks" },
 *       "lines": [ { "if": "maxvalue > limit", "text": "On {maxlabel}: **{maxvalue - limit}** short." } ]
 *   } ]
 * }
 *
 * Formulas: numbers, input and var names, + - * / %, ( ), comparisons, && || !, a ? b : c, and min, max, round(x, decimals),
 * floor, ceil, abs. In texts {formula} or {formula:decimals}; **bold**. In lines also maxvalue, minvalue, sum, avg, limit
 * (numbers) and {maxlabel}, {minlabel} (the name of the highest and lowest bar). Nothing is evaluated in PHP and no
 * JavaScript eval is used: view.js has its own small parser.
 *
 * @package evive
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'evive_calculator_config' ) ) {
	/**
	 * Decode and clean a Calculator setup. Returns null when there is nothing usable.
	 *
	 * @param string $raw JSON.
	 * @return array|null
	 */
	function evive_calculator_config( $raw ) {
		$c = json_decode( (string) $raw, true );
		if ( ! is_array( $c ) || empty( $c['inputs'] ) || ! is_array( $c['inputs'] ) ) {
			return null;
		}
		$text = fn( $v ) => is_scalar( $v ) ? trim( wp_strip_all_tags( (string) $v ) ) : '';
		$expr = function ( $v ) {
			$v = is_scalar( $v ) ? trim( (string) $v ) : '';
			return ( '' !== $v && strlen( $v ) <= 500 && preg_match( '/^[A-Za-z0-9_\s.+\-*\/%()<>=!&|?:,]+$/', $v ) ) ? $v : '';
		};
		$name  = fn( $v ) => ( is_string( $v ) && preg_match( '/^[A-Za-z_][A-Za-z0-9_]{0,30}$/', $v ) ) ? $v : '';
		$num   = fn( $v, $d ) => is_numeric( $v ) ? (float) $v : $d;
		$out   = [ 'inputs' => [], 'vars' => [], 'modes' => [], 'note' => $text( $c['note'] ?? '' ) ];

		foreach ( array_slice( $c['inputs'], 0, 6 ) as $in ) {
			if ( ! is_array( $in ) || ! $name( $in['name'] ?? '' ) ) {
				continue;
			}
			$min  = $num( $in['min'] ?? 0, 0 );
			$max  = max( $min + 1e-9, $num( $in['max'] ?? 100, 100 ) );
			$step = max( 1e-6, $num( $in['step'] ?? 1, 1 ) );
			$out['inputs'][] = [
				'name'   => $in['name'],
				'label'  => $text( $in['label'] ?? $in['name'] ),
				'min'    => $min,
				'max'    => $max,
				'step'   => $step,
				'value'  => max( $min, min( $max, $num( $in['value'] ?? $min, $min ) ) ),
				'prefix' => $text( $in['prefix'] ?? '' ),
				'suffix' => $text( $in['suffix'] ?? '' ),
			];
		}
		if ( ! $out['inputs'] ) {
			return null;
		}
		foreach ( ( is_array( $c['vars'] ?? null ) ? $c['vars'] : [] ) as $k => $v ) {
			if ( $name( $k ) && $expr( $v ) ) {
				$out['vars'][ $k ] = $expr( $v );
			}
		}
		foreach ( array_slice( is_array( $c['modes'] ?? null ) ? $c['modes'] : [], 0, 3 ) as $m ) {
			if ( ! is_array( $m ) ) {
				continue;
			}
			$mode = [ 'label' => $text( $m['label'] ?? '' ), 'bars' => [], 'limit' => null, 'lines' => [] ];
			foreach ( array_slice( is_array( $m['bars'] ?? null ) ? $m['bars'] : [], 0, 12 ) as $b ) {
				if ( is_array( $b ) && $expr( $b['value'] ?? '' ) ) {
					$label          = $text( $b['label'] ?? '' );
					$mode['bars'][] = [ 'label' => $label, 'name' => $text( $b['name'] ?? '' ) ?: $label, 'value' => $expr( $b['value'] ) ];
				}
			}
			if ( is_array( $m['limit'] ?? null ) && $expr( $m['limit']['value'] ?? '' ) ) {
				$mode['limit'] = [ 'value' => $expr( $m['limit']['value'] ), 'label' => $text( $m['limit']['label'] ?? '' ) ];
			}
			foreach ( array_slice( is_array( $m['lines'] ?? null ) ? $m['lines'] : [], 0, 6 ) as $l ) {
				if ( is_string( $l ) ) {
					$l = [ 'text' => $l ];
				}
				if ( is_array( $l ) && '' !== $text( $l['text'] ?? '' ) ) {
					$mode['lines'][] = [ 'if' => $expr( $l['if'] ?? '' ), 'text' => $text( $l['text'] ) ];
				}
			}
			$out['modes'][] = $mode;
		}
		if ( ! $out['modes'] ) {
			$out['modes'][] = [ 'label' => '', 'bars' => [], 'limit' => null, 'lines' => [] ];
		}
		return $out;
	}
}

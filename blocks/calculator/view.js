/* evive #869: the Calculator. Reads the setup from data-evive-calc (cleaned in config.php), evaluates the formulas
   with its own small parser (no eval, no Function), and fills in the bars, the limit line and the sentences
   whenever a slider moves or the mode switch is pressed. Numbers are formatted in the page language. */
( function () {
	'use strict';

	/* A tiny expression language: numbers, names, + - * / %, ( ), < <= > >= == !=, && || !, a ? b : c, and the
	   functions min, max, round(x, decimals), floor, ceil, abs. Booleans are 1 and 0. */
	var FN = {
		min: Math.min,
		max: Math.max,
		floor: Math.floor,
		ceil: Math.ceil,
		abs: Math.abs,
		round: function ( x, d ) {
			var f = Math.pow( 10, d || 0 );
			return Math.round( x * f ) / f;
		},
	};
	var cache = {};
	function tokenize( src ) {
		var re = /\s*(?:(\d+(?:\.\d+)?|\.\d+)|([A-Za-z_][A-Za-z0-9_]*)|(<=|>=|==|!=|&&|\|\||[-+*\/%()<>!?:,]))/y;
		var out = [];
		var m;
		re.lastIndex = 0;
		while ( re.lastIndex < src.length ) {
			var at = re.lastIndex;
			m = re.exec( src );
			if ( ! m ) {
				if ( /^\s*$/.test( src.slice( at ) ) ) {
					break;
				}
				throw new Error( 'bad formula: ' + src );
			}
			out.push( m[ 1 ] !== undefined ? { n: parseFloat( m[ 1 ] ) } : m[ 2 ] !== undefined ? { id: m[ 2 ] } : { op: m[ 3 ] } );
		}
		return out;
	}
	function compile( src ) {
		if ( cache[ src ] ) {
			return cache[ src ];
		}
		var t = tokenize( src );
		var i = 0;
		var peek = function ( op ) {
			return t[ i ] && t[ i ].op === op;
		};
		var take = function ( op ) {
			if ( ! peek( op ) ) {
				throw new Error( 'expected ' + op + ' in ' + src );
			}
			i++;
		};
		function primary() {
			var tok = t[ i++ ];
			if ( ! tok ) {
				throw new Error( 'unexpected end of ' + src );
			}
			if ( tok.n !== undefined ) {
				return function () {
					return tok.n;
				};
			}
			if ( tok.op === '(' ) {
				var e = ternary();
				take( ')' );
				return e;
			}
			if ( tok.op === '-' || tok.op === '!' || tok.op === '+' ) {
				var u = primary();
				return tok.op === '-' ? function ( s ) { return -u( s ); } : tok.op === '!' ? function ( s ) { return u( s ) ? 0 : 1; } : u;
			}
			if ( tok.id !== undefined ) {
				if ( peek( '(' ) ) {
					var fn = FN[ tok.id ];
					if ( ! fn ) {
						throw new Error( 'unknown function ' + tok.id );
					}
					take( '(' );
					var args = [];
					if ( ! peek( ')' ) ) {
						do {
							args.push( ternary() );
						} while ( peek( ',' ) && ++i );
					}
					take( ')' );
					return function ( s ) {
						return fn.apply( null, args.map( function ( a ) { return a( s ); } ) );
					};
				}
				return function ( s ) {
					var v = s[ tok.id ];
					return typeof v === 'number' ? v : 0;
				};
			}
			throw new Error( 'unexpected ' + ( tok.op || tok.id ) + ' in ' + src );
		}
		function binary( next, ops ) {
			return function () {
				var left = next();
				while ( t[ i ] && ops[ t[ i ].op ] ) {
					var f = ops[ t[ i++ ].op ];
					left = ( function ( l, r, op ) {
						return function ( s ) {
							return op( l( s ), r( s ) );
						};
					} )( left, next(), f );
				}
				return left;
			};
		}
		var mul = binary( primary, { '*': function ( a, b ) { return a * b; }, '/': function ( a, b ) { return b ? a / b : 0; }, '%': function ( a, b ) { return b ? a % b : 0; } } );
		var add = binary( mul, { '+': function ( a, b ) { return a + b; }, '-': function ( a, b ) { return a - b; } } );
		var cmp = binary( add, { '<': function ( a, b ) { return a < b ? 1 : 0; }, '<=': function ( a, b ) { return a <= b ? 1 : 0; }, '>': function ( a, b ) { return a > b ? 1 : 0; }, '>=': function ( a, b ) { return a >= b ? 1 : 0; } } );
		var eq = binary( cmp, { '==': function ( a, b ) { return a === b ? 1 : 0; }, '!=': function ( a, b ) { return a !== b ? 1 : 0; } } );
		var and = binary( eq, { '&&': function ( a, b ) { return a && b ? 1 : 0; } } );
		var or = binary( and, { '||': function ( a, b ) { return a || b ? 1 : 0; } } );
		function ternary() {
			var c = or();
			if ( peek( '?' ) ) {
				i++;
				var a = ternary();
				take( ':' );
				var b = ternary();
				return function ( s ) {
					return c( s ) ? a( s ) : b( s );
				};
			}
			return c;
		}
		var fnc = ternary();
		if ( i < t.length ) {
			throw new Error( 'unexpected ' + ( t[ i ].op || t[ i ].id || t[ i ].n ) + ' in ' + src );
		}
		cache[ src ] = fnc;
		return fnc;
	}
	function evaluate( src, scope ) {
		try {
			var v = compile( src )( scope );
			return isFinite( v ) ? v : 0;
		} catch ( e ) {
			if ( window.console ) {
				window.console.warn( 'evive calculator:', e.message );
			}
			return 0;
		}
	}

	var lang = document.documentElement.lang || undefined;
	function fmt( v, d ) {
		try {
			return new Intl.NumberFormat( lang, { maximumFractionDigits: d, minimumFractionDigits: d } ).format( v );
		} catch ( e ) {
			return String( Math.round( v ) );
		}
	}
	function decimals( step ) {
		var s = String( step );
		return s.indexOf( '.' ) < 0 ? 0 : s.length - s.indexOf( '.' ) - 1;
	}
	function esc( s ) {
		return String( s ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}
	/* "{formula}" or "{formula:decimals}" → formatted number; {maxlabel}/{minlabel} → names; **x** → <strong>. */
	function template( text, scope, names ) {
		var html = esc( text ).replace( /\{([^{}]+)\}/g, function ( all, inner ) {
			inner = inner.replace( /&lt;/g, '<' ).replace( /&gt;/g, '>' ).replace( /&amp;/g, '&' );
			var key = inner.trim();
			if ( Object.prototype.hasOwnProperty.call( names, key ) ) {
				return esc( names[ key ] );
			}
			var m = inner.match( /^(.*?):(\d)\s*$/ );
			return esc( fmt( evaluate( m ? m[ 1 ] : inner, scope ), m ? +m[ 2 ] : 0 ) );
		} );
		return html.replace( /\*\*(.+?)\*\*/g, '<strong>$1</strong>' );
	}

	document.querySelectorAll( '[data-evive-calc]' ).forEach( function ( root ) {
		var cfg;
		try {
			cfg = JSON.parse( root.getAttribute( 'data-evive-calc' ) );
		} catch ( e ) {
			return;
		}
		var inputs = root.querySelectorAll( '.evive-calc__in input[type=range]' );
		var cols = root.querySelectorAll( '.evive-calc__col' );
		var limitEl = root.querySelector( '.evive-calc__limit' );
		var result = root.querySelector( '.evive-calc__result' );
		var buttons = root.querySelectorAll( '.evive-calc__switch button' );
		var mode = 0;

		function scopeNow() {
			var s = {};
			cfg.inputs.forEach( function ( def, k ) {
				s[ def.name ] = inputs[ k ] ? parseFloat( inputs[ k ].value ) : def.value;
			} );
			Object.keys( cfg.vars || {} ).forEach( function ( k ) {
				s[ k ] = evaluate( cfg.vars[ k ], s );
			} );
			return s;
		}
		function run() {
			cfg.inputs.forEach( function ( def, k ) {
				var el = inputs[ k ];
				if ( ! el ) {
					return;
				}
				el.style.setProperty( '--evive-calc-p', ( ( el.value - def.min ) / ( def.max - def.min ) ) * 100 + '%' );
				var out = root.querySelector( 'output[for="' + el.id + '"]' );
				if ( out ) {
					out.textContent = ( def.prefix || '' ) + fmt( parseFloat( el.value ), decimals( def.step ) ) + ( def.suffix || '' );
				}
			} );
			var s = scopeNow();
			var m = cfg.modes[ mode ] || cfg.modes[ 0 ];
			var values = m.bars.map( function ( b ) {
				return evaluate( b.value, s );
			} );
			var limit = m.limit ? evaluate( m.limit.value, s ) : null;
			/* One scale for every mode, so switching shows the difference. */
			var top = 0;
			cfg.modes.forEach( function ( mm ) {
				mm.bars.forEach( function ( b ) {
					top = Math.max( top, evaluate( b.value, s ) );
				} );
				if ( mm.limit ) {
					top = Math.max( top, evaluate( mm.limit.value, s ) );
				}
			} );
			top = top * 1.18 || 1;
			cols.forEach( function ( col, k ) {
				var v = values[ k ];
				var bar = col.querySelector( '.evive-calc__bar' );
				col.hidden = v === undefined;
				if ( v === undefined ) {
					return;
				}
				bar.style.setProperty( '--evive-calc-h', ( Math.max( 0, v ) / top ) * 100 + '%' );
				bar.querySelector( 'b' ).textContent = fmt( v, 0 );
				col.querySelector( '.evive-calc__day' ).textContent = m.bars[ k ].label;
				col.classList.toggle( 'is-over', limit !== null && Math.round( v ) > Math.round( limit ) );
			} );
			if ( limitEl ) {
				limitEl.hidden = limit === null;
				if ( limit !== null ) {
					limitEl.style.setProperty( '--evive-calc-limit', ( limit / top ) * 100 + '%' );
					limitEl.querySelector( 'span' ).innerHTML = template( m.limit.label || '{limit}', Object.assign( {}, s, { limit: limit } ), {} );
				}
			}
			var maxv = values.length ? Math.max.apply( null, values ) : 0;
			var minv = values.length ? Math.min.apply( null, values ) : 0;
			var sum = values.reduce( function ( a, b ) {
				return a + b;
			}, 0 );
			var ls = Object.assign( {}, s, { maxvalue: maxv, minvalue: minv, sum: sum, avg: values.length ? sum / values.length : 0, limit: limit === null ? 0 : limit } );
			var names = {
				maxlabel: values.length ? m.bars[ values.indexOf( maxv ) ].name : '',
				minlabel: values.length ? m.bars[ values.indexOf( minv ) ].name : '',
			};
			result.innerHTML = m.lines
				.filter( function ( l ) {
					return ! l.if || evaluate( l.if, ls );
				} )
				.map( function ( l ) {
					return '<p>' + template( l.text, ls, names ) + '</p>';
				} )
				.join( '' );
		}
		inputs.forEach( function ( el ) {
			el.addEventListener( 'input', run );
		} );
		buttons.forEach( function ( b, k ) {
			b.addEventListener( 'click', function () {
				mode = k;
				buttons.forEach( function ( x, j ) {
					x.setAttribute( 'aria-pressed', String( j === k ) );
				} );
				run();
			} );
		} );
		root.classList.add( 'is-ready' );
		run();
	} );
} )();

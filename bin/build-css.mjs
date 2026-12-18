#!/usr/bin/env node
// evive #743: minified copies of the theme's stylesheets (x.css -> x.min.css next to it), for assets/css/ and
// blocks/*/. No dependencies. The .css files are the source; the .min.css files are committed, because the
// release zip is a plain `git archive`. Run it after every CSS change and commit both files.
//   node bin/build-css.mjs             write the .min.css files
//   node bin/build-css.mjs --check     only check that they are up to date (exit 1 when not)
//   node bin/build-css.mjs --check <theme folder>     the same for another copy of the theme
// It only removes comments and whitespace (never merges or reorders rules), and keeps one rule per line so
// that two branches with CSS changes still merge.
import { existsSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { dirname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';

export function minify( css ) {
	// Strings and url(...) are kept as they are; everything else between them is squeezed.
	const keep = [];
	const squeezed = css
		.replace( /\/\*[\s\S]*?\*\/|"(?:\\[\s\S]|[^"\\])*"|'(?:\\[\s\S]|[^'\\])*'|url\(\s*[^"'\s)][^)]*\)/gi, ( m ) =>
			m.startsWith( '/*' ) ? ' ' : `\u0001${ keep.push( m ) - 1 }\u0002`
		)
		.replace( /\s+/g, ' ' )
		.replace( / ?([{};,>]) ?/g, '$1' )
		.replace( /: /g, ':' )
		.replace( / !important/g, '!important' )
		.replace( /;+}/g, '}' )
		.replace( /}(?!}|$)/g, '}\n' )
		.trim();
	return squeezed.replace( /\u0001(\d+)\u0002/g, ( m, i ) => keep[ i ] ) + '\n';
}

const args = process.argv.slice( 2 );
const check = args.includes( '--check' );
const root = args.find( ( a ) => ! a.startsWith( '--' ) ) || join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const folders = [ 'assets/css', ...readdirSync( join( root, 'blocks' ) ).map( ( b ) => `blocks/${ b }` ) ];
let stale = 0;
for ( const folder of folders ) {
	for ( const file of readdirSync( join( root, folder ) ) ) {
		if ( ! file.endsWith( '.css' ) || file.endsWith( '.min.css' ) ) {
			continue;
		}
		const source = join( root, folder, file );
		const target = source.replace( /\.css$/, '.min.css' );
		const css = readFileSync( source, 'utf8' );
		const min = minify( css );
		const name = relative( root, target );
		if ( existsSync( target ) && readFileSync( target, 'utf8' ) === min ) {
			console.log( `ok      ${ name }` );
		} else if ( check ) {
			stale++;
			console.error( `STALE   ${ name }: run node bin/build-css.mjs and commit it` );
		} else {
			writeFileSync( target, min );
			console.log( `written ${ name } (${ css.length } -> ${ min.length } characters)` );
		}
	}
}
process.exit( stale ? 1 : 0 );

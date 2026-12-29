/* evive #869: Calculator in the editor. Plain script without a build step; strings from PHP (window.eviveCalculator).
   The setup is JSON in the sidebar (see blocks/calculator/config.php for the format); the canvas shows a summary
   of it and the inner blocks (buttons or text below the outcome). The real calculator runs on the front end. */
( function ( wp ) {
	const el = wp.element.createElement;
	const { InnerBlocks, InspectorControls, useBlockProps, useInnerBlocksProps } = wp.blockEditor;
	const { PanelBody, TextareaControl } = wp.components;
	const s = Object.assign(
		{
			title: 'Calculator',
			setup: 'Setup (JSON)',
			help: 'Inputs, formulas and texts. The format is described in docs/patterns.md (Calculator).',
			invalid: 'Not valid JSON: the calculator is not shown until this is fixed.',
			inputs: 'Sliders',
			modes: 'Views',
			bars: 'bars',
			lines: 'sentences',
			preview: 'The calculator works on the front end (preview the page).',
			after: 'Below the outcome: buttons or text.',
		},
		window.eviveCalculator || {}
	);

	wp.blocks.registerBlockType( 'evive/calculator', {
		edit: function Edit( { attributes, setAttributes } ) {
			let cfg = null;
			let error = false;
			try {
				cfg = attributes.config ? JSON.parse( attributes.config ) : null;
			} catch ( e ) {
				error = true;
			}
			const blockProps = useBlockProps( { className: 'evive-calc-editor' } );
			const inner = useInnerBlocksProps( { className: 'evive-calc-editor__after' }, { template: [ [ 'core/buttons', {}, [ [ 'core/button' ] ] ] ] } );
			const summary = cfg && Array.isArray( cfg.inputs )
				? el(
						'div',
						null,
						el( 'strong', null, s.inputs + ': ' ),
						cfg.inputs.map( ( i ) => i.label || i.name ).join( ', ' ),
						el(
							'ul',
							null,
							( cfg.modes || [] ).map( ( m, k ) =>
								el( 'li', { key: k }, ( m.label || s.modes + ' ' + ( k + 1 ) ) + ': ' + ( m.bars || [] ).length + ' ' + s.bars + ', ' + ( m.lines || [] ).length + ' ' + s.lines )
							)
						)
				  )
				: null;
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: s.title },
						el( TextareaControl, {
							label: s.setup,
							help: error ? s.invalid : s.help,
							value: attributes.config,
							rows: 18,
							style: { fontFamily: 'monospace', fontSize: '12px' },
							onChange: ( v ) => setAttributes( { config: v } ),
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ className: 'evive-calc-editor__summary' },
						el( 'p', { style: { margin: 0, fontWeight: 600 } }, s.title ),
						error ? el( 'p', { className: 'evive-calc-editor__error' }, s.invalid ) : summary,
						el( 'p', { style: { margin: '8px 0 0', opacity: 0.75 } }, s.preview ),
						el( 'p', { style: { margin: '4px 0 0', opacity: 0.75 } }, s.after )
					),
					el( 'div', inner )
				)
			);
		},
		save: () => el( InnerBlocks.Content ),
	} );
} )( window.wp );

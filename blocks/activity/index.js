/* evive #869: Activity card in the editor (evive/activity and evive/activity-step). Plain script without a build
   step: the strings and the icon names come from PHP (window.eviveActivity, text domain evive), see functions.php.
   Both blocks are rendered in PHP (render.php); the card saves only its steps, the steps save nothing but their
   attributes. In the editor every step is shown and edited in place; the icon is chosen in the sidebar. */
( function ( wp ) {
	const el = wp.element.createElement;
	const { InnerBlocks, InspectorControls, RichText, useBlockProps, useInnerBlocksProps } = wp.blockEditor;
	const { PanelBody, SelectControl, TextControl, ToggleControl } = wp.components;
	const s = Object.assign(
		{
			card: 'Activity card',
			heading: 'Heading',
			meta: 'Small text on the right',
			numbered: 'Numbers instead of icons',
			meter: 'Meter',
			meterLabel: 'Meter label',
			meterStatus: 'Status next to the label',
			meterValues: 'Meter value per step (0–100, comma separated)',
			meterHelp: 'One number per step; the meter moves along as the steps light up. Empty: no bar.',
			step: 'Step',
			icon: 'Icon',
			number: 'Step number',
			title: 'What happens',
			text: 'One line of detail',
			time: 'Time',
			icons: {},
			placeholderSteps: [],
		},
		window.eviveActivity || {}
	);
	const field = ( props, attr, tag, cls, placeholder ) =>
		el( RichText, {
			tagName: tag,
			className: cls + ' evive-activity-editor__field',
			value: props.attributes[ attr ],
			allowedFormats: attr === 'time' ? [] : [ 'core/bold', 'core/italic' ],
			placeholder,
			'aria-label': placeholder,
			onChange: ( v ) => props.setAttributes( { [ attr ]: v } ),
		} );

	wp.blocks.registerBlockType( 'evive/activity', {
		edit: function Edit( props ) {
			const a = props.attributes;
			const set = props.setAttributes;
			const blockProps = useBlockProps( { className: 'evive-activity evive-activity-editor' + ( a.numbered ? ' is-numbered' : '' ) } );
			const inner = useInnerBlocksProps(
				{ className: 'evive-activity__steps' },
				{
					allowedBlocks: [ 'evive/activity-step' ],
					template: s.placeholderSteps.length ? s.placeholderSteps.map( ( st ) => [ 'evive/activity-step', st ] ) : [ [ 'evive/activity-step' ], [ 'evive/activity-step' ], [ 'evive/activity-step' ] ],
					renderAppender: InnerBlocks.ButtonBlockAppender,
				}
			);
			const text = ( attr, label, help ) =>
				el( TextControl, { label, help, value: a[ attr ], onChange: ( v ) => set( { [ attr ]: v } ), __next40pxDefaultSize: true, __nextHasNoMarginBottom: true } );
			const gap = () => el( 'div', { style: { height: '16px' } } );
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el( PanelBody, { title: s.card }, text( 'heading', s.heading ), gap(), text( 'meta', s.meta ), gap(),
						el( ToggleControl, { label: s.numbered, checked: !! a.numbered, onChange: ( v ) => set( { numbered: v } ), __nextHasNoMarginBottom: true } ) ),
					el( PanelBody, { title: s.meter, initialOpen: false }, text( 'meterLabel', s.meterLabel ), gap(), text( 'meterStatus', s.meterStatus ), gap(), text( 'meterValues', s.meterValues, s.meterHelp ) )
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ className: 'evive-activity__head' },
						el( 'span', { className: 'evive-activity__live', 'aria-hidden': 'true' } ),
						el( RichText, { tagName: 'span', className: 'evive-activity__heading', value: a.heading, allowedFormats: [], placeholder: s.heading, onChange: ( v ) => set( { heading: v } ) } ),
						el( RichText, { tagName: 'span', className: 'evive-activity__meta', value: a.meta, allowedFormats: [], placeholder: s.meta, onChange: ( v ) => set( { meta: v } ) } )
					),
					el( 'div', inner ),
					a.meterLabel || a.meterValues
						? el(
								'div',
								{ className: 'evive-activity__meter' },
								el( 'span', { className: 'evive-activity__meter-label' }, a.meterLabel ),
								el( 'span', { className: 'evive-activity__meter-status' }, a.meterStatus ),
								el( 'span', { className: 'evive-activity__meter-value' }, ( String( a.meterValues ).split( ',' ).pop() || '' ).trim() + '%' ),
								el( 'span', { className: 'evive-activity__bar' }, el( 'span', { style: { '--evive-activity-v': ( String( a.meterValues ).split( ',' ).pop() || '0' ).trim() + '%' } } ) )
						  )
						: null
				)
			);
		},
		save: () => el( InnerBlocks.Content ),
	} );

	wp.blocks.registerBlockType( 'evive/activity-step', {
		edit: function Edit( props ) {
			const a = props.attributes;
			const blockProps = useBlockProps( { className: 'evive-activity__step' + ( a.icon === 'number' ? ' is-number' : '' ) } );
			const options = [ { value: 'number', label: s.number } ].concat( Object.keys( s.icons ).map( ( i ) => ( { value: i, label: i } ) ) );
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el( PanelBody, { title: s.step }, el( SelectControl, { label: s.icon, value: a.icon, options, onChange: ( v ) => props.setAttributes( { icon: v } ), __next40pxDefaultSize: true, __nextHasNoMarginBottom: true } ) )
				),
				el(
					'div',
					blockProps,
					el( 'span', { className: 'evive-activity__icon', 'aria-hidden': 'true' }, s.icons[ a.icon ] ? el( 'svg', { viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: 2, strokeLinecap: 'round', strokeLinejoin: 'round', dangerouslySetInnerHTML: { __html: s.icons[ a.icon ] } } ) : null ),
					el( 'span', { className: 'evive-activity__body' }, field( props, 'title', 'span', 'evive-activity__title', s.title ), field( props, 'text', 'span', 'evive-activity__text', s.text ) ),
					field( props, 'time', 'span', 'evive-activity__time', s.time )
				)
			);
		},
		save: () => null,
	} );
} )( window.wp );

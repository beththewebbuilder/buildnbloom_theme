/**
 * The "Project details" and "Client" panels in the sidebar when editing a project. Plain JavaScript,
 * so there is no build step.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var ui = wp.components;
	var Panel = wp.editor.PluginDocumentSettingPanel;
	var Stack = ui.__experimentalVStack || 'div';

	// A photo or logo: a preview with buttons to choose, replace or remove it
	function ImageField( props ) {
		var image = wp.data.useSelect( function ( select ) {
			return props.value ? select( 'core' ).getEntityRecord( 'postType', 'attachment', props.value ) : null;
		}, [ props.value ] );

		return el(
			ui.BaseControl,
			{ id: props.id, label: props.label, help: props.help, __nextHasNoMarginBottom: true },
			image && el( 'img', { src: image.source_url, alt: '', style: { display: 'block', maxWidth: '100%', maxHeight: '120px', marginBottom: '8px', padding: '8px', boxSizing: 'border-box', background: '#777' } } ),
			el(
				'div',
				{ style: { display: 'flex', gap: '8px' } },
				el( wp.blockEditor.MediaUploadCheck, null, el( wp.blockEditor.MediaUpload, {
					allowedTypes: [ 'image' ],
					value: props.value,
					onSelect: function ( chosen ) {
						props.onChange( chosen.id );
					},
					render: function ( media ) {
						return el( ui.Button, { id: props.id, variant: 'secondary', onClick: media.open, __next40pxDefaultSize: true }, props.value ? __( 'Replace', 'apex-projects' ) : __( 'Choose', 'apex-projects' ) );
					},
				} ) ),
				!! props.value && el( ui.Button, { variant: 'tertiary', isDestructive: true, onClick: function () { props.onChange( 0 ); }, __next40pxDefaultSize: true }, __( 'Remove', 'apex-projects' ) )
			)
		);
	}

	function ProjectDetails() {
		var entity = wp.coreData.useEntityProp( 'postType', 'apex_project', 'meta' );
		var meta = entity[ 0 ];
		if ( ! meta ) {
			return null;
		}

		function set( key ) {
			return function ( value ) {
				var change = {};
				change[ key ] = value;
				entity[ 1 ]( Object.assign( {}, meta, change ) );
			};
		}

		function text( key, label, help, type ) {
			return el( ui.TextControl, {
				label: label,
				help: help,
				type: type || 'text',
				value: meta[ key ] || '',
				onChange: set( key ),
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
			} );
		}

		return el(
			wp.element.Fragment,
			null,
			el(
				Panel,
				{ name: 'apex-project-details', title: __( 'Project details', 'apex-projects' ) },
				el(
					Stack,
					{ spacing: 4 },
					text( 'apex_project_line', __( 'One-line description', 'apex-projects' ), __( 'Shown on the project\'s tile, e.g. "Challenger 2 documentary".', 'apex-projects' ) ),
					text( 'apex_project_result', __( 'Result (optional)', 'apex-projects' ), __( 'Shown as a red label on the project\'s tile, e.g. "150,000+ views".', 'apex-projects' ) ),
					text( 'apex_project_film', __( 'Main film link (optional)', 'apex-projects' ), __( 'YouTube or Vimeo. With a film, the page opens with it. Without one, it opens with a full-width photo.', 'apex-projects' ), 'url' ),
					!! meta.apex_project_film && text( 'apex_project_film_title', __( 'Main film title', 'apex-projects' ) ),
					el( ImageField, {
						id: 'apex-header-photo',
						label: __( 'Header photo or film cover (optional)', 'apex-projects' ),
						help: __( 'For the top of the page. Uses the main photo if empty.', 'apex-projects' ),
						value: meta.apex_project_header_photo,
						onChange: set( 'apex_project_header_photo' ),
					} )
				)
			),
			el(
				Panel,
				{ name: 'apex-project-client', title: __( 'Client', 'apex-projects' ) },
				el(
					Stack,
					{ spacing: 4 },
					el( ImageField, {
						id: 'apex-client-logo',
						label: __( 'Logo (optional)', 'apex-projects' ),
						help: __( 'Best as a PNG with a transparent background, cropped close to the logo.', 'apex-projects' ),
						value: meta.apex_project_logo,
						onChange: set( 'apex_project_logo' ),
					} ),
					!! meta.apex_project_logo && el( ui.SelectControl, {
						label: __( 'Show the logo', 'apex-projects' ),
						help: __( 'Project pages are black, so a dark logo needs one of the other options.', 'apex-projects' ),
						value: meta.apex_project_logo_style || '',
						options: [
							{ value: '', label: __( 'As it is', 'apex-projects' ) },
							{ value: 'white', label: __( 'All white (transparent logos)', 'apex-projects' ) },
							{ value: 'panel', label: __( 'On a white background', 'apex-projects' ) },
						],
						onChange: set( 'apex_project_logo_style' ),
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
					} ),
					text( 'apex_project_website', __( 'Website (optional)', 'apex-projects' ), __( 'The full address, e.g. https://www.example.com. The logo links to it too.', 'apex-projects' ), 'url' )
				)
			)
		);
	}

	wp.plugins.registerPlugin( 'apex-project-details', { render: ProjectDetails } );
} )( window.wp );

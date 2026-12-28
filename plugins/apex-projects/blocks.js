/**
 * The Project header and Film blocks in the editor. How they look on the site is in blocks.php.
 * Plain JavaScript, so there is no build step.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var editor = wp.blockEditor;
	var ui = wp.components;

	wp.blocks.registerBlockType( 'apex-projects/header', {
		edit: function () {
			return el(
				'div',
				editor.useBlockProps(),
				el( ui.Placeholder, {
					icon: 'cover-image',
					label: __( 'Project header', 'apex-projects' ),
					instructions: __( 'Shows each project\'s name, photo or film, logo and links, from the Project details panel.', 'apex-projects' ),
				} )
			);
		},
		save: function () {
			return null;
		},
	} );

	wp.blocks.registerBlockType( 'apex-projects/film', {
		edit: function ( props ) {
			var film = props.attributes;

			function field( key, label, help ) {
				return el( ui.TextControl, {
					label: label,
					help: help,
					value: film[ key ],
					type: key === 'url' ? 'url' : 'text',
					onChange: function ( value ) {
						var change = {};
						change[ key ] = value;
						props.setAttributes( change );
					},
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} );
			}

			var cover = el( editor.MediaUploadCheck, null, el( editor.MediaUpload, {
				allowedTypes: [ 'image' ],
				value: film.imageId,
				onSelect: function ( image ) {
					props.setAttributes( { imageId: image.id } );
				},
				render: function ( media ) {
					return el( ui.Button, { variant: 'secondary', onClick: media.open, __next40pxDefaultSize: true }, film.imageId ? __( 'Replace cover photo', 'apex-projects' ) : __( 'Choose cover photo', 'apex-projects' ) );
				},
			} ) );

			var fields = [
				field( 'url', __( 'YouTube or Vimeo link', 'apex-projects' ) ),
				field( 'title', __( 'Title', 'apex-projects' ) ),
				field( 'caption', __( 'Caption (optional)', 'apex-projects' ) ),
				cover,
			];

			// The fields show in the page until there's a link, then in the sidebar
			return el(
				'div',
				editor.useBlockProps(),
				film.url && el( editor.InspectorControls, null, el.apply( null, [ ui.PanelBody, { title: __( 'Film', 'apex-projects' ) } ].concat( fields ) ) ),
				film.url && ! ( props.isSelected && ! film.imageId )
					? el( ui.Disabled, null, el( wp.serverSideRender, { block: 'apex-projects/film', attributes: film } ) )
					: el.apply( null, [ ui.Placeholder, { icon: 'format-video', label: __( 'Film', 'apex-projects' ), isColumnLayout: true } ].concat( fields ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );

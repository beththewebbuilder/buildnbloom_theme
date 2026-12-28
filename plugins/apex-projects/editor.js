/**
 * The "Project details" panel in the sidebar when editing a project: its one-line description
 * and result. Plain JavaScript, so there is no build step.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	function ProjectDetails() {
		var entity = wp.coreData.useEntityProp( 'postType', 'apex_project', 'meta' );
		var meta = entity[ 0 ];
		var setMeta = entity[ 1 ];
		if ( ! meta ) {
			return null;
		}

		function field( key, label, help ) {
			return el( wp.components.TextControl, {
				label: label,
				help: help,
				value: meta[ key ] || '',
				onChange: function ( value ) {
					var change = {};
					change[ key ] = value;
					setMeta( Object.assign( {}, meta, change ) );
				},
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
			} );
		}

		return el(
			wp.editor.PluginDocumentSettingPanel,
			{ name: 'apex-project-details', title: __( 'Project details', 'apex-projects' ) },
			el(
				wp.components.__experimentalVStack || 'div',
				{ spacing: 4 },
				field( 'apex_project_line', __( 'One-line description', 'apex-projects' ), __( 'Shown under the name, e.g. "Challenger 2 documentary".', 'apex-projects' ) ),
				field( 'apex_project_result', __( 'Result (optional)', 'apex-projects' ), __( 'Shown as a red label, e.g. "150,000+ views".', 'apex-projects' ) )
			)
		);
	}

	wp.plugins.registerPlugin( 'apex-project-details', { render: ProjectDetails } );
} )( window.wp );

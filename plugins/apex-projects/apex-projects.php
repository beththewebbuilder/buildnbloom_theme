<?php
/**
 * Plugin Name:       Apex Projects
 * Description:       Apex Media's projects (case studies): adds Projects to the admin menu, with project types, a description, result, main film, client logo and website for each. The Apex Media theme shows them on the Portfolio page and on their own pages.
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Version:           0.2.0
 * Author:            Bethany Luffman
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       apex-projects
 *
 * @package apex-projects
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/blocks.php';

// WordPress also passes the field's name, which sanitize_url() would take for a list of allowed protocols
function apex_projects_sanitize_link( $link ) {
	return sanitize_url( $link, array( 'http', 'https' ) );
}

// Projects live at /portfolio/project-name/. The Portfolio page itself is an ordinary page.
function apex_projects_register() {
	register_post_type(
		'apex_project',
		array(
			'labels'       => array(
				'name'                  => __( 'Projects', 'apex-projects' ),
				'singular_name'         => __( 'Project', 'apex-projects' ),
				'add_new'               => __( 'Add New', 'apex-projects' ),
				'add_new_item'          => __( 'Add new project', 'apex-projects' ),
				'edit_item'             => __( 'Edit project', 'apex-projects' ),
				'view_item'             => __( 'View project', 'apex-projects' ),
				'all_items'             => __( 'All projects', 'apex-projects' ),
				'search_items'          => __( 'Search projects', 'apex-projects' ),
				'not_found'             => __( 'No projects yet.', 'apex-projects' ),
				'featured_image'        => __( 'Main photo', 'apex-projects' ),
				'set_featured_image'    => __( 'Set main photo', 'apex-projects' ),
				'remove_featured_image' => __( 'Remove main photo', 'apex-projects' ),
				'use_featured_image'    => __( 'Use as main photo', 'apex-projects' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'portfolio', 'with_front' => false ),
			'menu_icon'    => 'dashicons-format-video',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions' ),
		)
	);

	// Hierarchical so types are ticked from a list rather than typed in
	register_taxonomy(
		'apex_project_type',
		'apex_project',
		array(
			'labels'            => array(
				'name'          => __( 'Project types', 'apex-projects' ),
				'singular_name' => __( 'Project type', 'apex-projects' ),
				'add_new_item'  => __( 'Add new project type', 'apex-projects' ),
				'edit_item'     => __( 'Edit project type', 'apex-projects' ),
				'no_terms'      => __( 'No project types', 'apex-projects' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'project-type', 'with_front' => false ),
		)
	);

	// Edited in the "Project details" and "Client" panels (editor.js) and shown by blocks.php and the theme
	$fields = array(
		'apex_project_line'         => 'sanitize_text_field',
		'apex_project_result'       => 'sanitize_text_field',
		'apex_project_film'         => 'apex_projects_sanitize_link',
		'apex_project_film_title'   => 'sanitize_text_field',
		'apex_project_header_photo' => 'absint',
		'apex_project_logo'         => 'absint',
		'apex_project_logo_style'   => 'sanitize_key',
		'apex_project_website'      => 'apex_projects_sanitize_link',
	);
	foreach ( $fields as $key => $sanitize ) {
		$is_image = 'absint' === $sanitize;
		register_post_meta(
			'apex_project',
			$key,
			array(
				'type'              => $is_image ? 'integer' : 'string',
				'single'            => true,
				'default'           => $is_image ? 0 : '',
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'apex_projects_register' );

/**
 * Project types don't have pages of their own: their links go to the Portfolio page with that
 * type's filter chosen, e.g. /portfolio/?type=film (read by the theme's assets/js/projects.js).
 *
 * @param string  $url      The type's address.
 * @param WP_Term $term     The project type.
 * @param string  $taxonomy The taxonomy it belongs to.
 * @return string
 */
function apex_projects_type_link( $url, $term, $taxonomy ) {
	if ( 'apex_project_type' !== $taxonomy ) {
		return $url;
	}
	return add_query_arg( 'type', $term->slug, home_url( '/portfolio/' ) );
}
add_filter( 'term_link', 'apex_projects_type_link', 10, 3 );

// WordPress still answers at /project-type/film/, so send visitors on to the Portfolio page
function apex_projects_redirect_types() {
	if ( is_tax( 'apex_project_type' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			wp_safe_redirect( get_term_link( $term ) );
			exit;
		}
	}
}
add_action( 'template_redirect', 'apex_projects_redirect_types' );

// The "Project details" and "Client" panels, only when editing a project
function apex_projects_editor_assets() {
	$screen = get_current_screen();
	if ( ! $screen || 'apex_project' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_script(
		'apex-projects-editor',
		plugins_url( 'editor.js', __FILE__ ),
		array( 'wp-block-editor', 'wp-components', 'wp-core-data', 'wp-data', 'wp-editor', 'wp-element', 'wp-i18n', 'wp-plugins' ),
		filemtime( plugin_dir_path( __FILE__ ) . 'editor.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'apex_projects_editor_assets' );

// Adds the starting project types, and rebuilds permalinks so /portfolio/project-name/ works
function apex_projects_activate() {
	apex_projects_register();
	if ( ! get_terms( array( 'taxonomy' => 'apex_project_type', 'hide_empty' => false, 'fields' => 'ids' ) ) ) {
		foreach ( array( 'Film', 'Photography', 'Social', 'Events' ) as $type ) {
			wp_insert_term( $type, 'apex_project_type' );
		}
	}
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'apex_projects_activate' );

function apex_projects_deactivate() {
	unregister_post_type( 'apex_project' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'apex_projects_deactivate' );

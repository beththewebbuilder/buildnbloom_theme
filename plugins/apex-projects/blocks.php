<?php
/**
 * Blocks for project pages. Both are drawn here in PHP, so a change shows on every project at once.
 * Their styling is in the Apex Media theme.
 *
 * - Project header: the top of a project page, made from the project's own details.
 * - Film: a cover photo with a play button that plays a YouTube or Vimeo film in a pop-up.
 *
 * @package apex-projects
 */

defined( 'ABSPATH' ) || exit;

function apex_projects_register_blocks() {
	wp_register_script(
		'apex-projects-blocks',
		plugins_url( 'blocks.js', __FILE__ ),
		array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n', 'wp-server-side-render' ),
		filemtime( plugin_dir_path( __FILE__ ) . 'blocks.js' ),
		true
	);

	register_block_type(
		'apex-projects/header',
		array(
			'api_version'            => 3,
			'title'                  => __( 'Project header', 'apex-projects' ),
			'category'               => 'theme',
			'icon'                   => 'cover-image',
			'description'            => __( 'The top of a project page. Filled in from the project\'s details.', 'apex-projects' ),
			'uses_context'           => array( 'postId', 'postType' ),
			'supports'               => array( 'html' => false, 'multiple' => false ),
			'editor_script_handles'  => array( 'apex-projects-blocks' ),
			'render_callback'        => 'apex_projects_render_header',
		)
	);

	register_block_type(
		'apex-projects/film',
		array(
			'api_version'           => 3,
			'title'                 => __( 'Film', 'apex-projects' ),
			'category'              => 'media',
			'icon'                  => 'format-video',
			'description'           => __( 'A cover photo with a play button. Plays a YouTube or Vimeo film in a pop-up.', 'apex-projects' ),
			'keywords'              => array( 'video', 'youtube', 'vimeo' ),
			'supports'              => array( 'html' => false ),
			'attributes'            => array(
				'url'     => array( 'type' => 'string', 'default' => '' ),
				'title'   => array( 'type' => 'string', 'default' => '' ),
				'caption' => array( 'type' => 'string', 'default' => '' ),
				'imageId' => array( 'type' => 'integer', 'default' => 0 ),
			),
			'uses_context'          => array( 'postId', 'postType' ),
			'editor_script_handles' => array( 'apex-projects-blocks' ),
			'render_callback'       => 'apex_projects_render_film_block',
		)
	);
}
add_action( 'init', 'apex_projects_register_blocks' );

/**
 * A film's cover photo, play button, title and caption, all one link. The theme's video-modal.js plays it
 * in a pop-up; without JavaScript it opens on YouTube or Vimeo.
 *
 * @param string $url      The film's YouTube or Vimeo address.
 * @param string $title    Its title.
 * @param string $caption  A short note beside the title.
 * @param int    $image_id The cover photo.
 * @return string
 */
function apex_projects_film_html( $url, $title, $caption, $image_id ) {
	/* translators: %s: film title. */
	$label = $title ? sprintf( __( 'Watch %s', 'apex-projects' ), $title ) : __( 'Watch the film', 'apex-projects' );
	$text  = '';
	if ( $title || $caption ) {
		$text = '<span class="apex-film__text">'
			. ( $title ? '<span class="apex-film__title">' . esc_html( $title ) . '</span>' : '' )
			. ( $caption ? '<span class="apex-film__caption">' . esc_html( $caption ) . '</span>' : '' )
			. '</span>';
	}
	return '<a class="apex-film" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '">'
		. '<span class="apex-film__cover">' . wp_get_attachment_image( $image_id, 'full', false, array( 'alt' => '', 'sizes' => '(max-width: 1200px) 100vw, 1200px' ) )
		. '<span class="apex-film__play"></span></span>' . $text . '</a>';
}

function apex_projects_render_film_block( $attributes, $content, $block ) {
	if ( ! $attributes['url'] ) {
		return '';
	}
	$post_id  = $block->context['postId'] ?? get_the_ID();
	$image_id = $attributes['imageId'] ? $attributes['imageId'] : (int) get_post_thumbnail_id( $post_id );
	return '<div ' . get_block_wrapper_attributes() . '>' . apex_projects_film_html( $attributes['url'], $attributes['title'], $attributes['caption'], $image_id ) . '</div>';
}

/**
 * The client's logo and website link, and the project's types. Empty parts are left out.
 *
 * @param int $post_id The project.
 * @return string
 */
function apex_projects_client_html( $post_id ) {
	$website = get_post_meta( $post_id, 'apex_project_website', true );
	$logo_id = (int) get_post_meta( $post_id, 'apex_project_logo', true );
	$client  = get_the_title( $post_id );
	$parts   = '';

	$logo = $logo_id ? wp_get_attachment_image( $logo_id, 'medium', false, array( 'alt' => $client, 'loading' => 'eager' ) ) : '';
	if ( $logo ) {
		$style = get_post_meta( $post_id, 'apex_project_logo_style', true );
		$class = 'apex-client__logo' . ( in_array( $style, array( 'white', 'panel' ), true ) ? ' is-' . $style : '' );
		// The text link beside it goes to the same place, so the logo is skipped by keyboard and screen readers
		$parts .= $website
			? '<a class="' . $class . '" href="' . esc_url( $website ) . '" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true">' . $logo . '</a>'
			: '<span class="' . $class . '">' . $logo . '</span>';
	}
	if ( $website ) {
		$host   = preg_replace( '/^www\./', '', (string) wp_parse_url( $website, PHP_URL_HOST ) );
		$parts .= '<a class="apex-client__link" href="' . esc_url( $website ) . '" target="_blank" rel="noopener">' . esc_html( $host )
			. '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'apex-projects' ) . '</span></a>';
	}

	$types = get_the_term_list( $post_id, 'apex_project_type', '<span class="apex-client__types">', ' / ', '</span>' );
	if ( $types && ! is_wp_error( $types ) ) {
		$parts .= $types;
	}
	return $parts ? '<div class="apex-client">' . $parts . '</div>' : '';
}

/**
 * The top of a project page. With a main film, the title comes first and the film plays large below it.
 * Without one, the title sits over a full-width photo. Without a photo either, it's just the title.
 */
function apex_projects_render_header( $attributes, $content, $block ) {
	$post_id = $block->context['postId'] ?? get_the_ID();
	if ( ! $post_id || 'apex_project' !== get_post_type( $post_id ) ) {
		return '';
	}

	$film  = get_post_meta( $post_id, 'apex_project_film', true );
	$photo = (int) get_post_meta( $post_id, 'apex_project_header_photo', true );
	$photo = $photo && wp_attachment_is_image( $photo ) ? $photo : (int) get_post_thumbnail_id( $post_id );
	$type  = $film ? 'film' : ( $photo ? 'photo' : 'plain' );

	$back  = '<div class="apex-project-header__back"><a href="' . esc_url( home_url( '/portfolio/' ) ) . '">' . esc_html__( 'See all our work', 'apex-projects' ) . '</a></div>';
	$title = '<div class="apex-project-header__title"><h1>' . esc_html( get_the_title( $post_id ) ) . '</h1></div>';

	$html = '<div class="apex-project-header is-' . $type . '">';
	if ( 'photo' === $type ) {
		$html .= '<div class="apex-project-header__photo"><div class="apex-project-header__frame">'
			. wp_get_attachment_image( $photo, 'full', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) )
			. '</div>' . $back . $title . '</div>' . apex_projects_client_html( $post_id );
	} else {
		$html .= $back . $title . apex_projects_client_html( $post_id );
		if ( $film ) {
			$html .= '<div class="apex-project-header__film">' . apex_projects_film_html( $film, get_post_meta( $post_id, 'apex_project_film_title', true ), '', $photo ) . '</div>';
		}
	}
	return $html . '</div>';
}

/**
 * "More projects" at the end of a project page leaves out the project being viewed. The theme marks that
 * Query Loop with "apexOthers".
 *
 * @param array    $query The query for the loop.
 * @param WP_Block $block The block being drawn.
 * @return array
 */
function apex_projects_leave_out_current( $query, $block ) {
	if ( ! empty( $block->context['query']['apexOthers'] ) && is_singular( 'apex_project' ) ) {
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( get_queried_object_id() ) );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'apex_projects_leave_out_current', 10, 2 );

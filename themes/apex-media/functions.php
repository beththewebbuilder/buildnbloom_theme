<?php
/**
 * Apex Media functions. Loaded as well as the parent theme's functions.php.
 *
 * @package apex-media
 */

/**
 * Groups the Apex patterns in their own Apex Media folder in the block inserter.
 */
function apex_register_pattern_category() {
	register_block_pattern_category( 'apex-media', array( 'label' => __( 'Apex Media', 'apex-media' ) ) );
	register_block_pattern_category( 'apex-projects', array( 'label' => __( 'Apex project sections', 'apex-media' ) ) );
}
add_action( 'init', 'apex_register_pattern_category' );

/**
 * Stops Contact Form 7 wrapping the enquiry form's fields in <p> and <br> tags, which would break
 * its two-column layout (see .apex-form in style.css).
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Shows the enquiry form in the contact template part (parts/contact.html). WordPress runs a template
 * part's shortcodes before it fills in patterns, so the one in the contact pattern would show as text.
 *
 * @param string $block_content The Shortcode block's HTML.
 * @return string
 */
function apex_render_form_shortcode( $block_content ) {
	return has_shortcode( $block_content, 'contact-form-7' ) ? do_shortcode( shortcode_unautop( $block_content ) ) : $block_content;
}
add_filter( 'render_block_core/shortcode', 'apex_render_form_shortcode' );

/**
 * Uses the red A as the site icon (favicon) until one is chosen in Settings → General → Site Icon.
 *
 * @param string $url The site icon URL, empty when none is set.
 * @return string
 */
function apex_site_icon_url( $url ) {
	return $url ? $url : get_theme_file_uri( 'assets/images/site-icon.png' );
}
add_filter( 'get_site_icon_url', 'apex_site_icon_url' );

/**
 * Buttons linking to a YouTube or Vimeo video play it in a pop-up (assets/js/video-modal.js),
 * e.g. "Watch the showreel" in the Apex hero.
 */
function apex_enqueue_video_modal() {
	wp_enqueue_script(
		'apex-video-modal',
		get_theme_file_uri( 'assets/js/video-modal.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'apex_enqueue_video_modal' );

/**
 * "Start a project" goes to the contact section on the page being viewed, if it has one
 * (assets/js/contact-links.js).
 */
function apex_enqueue_contact_links() {
	wp_enqueue_script(
		'apex-contact-links',
		get_theme_file_uri( 'assets/js/contact-links.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'apex_enqueue_contact_links' );

/**
 * Scripts for single patterns, only loaded on pages that use the pattern:
 * - Apex stats bar: the numbers count up when they scroll into view (assets/js/count-up.js)
 * - Apex full-service production: the photo frame that stays in view beside the services (assets/js/fullservice.js)
 * - Apex strategy statement: the statement's words light up as it scrolls up the screen (assets/js/strategy.js)
 * - Apex our work: the project tiles wipe up into place as they scroll into view, and their photos move with a parallax (assets/js/work.js)
 * - Apex portfolio grid: the same tiles, and the filter buttons (assets/js/projects.js)
 * - Project result, and Project brief, solution and results: the numbers count up, as in the stats bar
 * - Apex service rows and Apex story: the photos wipe in and move as in Our work
 * - Apex one shoot, every format: the buttons that switch between projects (assets/js/formats.js)
 *
 * @param string $block_content The block's HTML.
 * @param array  $block         The block, including its attributes.
 * @return string
 */
function apex_enqueue_pattern_scripts( $block_content, $block ) {
	if ( is_admin() || empty( $block['attrs']['className'] ) ) {
		return $block_content;
	}

	$scripts = array(
		'apex-stats'        => array( 'count-up' ),
		'apex-fullservice'  => array( 'fullservice' ),
		'apex-strategy'     => array( 'strategy' ),
		'apex-work'         => array( 'work' ),
		'apex-projects'     => array( 'projects', 'work' ),
		'apex-result'       => array( 'count-up' ),
		'apex-case'         => array( 'count-up' ),
		'apex-service-rows' => array( 'work' ),
		'apex-formats'      => array( 'formats' ),
		'apex-story'        => array( 'work' ),
	);
	$classes = preg_split( '/\s+/', $block['attrs']['className'] );

	foreach ( $scripts as $class => $names ) {
		if ( ! in_array( $class, $classes, true ) ) {
			continue;
		}
		foreach ( $names as $script ) {
			wp_enqueue_script(
				'apex-' . $script,
				get_theme_file_uri( 'assets/js/' . $script . '.js' ),
				array(),
				wp_get_theme()->get( 'Version' ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
	return $block_content;
}
add_filter( 'render_block_core/group', 'apex_enqueue_pattern_scripts', 10, 2 );

/**
 * Scroll effects on project pages: the header photo, main film and photo strip (assets/js/project.js).
 */
function apex_enqueue_project_script() {
	if ( is_singular( 'apex_project' ) ) {
		wp_enqueue_script(
			'apex-project',
			get_theme_file_uri( 'assets/js/project.js' ),
			array(),
			wp_get_theme()->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'apex_enqueue_project_script' );

/**
 * Photos in a project's mosaic or strip open full screen when clicked, without having to turn on
 * "Enlarge on click" for each one. Photos given a link of their own keep it.
 *
 * @param array         $parsed_block The block about to be drawn.
 * @param array         $source_block The same block, unchanged.
 * @param WP_Block|null $parent_block The block it's inside.
 * @return array
 */
function apex_enlarge_gallery_photos( $parsed_block, $source_block, $parent_block ) {
	if (
		'core/image' === $parsed_block['blockName']
		&& $parent_block && 'core/gallery' === $parent_block->name
		&& in_array( 'apex-gallery', explode( ' ', $parent_block->attributes['className'] ?? '' ), true )
		&& in_array( $parsed_block['attrs']['linkDestination'] ?? 'none', array( 'none', 'lightbox' ), true )
	) {
		$parsed_block['attrs']['lightbox'] = array( 'enabled' => true );
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'apex_enlarge_gallery_photos', 10, 3 );

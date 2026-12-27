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
}
add_action( 'init', 'apex_register_pattern_category' );

/**
 * Stops Contact Form 7 wrapping the enquiry form's fields in <p> and <br> tags, which would break
 * its two-column layout (see .apex-form in style.css).
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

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
 * Scripts for single patterns, only loaded on pages that use the pattern:
 * - Apex stats bar: the numbers count up when they scroll into view (assets/js/count-up.js)
 * - Apex full-service production: the photo frame that stays in view beside the services (assets/js/fullservice.js)
 * - Apex strategy statement: the statement's words light up as it scrolls up the screen (assets/js/strategy.js)
 * - Apex our work: the project tiles wipe up into place as they scroll into view, and their photos move with a parallax (assets/js/work.js)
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
		'apex-stats'       => 'count-up',
		'apex-fullservice' => 'fullservice',
		'apex-strategy'    => 'strategy',
		'apex-work'        => 'work',
	);
	$classes = preg_split( '/\s+/', $block['attrs']['className'] );

	foreach ( $scripts as $class => $script ) {
		if ( in_array( $class, $classes, true ) ) {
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

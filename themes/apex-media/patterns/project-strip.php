<?php
/**
 * Title: Project photo strip
 * Slug: apex-media/project-strip
 * Categories: apex-projects
 * Keywords: photos, gallery, strip, scroll, behind the scenes
 * Post Types: apex_project
 * Description: A row of large photos that slides sideways as you scroll down the page (swipe on phones). Best with five or more landscape photos.
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"Photo strip"},"align":"full","className":"apex-project-section apex-strip","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-project-section apex-strip"><!-- wp:group {"align":"full","className":"apex-strip__stage","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-strip__stage"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading -->
<h2 class="wp-block-heading">On the day</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:gallery {"linkTo":"none","align":"full","className":"apex-gallery apex-strip__track"} -->
<figure class="wp-block-gallery alignfull has-nested-images columns-default is-cropped apex-gallery apex-strip__track"></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

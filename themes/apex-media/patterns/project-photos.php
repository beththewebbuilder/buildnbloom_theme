<?php
/**
 * Title: Project photo mosaic
 * Slug: apex-media/project-photos
 * Categories: apex-projects
 * Keywords: photos, gallery, mosaic, photography
 * Post Types: apex_project
 * Description: A mosaic of any number of photos, big and small. Clicking one opens it full screen, with arrows to move between them.
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"Photo mosaic"},"align":"full","className":"apex-project-section apex-photos","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-project-section apex-photos"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading -->
<h2 class="wp-block-heading">The photography</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:gallery {"linkTo":"none","align":"wide","className":"apex-gallery"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped apex-gallery"></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->

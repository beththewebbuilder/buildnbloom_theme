<?php
/**
 * Title: More projects
 * Slug: apex-media/more-projects
 * Categories: apex-projects
 * Inserter: no
 * Description: The three newest other projects, at the end of every project page (templates/single-apex_project.html).
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"More projects"},"align":"full","className":"apex-projects apex-more","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-projects apex-more"><!-- wp:group {"align":"wide","className":"apex-more__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide apex-more__head"><!-- wp:heading -->
<h2 class="wp-block-heading">More projects</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">See all our work</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"apex_project","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"apexOthers":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"apex-projects__grid apex-more__grid"} -->
<!-- wp:post-featured-image {"sizeSlug":"large","className":"apex-projects__photo"} /-->

<!-- wp:group {"className":"apex-projects__text","layout":{"type":"default"}} -->
<div class="wp-block-group apex-projects__text"><!-- wp:post-title {"level":3,"isLink":true,"className":"apex-projects__title"} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"apex_project_line"}}}},"className":"apex-projects__line"} -->
<p class="apex-projects__line"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"apex_project_result"}}}},"className":"apex-projects__result"} -->
<p class="apex-projects__result"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

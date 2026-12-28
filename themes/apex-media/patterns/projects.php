<?php
/**
 * Title: Apex portfolio grid
 * Slug: apex-media/projects
 * Categories: apex-media, portfolio
 * Keywords: portfolio, projects, work, case studies, filter
 * Description: Every project from Projects in the admin menu, newest first, as a mosaic of rounded photo tiles with buttons above to filter them by type. New projects appear by themselves. Needs the Apex Projects plugin.
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"Portfolio grid"},"align":"full","className":"apex-projects","style":{"color":{"background":"#0a0a0a"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"var:preset|spacing|60"}}},"textColor":"on-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-projects has-on-header-color has-text-color has-background" style="background-color:#0a0a0a;margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:categories {"taxonomy":"apex_project_type","align":"wide","className":"apex-projects__filter"} /-->

<!-- wp:query {"query":{"perPage":100,"pages":0,"offset":0,"postType":"apex_project","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"apex-projects__grid"} -->
<!-- wp:post-featured-image {"sizeSlug":"large","className":"apex-projects__photo"} /-->

<!-- wp:group {"className":"apex-projects__text","layout":{"type":"default"}} -->
<div class="wp-block-group apex-projects__text"><!-- wp:post-title {"isLink":true,"className":"apex-projects__title"} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"apex_project_line"}}}},"className":"apex-projects__line"} -->
<p class="apex-projects__line"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"apex_project_result"}}}},"className":"apex-projects__result"} -->
<p class="apex-projects__result"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Projects are on their way.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

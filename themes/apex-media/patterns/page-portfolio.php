<?php
/**
 * Title: Apex Portfolio page
 * Slug: apex-media/page-portfolio
 * Categories: apex-media
 * Keywords: portfolio, page, projects, work
 * Block Types: core/post-content
 * Post Types: page
 * Description: The whole Portfolio page: the page heading, then every project with filter buttons. Use the "Page with contact form" template, which adds the contact section.
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"Page heading"},"align":"full","className":"apex-page-head","style":{"color":{"background":"#0a0a0a"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"textColor":"on-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-page-head has-on-header-color has-text-color has-background" style="background-color:#0a0a0a;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"apex-page-head__eyebrow","style":{"color":{"text":"#ff4545"},"typography":{"fontWeight":"700","letterSpacing":"0.2em","textTransform":"uppercase"}},"fontSize":"small"} -->
<p class="apex-page-head__eyebrow has-text-color has-small-font-size" style="color:#ff4545;font-weight:700;letter-spacing:0.2em;text-transform:uppercase">Our work</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">What we've built</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"apex-media/projects"} /-->

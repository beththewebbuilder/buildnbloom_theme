<?php
/**
 * Title: Apex page heading
 * Slug: apex-media/page-heading
 * Categories: apex-media, banner
 * Keywords: heading, title, intro, page
 * Description: The top of an inside page: a small red label with the page's main heading under it, in the style of the homepage sections, on black.
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"Page heading"},"align":"full","className":"apex-page-head","style":{"color":{"background":"#0a0a0a"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"textColor":"on-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-page-head has-on-header-color has-text-color has-background" style="background-color:#0a0a0a;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"apex-page-head__eyebrow","style":{"color":{"text":"#ff4545"},"typography":{"fontWeight":"700","letterSpacing":"0.2em","textTransform":"uppercase"}},"fontSize":"small"} -->
<p class="apex-page-head__eyebrow has-text-color has-small-font-size" style="color:#ff4545;font-weight:700;letter-spacing:0.2em;text-transform:uppercase">Label</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Page heading</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

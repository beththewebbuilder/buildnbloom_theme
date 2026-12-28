<?php
/**
 * Title: Project quote
 * Slug: apex-media/project-quote
 * Categories: apex-projects
 * Keywords: quote, testimonial, review, client
 * Post Types: apex_project
 * Description: The best line of a client's quote, very large, with its words lighting up as you scroll. The rest of the quote and their name go below.
 *
 * @package apex-media
 */
?>
<!-- wp:group {"metadata":{"name":"Quote"},"align":"full","className":"apex-project-section apex-quote apex-strategy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-project-section apex-quote apex-strategy"><!-- wp:quote {"align":"wide"} -->
<blockquote class="wp-block-quote alignwide"><!-- wp:paragraph {"className":"apex-strategy__statement"} -->
<p class="apex-strategy__statement">“The best line of the <mark style="background-color:rgba(0, 0, 0, 0);color:#ff4545" class="has-inline-color">quote.”</mark></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"apex-quote__text","layout":{"type":"default"}} -->
<div class="wp-block-group apex-quote__text"><!-- wp:paragraph -->
<p>“The start of the full quote.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The rest of the full quote.”</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><cite>Client name</cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->

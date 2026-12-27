<?php
/**
 * Title: Apex our work
 * Slug: apex-media/work
 * Categories: apex-media, portfolio
 * Keywords: work, portfolio, projects, case studies
 * Description: Label and heading with a button to the full portfolio beside them, then six recent projects as a mosaic of rounded photo tiles (wide and narrow, in two rows) with the client and type of work over each. Bold text in a tile shows as a red result label. Phones show the first four, one under another.
 *
 * @package apex-media
 */

// Links are written as {{home}}/page/ and filled in with this site's address
ob_start();
?>
<!-- wp:group {"metadata":{"name":"Our work"},"align":"full","className":"apex-work","style":{"color":{"background":"#0a0a0a"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"textColor":"on-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-work has-on-header-color has-text-color has-background" style="background-color:#0a0a0a;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"apex-work__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide apex-work__head"><!-- wp:paragraph {"className":"apex-work__eyebrow","style":{"color":{"text":"#ff4545"},"typography":{"fontWeight":"700","letterSpacing":"0.2em","textTransform":"uppercase"}},"fontSize":"small"} -->
<p class="apex-work__eyebrow has-text-color has-small-font-size" style="color:#ff4545;font-weight:700;letter-spacing:0.2em;text-transform:uppercase">Our work</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Recent projects</h2>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"apex-work__more"} -->
<div class="wp-block-buttons apex-work__more"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="{{home}}/portfolio/">View the full portfolio</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:build-n-bloom-blocks/item-grid {"gap":3,"align":"wide","className":"apex-work__grid"} -->
<div class="wp-block-build-n-bloom-blocks-item-grid alignwide apex-work__grid" style="--bnb-grid-columns:3;--bnb-grid-columns-tablet:2;--bnb-grid-columns-mobile:1;--bnb-card-aspect-ratio:4/3;--bnb-grid-gap:1rem"><!-- wp:build-n-bloom-blocks/grid-card {"imageUrl":"https://apex-media.uk/wp-content/uploads/2026/01/SCS-9-1024x683.jpg","title":"Sherborne Classic \u0026amp; Supercars","text":"Official media partner for the 2026 show","linkUrl":"{{home}}/sherborne-classics-supercars-2026/"} -->
<div class="wp-block-build-n-bloom-blocks-grid-card"><a class="bnb-card__inner" href="{{home}}/sherborne-classics-supercars-2026/"><div class="bnb-card__media"><img src="https://apex-media.uk/wp-content/uploads/2026/01/SCS-9-1024x683.jpg" alt=""/></div><div class="bnb-card__body"><h3 class="bnb-card__title">Sherborne Classic &amp; Supercars</h3><p class="bnb-card__text">Official media partner for the 2026 show</p></div></a></div>
<!-- /wp:build-n-bloom-blocks/grid-card -->

<!-- wp:build-n-bloom-blocks/grid-card {"imageUrl":"https://apex-media.uk/wp-content/uploads/2025/07/Shillingstone_Lifestyle-10-1024x684.jpg","title":"Van Haven","text":"Shillingstone launch campaign\u003cbr\u003e\u003cstrong\u003e6 years working together\u003c/strong\u003e","linkUrl":"{{home}}/van-haven-the-shillingstone-launch-campaign/"} -->
<div class="wp-block-build-n-bloom-blocks-grid-card"><a class="bnb-card__inner" href="{{home}}/van-haven-the-shillingstone-launch-campaign/"><div class="bnb-card__media"><img src="https://apex-media.uk/wp-content/uploads/2025/07/Shillingstone_Lifestyle-10-1024x684.jpg" alt=""/></div><div class="bnb-card__body"><h3 class="bnb-card__title">Van Haven</h3><p class="bnb-card__text">Shillingstone launch campaign<br><strong>6 years working together</strong></p></div></a></div>
<!-- /wp:build-n-bloom-blocks/grid-card -->

<!-- wp:build-n-bloom-blocks/grid-card {"imageUrl":"https://apex-media.uk/wp-content/uploads/2025/07/Outland_BlackIPA-9-1024x684.jpg","title":"Badger Beers","text":"Video and photography for Badger and Outland","linkUrl":"{{home}}/badgerbeer/"} -->
<div class="wp-block-build-n-bloom-blocks-grid-card"><a class="bnb-card__inner" href="{{home}}/badgerbeer/"><div class="bnb-card__media"><img src="https://apex-media.uk/wp-content/uploads/2025/07/Outland_BlackIPA-9-1024x684.jpg" alt=""/></div><div class="bnb-card__body"><h3 class="bnb-card__title">Badger Beers</h3><p class="bnb-card__text">Video and photography for Badger and Outland</p></div></a></div>
<!-- /wp:build-n-bloom-blocks/grid-card -->

<!-- wp:build-n-bloom-blocks/grid-card {"imageUrl":"https://apex-media.uk/wp-content/uploads/2026/01/LS_Gravity-1-1024x683.jpg","title":"Gravity Industries","text":"Jet suit flight day film\u003cbr\u003e\u003cstrong\u003e135,000+ YouTube views\u003c/strong\u003e","linkUrl":"{{home}}/gravity-industries/"} -->
<div class="wp-block-build-n-bloom-blocks-grid-card"><a class="bnb-card__inner" href="{{home}}/gravity-industries/"><div class="bnb-card__media"><img src="https://apex-media.uk/wp-content/uploads/2026/01/LS_Gravity-1-1024x683.jpg" alt=""/></div><div class="bnb-card__body"><h3 class="bnb-card__title">Gravity Industries</h3><p class="bnb-card__text">Jet suit flight day film<br><strong>135,000+ YouTube views</strong></p></div></a></div>
<!-- /wp:build-n-bloom-blocks/grid-card -->

<!-- wp:build-n-bloom-blocks/grid-card {"imageUrl":"https://apex-media.uk/wp-content/uploads/2026/09/MKSummer-26-1024x684.jpg","title":"Makita Workwear","text":"Campaign films, ads and photography","linkUrl":"{{home}}/makita-workwear/"} -->
<div class="wp-block-build-n-bloom-blocks-grid-card"><a class="bnb-card__inner" href="{{home}}/makita-workwear/"><div class="bnb-card__media"><img src="https://apex-media.uk/wp-content/uploads/2026/09/MKSummer-26-1024x684.jpg" alt=""/></div><div class="bnb-card__body"><h3 class="bnb-card__title">Makita Workwear</h3><p class="bnb-card__text">Campaign films, ads and photography</p></div></a></div>
<!-- /wp:build-n-bloom-blocks/grid-card -->

<!-- wp:build-n-bloom-blocks/grid-card {"imageUrl":"https://apex-media.uk/wp-content/uploads/2026/08/ChallengerII-2-1024x683.jpg","title":"British Army","text":"Challenger 2 documentary\u003cbr\u003e\u003cstrong\u003e150,000+ views\u003c/strong\u003e","linkUrl":"{{home}}/british-army/"} -->
<div class="wp-block-build-n-bloom-blocks-grid-card"><a class="bnb-card__inner" href="{{home}}/british-army/"><div class="bnb-card__media"><img src="https://apex-media.uk/wp-content/uploads/2026/08/ChallengerII-2-1024x683.jpg" alt=""/></div><div class="bnb-card__body"><h3 class="bnb-card__title">British Army</h3><p class="bnb-card__text">Challenger 2 documentary<br><strong>150,000+ views</strong></p></div></a></div>
<!-- /wp:build-n-bloom-blocks/grid-card --></div>
<!-- /wp:build-n-bloom-blocks/item-grid --></div>
<!-- /wp:group -->
<?php
echo str_replace( '{{home}}', esc_url( untrailingslashit( home_url() ) ), ob_get_clean() );

<?php
/**
 * Title: Apex full-service production
 * Slug: apex-media/fullservice
 * Categories: apex-media, services
 * Keywords: services, full service, production, scroll, sticky
 * Description: Heading and intro, then four services, each with a photo, title and line of text. On wider screens the photos show in one large frame that stays in view while the services scroll past, changing to each service's photo as it reaches the middle of the screen. On phones each service shows its own photo. Goes under What we do.
 *
 * @package apex-media
 */

// Links are written as {{home}}/page/ and filled in with this site's address
ob_start();
?>
<!-- wp:group {"metadata":{"name":"Full-service production"},"align":"full","className":"apex-fullservice","style":{"color":{"background":"#0a0a0a"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"textColor":"on-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-fullservice has-on-header-color has-text-color has-background" style="background-color:#0a0a0a;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"apex-fullservice__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide apex-fullservice__head"><!-- wp:paragraph {"className":"apex-fullservice__eyebrow","style":{"color":{"text":"#ff4545"},"typography":{"fontWeight":"700","letterSpacing":"0.2em","textTransform":"uppercase"}},"fontSize":"small"} -->
<p class="apex-fullservice__eyebrow has-text-color has-small-font-size" style="color:#ff4545;font-weight:700;letter-spacing:0.2em;text-transform:uppercase">What we do</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Full-Service Production</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"apex-fullservice__lede"} -->
<p class="apex-fullservice__lede">We handle the whole thing. From the first brief to the final export, every element is crafted with your audience in mind. No handoffs, no loose ends — just content that works.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"apex-fullservice__body","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide apex-fullservice__body"><!-- wp:group {"className":"apex-fullservice__list","layout":{"type":"default"}} -->
<div class="wp-block-group apex-fullservice__list"><!-- wp:group {"className":"apex-fullservice__item","layout":{"type":"default"}} -->
<div class="wp-block-group apex-fullservice__item"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"apex-fullservice__image"} -->
<figure class="wp-block-image size-large apex-fullservice__image"><img src="https://apex-media.uk/wp-content/uploads/2026/09/MKSummer-26-1024x684.jpg" alt="Two men in Makita workwear on a building site"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Commercial Video Production</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Brand films, launch videos and corporate productions. From concept through to final delivery, built to perform across every platform you need.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"apex-fullservice__item","layout":{"type":"default"}} -->
<div class="wp-block-group apex-fullservice__item"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"apex-fullservice__image"} -->
<figure class="wp-block-image size-large apex-fullservice__image"><img src="https://apex-media.uk/wp-content/uploads/2025/07/Outland_BlackIPA-9-1024x684.jpg" alt="A can of Outland Black IPA among ferns"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Social Media Content</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Scroll-stopping short-form content for Instagram, TikTok and LinkedIn. Consistent, on-brand creative without eating your time or budget.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"apex-fullservice__item","layout":{"type":"default"}} -->
<div class="wp-block-group apex-fullservice__item"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"apex-fullservice__image"} -->
<figure class="wp-block-image size-large apex-fullservice__image"><img src="https://apex-media.uk/wp-content/uploads/2025/07/Shillingstone_Lifestyle-10-1024x684.jpg" alt="A Van Haven campervan with its awning out at sunset"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Meta Ads Creative</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Video ads built to convert. We handle the full creative from hook to CTA, made for your audience and tested for performance, not just aesthetics.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"apex-fullservice__item","layout":{"type":"default"}} -->
<div class="wp-block-group apex-fullservice__item"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"apex-fullservice__image"} -->
<figure class="wp-block-image size-large apex-fullservice__image"><img src="https://apex-media.uk/wp-content/uploads/2026/01/SCS-9-1024x683.jpg" alt="Sherborne Classic &amp; Supercars show"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Events &amp; Brand Campaigns</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Live event coverage, product launches and campaign activations. We capture the moments that matter and turn them into content that lasts.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"apex-fullservice__more"} -->
<div class="wp-block-buttons apex-fullservice__more"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="{{home}}/services/">See all services</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php
echo str_replace( '{{home}}', esc_url( untrailingslashit( home_url() ) ), ob_get_clean() );

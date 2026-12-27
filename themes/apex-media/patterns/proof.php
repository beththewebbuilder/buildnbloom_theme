<?php
/**
 * Title: Apex trusted by
 * Slug: apex-media/proof
 * Categories: apex-media, testimonials
 * Keywords: trusted by, clients, logos, proof, strip
 * Description: Slim strip to go straight under the hero: "Trusted by" on the left, then a slider of client logos across the rest of the row. On phones the label sits above the logos. Logos are the ones on the current Apex site.
 *
 * @package apex-media
 */

// Logo links to the case studies are written as {{home}}/page/ and filled in with this site's address
ob_start();
?>
<!-- wp:group {"metadata":{"name":"Trusted by"},"align":"full","className":"apex-proof","style":{"color":{"background":"#080808"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"1.5rem","bottom":"1.5rem"}}},"textColor":"on-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull apex-proof has-on-header-color has-text-color has-background" style="background-color:#080808;margin-top:0;margin-bottom:0;padding-top:1.5rem;padding-bottom:1.5rem"><!-- wp:group {"align":"wide","className":"apex-proof__bar","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide apex-proof__bar"><!-- wp:paragraph {"className":"apex-proof__label"} -->
<p class="apex-proof__label">Trusted by</p>
<!-- /wp:paragraph -->

<!-- wp:build-n-bloom-blocks/carousel {"slidesPerView":6,"tabletSlidesPerView":4,"mobileSlidesPerView":3,"slideHeight":"2.75rem","imageFit":"contain","showArrows":false,"autoplay":true,"autoplaySpeed":3000,"className":"apex-proof__logos"} -->
<div class="wp-block-build-n-bloom-blocks-carousel apex-proof__logos" style="--bnb-carousel-slides:6;--bnb-carousel-slides-tablet:4;--bnb-carousel-slides-mobile:3;--bnb-carousel-slide-height:2.75rem;--bnb-carousel-image-fit:contain" role="region" aria-roledescription="carousel" aria-label="Carousel" data-autoplay-speed="3000" data-loop="true"><div class="bnb-carousel__track"><!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2023/02/Van-Haven.png","imageAlt":"Van Haven","linkUrl":"{{home}}/vanhaven-commercial/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/vanhaven-commercial/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2023/02/Van-Haven.png" alt="Van Haven"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2025/07/PCMG.png","imageAlt":"Peter Cooper Motor Group","linkUrl":"{{home}}/olivesetal/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/olivesetal/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2025/07/PCMG.png" alt="Peter Cooper Motor Group"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2023/03/CC.png","imageAlt":"Collecting Cars"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><div class="bnb-carousel__slide-inner"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2023/03/CC.png" alt="Collecting Cars"/></picture></div></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2026/01/SSDC-Standard-Logo-copy-2.png","imageAlt":"South Somerset District Council","linkUrl":"{{home}}/chardleisurecentre/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/chardleisurecentre/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2026/01/SSDC-Standard-Logo-copy-2.png" alt="South Somerset District Council"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2026/01/Freedom-Leisure-Logo-copy.png","imageAlt":"Freedom Leisure","linkUrl":"{{home}}/freedomleisure-healthycommunities/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/freedomleisure-healthycommunities/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2026/01/Freedom-Leisure-Logo-copy.png" alt="Freedom Leisure"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2025/07/Untitled-1.png","imageAlt":"Numatic"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><div class="bnb-carousel__slide-inner"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2025/07/Untitled-1.png" alt="Numatic"/></picture></div></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2023/02/Stags.png","imageAlt":"Stags","linkUrl":"{{home}}/stagsstationhalt/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/stagsstationhalt/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2023/02/Stags.png" alt="Stags"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2023/02/autobead.png","imageAlt":"Autobead","linkUrl":"{{home}}/autobead/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/autobead/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2023/02/autobead.png" alt="Autobead"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide -->

<!-- wp:build-n-bloom-blocks/carousel-slide {"imageUrl":"https://apex-media.uk/wp-content/uploads/2023/02/Badger-Logo-1.png","imageAlt":"Badger Beers","linkUrl":"{{home}}/badgerbeer/"} -->
<div class="wp-block-build-n-bloom-blocks-carousel-slide bnb-slide--caption-below" role="group" aria-roledescription="slide"><a class="bnb-carousel__slide-inner" href="{{home}}/badgerbeer/"><picture class="bnb-carousel__media"><img class="bnb-carousel__image" src="https://apex-media.uk/wp-content/uploads/2023/02/Badger-Logo-1.png" alt="Badger Beers"/></picture></a></div>
<!-- /wp:build-n-bloom-blocks/carousel-slide --></div></div>
<!-- /wp:build-n-bloom-blocks/carousel --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php
echo str_replace( '{{home}}', esc_url( untrailingslashit( home_url() ) ), ob_get_clean() );

<?php
/**
 * Title: Apex footer
 * Slug: apex-media/footer
 * Categories: apex-media, footer
 * Inserter: no
 * Description: Logo, menu and social media icons in a row, with the copyright and Build'n'Bloom credit under them. Used by the footer part.
 *
 * @package apex-media
 */

// Social media icons only show once they have an address ("url"), so the ones without are ready to fill in

?>
<!-- wp:group {"align":"wide","className":"apex-footer__row","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide apex-footer__row"><!-- wp:pattern {"slug":"apex-media/logo"} /-->

<!-- wp:navigation {"overlayMenu":"never","className":"apex-footer__menu"} /-->

<!-- wp:social-links {"openInNewTab":true,"className":"is-style-logos-only apex-footer__social"} -->
<ul class="wp-block-social-links is-style-logos-only apex-footer__social"><!-- wp:social-link {"url":"https://www.instagram.com/apexmediauk/","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://www.youtube.com/@apexmediauk1","service":"youtube"} /-->

<!-- wp:social-link {"service":"facebook"} /-->

<!-- wp:social-link {"service":"linkedin"} /-->

<!-- wp:social-link {"service":"tiktok"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"apex-footer__legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide apex-footer__legal"><!-- wp:paragraph -->
<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> &nbsp;·&nbsp; South West, UK</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Website by <a href="https://buildnbloom.co.uk">Build'n'Bloom</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

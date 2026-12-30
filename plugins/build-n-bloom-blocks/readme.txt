=== Build'n'Bloom Gutenberg Blocks ===
Contributors:      Bethany Luffman
Tags:              block
Requires at least: 6.1
Requires PHP:      7.4
Tested up to:      7.1.3
Stable tag:        0.2.1
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Custom designed Gutenberg blocks for Build'n'Bloom clients.

== Description ==

Adds a "Build N Bloom" category to the block inserter with:

* Video Popup - an image with a title and play button that opens a YouTube or Vimeo video in a popup.
* Item Grid - a responsive grid of Grid Cards, within the page container or full width, with an optional heading and intro, adjustable spacing and image height, and text below the image or over it on hover.
* Stat Bar - a row of Stat Items, each a headline figure with a short label.
* Process List - an automatically numbered list of Process Rows, each with a title, text, a spec line and an optional link.
* Carousel - a scrolling carousel of either Carousel Slides or Review Items, with arrows, dots and autoplay. Each review can link to a case study and has a focal point for cropping its photo.
* Tabs - tabbed content made of Tab blocks.

Blocks only ship layout CSS: each site styles them with block settings, its theme stylesheet or CSS custom properties.

== Installation ==

1. Copy the `build-n-bloom-blocks` folder into `/wp-content/plugins/`.
1. Activate the plugin through the 'Plugins' screen in WordPress.

== Changelog ==

= 0.2.1 =
* Fixes a fatal error on activation when another plugin has a function called custom_block_category

= 0.2.0 =
* Hero: extra blocks (e.g. a label or buttons) can be added inside the text
* Review Item: optional link (e.g. to the case study) and a focal point for its photo
* Carousel: re-measures when its width changes, dots show on dark backgrounds, and review slides are the same height

= 0.1.0 =
* Initial development release

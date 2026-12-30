# Apex Media

Apex Media's brand on the [Build'n'Bloom Base](../bnb_base_theme/README.md) theme: black and white with a red accent, Barlow Condensed headings, outlined buttons and a full-screen menu.

Replaces the old classic `apex_media` theme (v1.6.6).

## What's here

| | |
|---|---|
| `theme.json` | Content up to 1200px wide (as in the homepage concept) with 16–48px side padding, Apex colours (black, white, red `#b70000`), Barlow Condensed and system fonts, heading sizes, outlined white/black buttons with square corners and capitals |
| `parts/header.html` | Black header that stays at the top: logo on the left, then the menu, phone number and "Start a project". Below 1024px the menu becomes a button on the left that opens it full screen |
| `parts/footer.html`, `patterns/footer.php` | Slim black footer: logo, menu and social media icons in a row, then the copyright and Build'n'Bloom credit |
| `style.css` | Header layout, the full-screen menu styling, and the styling for each Apex pattern |
| `patterns/logo.php`, `patterns/header-actions.php` | Parts of the header (not in the inserter): the logo, and the phone number and "Start a project" button, which goes to the contact section on the homepage |
| `assets/images/apex-logo.png` | The APEX logo, trimmed and resized from the old theme's `Apex_Logo.png`. White lettering, so it needs a dark header |
| `assets/images/site-icon.png` | The red A favicon, made square (512px) from the old theme's `images/favicon.png` |
| `assets/js/video-modal.js` | Plays YouTube and Vimeo videos from buttons in a pop-up, e.g. "Watch the showreel" in the hero |
| `assets/js/count-up.js` | Counts the stats bar numbers up from 0 when they scroll into view. Only loaded on pages with a stats bar |
| `assets/js/fullservice.js` | The photo frame that stays in view beside the Full-service production list. Only loaded on pages with that section |
| `assets/js/work.js` | Wipes the Our work project tiles up into place as they scroll into view, and moves their photos with a parallax. Only loaded on pages with that section |
| `assets/js/strategy.js` | Lights up the strategy statement's words one after another as it scrolls up the screen. Only loaded on pages with that section |
| `patterns/hero.php` | **Apex hero**: showreel video with a label, headline, intro and two buttons over it, low on the left. In the inserter under Patterns → Apex Media |
| `patterns/proof.php` | **Apex trusted by**: slim strip under the hero, with "Trusted by" on the left and a slider of client logos across the rest of the row |
| `patterns/stats.php` | **Apex stats bar**: three big numbers with a label under each (years, brands, engagement uplift), under the Trusted by strip |
| `patterns/services.php` | **Apex what we do**: heading and intro with four numbered service cards that link to the Services page |
| `patterns/strategy.php` | **Apex strategy statement**: dark band with "Strategy first. Camera second.", one big statement whose words light up as you scroll, and a short description |
| `patterns/fullservice.php` | **Apex full-service production**: heading and intro, then four services with titles and descriptions beside a photo frame that changes as you scroll |
| `patterns/work.php` | **Apex our work**: heading with a portfolio button beside it, then six recent projects as a mosaic of rounded photo tiles with the client, type of work and a result |
| `patterns/testimonials.php` | **Apex testimonials**: three client reviews side by side, each with a small photo of the person beside their name, role and a link to the project; they swipe on phones |
| `patterns/page-heading.php` | **Apex page heading**: red label and heading, styled like the homepage sections, for the top of inside pages |
| `patterns/projects.php`, `assets/js/projects.js` | **Apex portfolio grid**: every project as a mosaic of photo tiles, with buttons to filter them by type |
| `patterns/page-portfolio.php` | **Apex Portfolio page**: the page heading and portfolio grid together |
| `patterns/service-rows.php` | **Apex service rows**: a large photo beside each service, on alternate sides |
| `patterns/formats.php`, `assets/js/formats.js` | **Apex one shoot, every format**: a project as a film, reel and still, with buttons to switch between projects |
| `patterns/page-services.php` | **Apex Services page**: the page heading and both sections above |
| `patterns/story.php` | **Apex story**: a very wide photo, then a heading with a paragraph beside it |
| `patterns/team.php` | **Apex team**: photos of the team with their names, roles and bios |
| `patterns/page-about.php` | **Apex About page**: the page heading and the two sections above |
| `parts/contact.html` | The contact pattern as a template part, at the end of project pages and pages using the template below |
| `templates/page-contact-form.html` | Template for full-width pages that end with the contact section and its form |
| `assets/js/contact-links.js` | Makes "Start a project" links go to the contact section on the page being viewed, if it has one, instead of the homepage's |
| `templates/single-apex_project.html` | The page for a single project: the header, the sections added to it, More projects and the contact section |
| `patterns/project-*.php` | **Apex project sections**: the sections for project pages, and two ready-made layouts of them |
| `patterns/more-projects.php` | The three newest other projects, at the end of every project page (not in the inserter) |
| `assets/js/project.js` | Scroll effects on project pages: the header photo, main film and photo strip |
| `patterns/contact.php` | **Apex contact**: closing section with phone, email and studio beside the enquiry form (the Contact Form 7 form titled "Apex enquiry") |
| `functions.php` | Registers the Apex Media pattern category, uses the red A as the favicon until a Site Icon is chosen, and stops Contact Form 7 adding paragraphs inside the enquiry form |
| `styles/*.json` | Colour palette presets: **Apex Dark** and **Apex Red Header** |

Everything else (other templates, page layout) comes from the parent theme.

## Setting up the site

1. Upload `bnb_base_theme` and `apex-media` to `wp-content/themes`, and install the Build'n'Bloom Gutenberg Blocks and Apex Projects plugins.
2. Activate **Apex Media** under Appearance → Themes.
3. **Logo:** the header shows the APEX logo that comes with the theme, so there's nothing to set up. To use a different logo, set a Site Logo (add a Site Logo block anywhere in the Site Editor and upload the image) and the header uses that instead.
4. **Menu:** Appearance → Editor → Navigation, and edit the menu: add, remove and reorder its links there. The header shows that menu as links on desktop and in the full-screen menu on phones. The footer shows a menu too: select it in Appearance → Editor → Patterns → Footer to choose a different menu for it. Until a menu is made, WordPress lists every page. The phone number and "Start a project" button are in `patterns/header-actions.php`. The footer's social media icons are in `patterns/footer.php`: add an address (`"url"`) to Facebook, LinkedIn or TikTok and its icon appears. Its copyright line uses the site title from Settings → General.
5. **Site icon:** the red A favicon comes with the theme, so there's nothing to set up. To use a different one, choose it in Settings → General → Site Icon.
6. **Homepage:** Settings → Reading → "A static page", and choose the Home page. Set full-width pages like Home to the **Page without title (full width)** template so a Hero block can sit right under the header.

## Colour palette presets

Appearance → Editor → Styles → Colors → Palette shows the theme's default palette plus these presets. Picking one re-colours the whole site; picking the default switches back.

| Preset | Look |
|---|---|
| Default (`theme.json`) | White page, black header and footer, red `#b70000` hovers |
| Apex Dark (`styles/apex-dark.json`) | Near-black page with white text; a lighter red `#ff6b6b` so hovers stay readable on dark |
| Apex Red Header (`styles/apex-red-header.json`) | White page with a red header, footer and full-screen menu; hovers are black |

The logo's red A disappears on the red header, so Apex Red Header needs a different logo set as the Site Logo (see Setting up the site), such as an all-white version.

To add another, copy one of the files, change its `title` and colours, and keep all ten slugs. Each file must only contain colours, or WordPress lists it as a full style instead of a palette. Check text contrast for new colours (4.5:1 for normal text, 3:1 for large text).

## Fonts

Headings, buttons, the menu and the site title use **Barlow Condensed** (500, 600 and 700, plus 900 and 900 italic for the hero heading), loaded from `assets/fonts/` so nothing is fetched from Google. Body text stays on the system font. Barlow Condensed is under the SIL Open Font License, so it is free to use on the web.

The old theme used Qualy, declared without a font file, so it only showed on computers that had it installed. To use another font, add its `.woff2` files to `assets/fonts/` and change the `heading` entry and its `fontFace` list in `theme.json`.

## Not carried over from the old theme

- **Contact form** (`page-content.php`): it posted to a `bt_scf` AJAX handler that isn't in the theme. Use a form plugin on the Contact page instead.
- **Instagram feed** on the homepage: add the `[instagram-feed feed=1]` shortcode to the Home page with a Shortcode block.
- **Bootstrap, jQuery, Slick and the Font Awesome kit** loaded from CDNs: no longer needed. The Build'n'Bloom blocks replace the old custom carousel, item grid, tabs and background media styles. The Carousel block brings its own copy of Slick, and WordPress's jQuery, only on pages that use it.

## Apex hero pattern

Uses the Build'n'Bloom **Hero Video or Image** block. Insert it, then choose the showreel under the block's Background settings (a fallback image is recommended so something shows before the video loads). Until a video is chosen it shows on black.

Everything over the video is ordinary blocks inside the hero, so lines, buttons or a list can be added, moved or removed. The red label and the red word in the heading use `#ff4545`, a brighter red than the brand `#b70000`, which is too dark to read on black. A fade on the left and bottom keeps the text readable over a bright video.

The hero fills the screen below the header (never shorter than 620px), so the block's Height setting has no effect. The heading is heavy (900) italic capitals with the red word upright, the label has a short red line before it, and the buttons are small with wide letter spacing. All of this is in `style.css` rather than the pattern, so a hero already on a page picks it up.

**Watch the showreel** links to the full showreel on YouTube (`youtube.com/watch?v=Lqkbyx07yXw`) and plays it in a pop-up over the page, as on the old site. Any button whose link is a YouTube or Vimeo video does the same, anywhere on the site, so to change the video just change the button's link. The pop-up closes with the × button, the Escape key or a click outside the video, which stops the video. Without JavaScript, or with Ctrl/Cmd-click, the link opens the video on YouTube. This is `assets/js/video-modal.js` and the "Video pop-up" section of `style.css`.

## Apex trusted by pattern

The slim strip that goes straight under the hero: "Trusted by" on the left with a thin line after it, then a slider of client logos across the rest of the row (six at a time, four on tablets, three on phones). On phones the label sits above the logos. The logo slider is a Carousel block, so logos are added, removed or relinked in its slides.

## Apex stats bar pattern

Goes under the Trusted by strip: three numbers side by side, each with a short label in small capitals, and thin lines between them. On phones they stack. The numbers are ordinary paragraphs, so they're edited in place; the red + or % is superscript (select it and choose Superscript from the text options). The figures (10+ years, 100+ brands, 200% average social engagement uplift) come from the homepage concept, so check them before going live.

When the bar scrolls into view, each number counts up from 0 over about 1.6 seconds, slowing towards the end (`assets/js/count-up.js`). Only the digits change, so the red + or % stays put, and words or commas around a number (e.g. "Over 1,200") are kept. Without JavaScript, or for visitors who have reduced motion turned on, the numbers just show as written. The script only loads on pages that have a stats bar.

The logos are linked from the current site's media library (`apex-media.uk/wp-content/uploads/…`), which stays in place when this theme replaces the old one. If the site moves, re-choose them in each slide's settings. They are white artwork, so keep the band dark. Links from the logos to the case studies are filled in with the site's address when the pattern is inserted.

## Apex what we do pattern

"What we do" heading with an intro underneath, then four service cards in an Item Grid (4 across on desktop, 2 on tablets, 1 on phones). Each card is a Grid Card with a title, a line of text and a link; the whole card is clickable. The red numbers (01, 02…) and "Find out more →" are added by `style.css`, so they stay in order when cards are added, removed or moved. "Find out more" only shows on cards with a link. The cards and the intro's "tell us the goal" link go to `/services/` and the contact section on this site.

## Apex full-service production pattern

Goes under What we do (with no gap, so they read as one section): the red "What we do" label, "Full-Service Production" and the intro one under another, then four services, each with a photo, a title and a short description, and "See all services" at the end.

On screens 861px and wider, the photos show in one large frame with white viewfinder corners, to the left of the list. The frame stays in view while the list scrolls past. The service crossing the middle of the screen is at full strength and its photo fades in; the others are dimmed. On phones, and without JavaScript, each service shows its own photo above its title instead. The editor shows it that way too.

The frame is built from the services' own photos (`assets/js/fullservice.js`), so to change a photo, change the image in that service. Services can be added or removed: the frame follows. The photos are from the current Apex site.

## Apex strategy statement pattern

Goes after Full-service production: a dark band with thin lines above and below, a small heading ("Strategy first. Camera second.") and one big statement in the hero heading's heavy italic capitals, ending on a red "works.", then a short description in lighter text.

As the statement scrolls up the screen its words light up one after another, from dim to full white, all lit by the time it's a little above the middle (`assets/js/strategy.js`). Without JavaScript, or for visitors with reduced motion turned on, it just shows at full strength, as it does in the editor. The heading and statement are ordinary blocks, edited in place; the red word is a highlight (select it and use Highlight in the text options).

## Apex our work pattern

"Recent projects" with "View the full portfolio" to its right (under it on phones), then six photo tiles in an Item Grid laid out as a mosaic: rows of three tiles of different widths (5, 4 and 3 twelfths, then 3, 5 and 4), the second row a little shorter, with rounded corners. Below 861px the tiles are full width, one under another, and phones show only the first four. Each tile is a Grid Card: the photo, the client as the title, and a line on the type of work, over the bottom of the photo, which is darkened there; the text lifts a little on hover. **Bold text in a tile's text is shown as the red result label** (e.g. "135,000+ YouTube views"): put it on a new line (Shift+Enter) and make it bold. On wider tiles the label sits to the right of the text, on narrower ones under it. The mosaic follows the tiles' order, so moving a tile changes its size.

As the tiles scroll into view, each one wipes up into place, uncovered from the bottom while rising a little, the tiles in a row one just after another. Tiles already on screen when the page loads, or skipped past, just show. The photos also have a parallax: each is 18% taller than its tile and moves up a little more slowly than the page as it scrolls, so it seems to sit behind the tile. Both are `assets/js/work.js`. Without JavaScript, or for visitors with reduced motion turned on, the tiles just show with still photos, as in the editor. Placed straight after What we do or Full-service production, the space between them is removed so they read as one section.

The photos are the 1024px versions from the current site's media library, like the logos in the trusted by pattern. Each tile links to its case study on this site.

## Services page

**To make it:** add a page with the address `services` (the homepage links to it), choose the **Apex Services page** pattern and the **Page with contact form (full width)** template.

**Service rows:** duplicate, remove or reorder rows and the photos keep alternating sides. The photos wipe in and move as in Our work. To change which part of a photo shows, set its focal point in the Image settings. Each row has an anchor to link straight to it: `/services/#video-production`, `#photography`, `#social-media` and `#strategy`.

**One shoot, every format:** each project is a group with its name and three photos, all shown one under another in the editor. On the site the names become buttons and one project shows at a time. To add one, duplicate a group and change its name and photos. The same photo can be used for all three: set a different focal point for each crop.

## About page

**To make it:** add a page with the address `about`, choose the **Apex About page** pattern and the **Page with contact form (full width)** template.

**Team:** to add someone, duplicate a person and change the photo, name, role and bio. Three fit in a row on desktop and more wrap onto the next. Photos are cropped nearly square: set the focal point in the Image settings if a head is cut off.

## Projects and the Portfolio page

Projects come from the **Apex Projects** plugin (`plugins/apex-projects`), kept separate from the theme so they aren't lost if the theme changes.

**To add a project:** Projects → Add New. Enter the client as the title, set the Main photo, tick the Project types, fill in the Project details and Client panels, add the sections it has content for and publish. It then appears on the Portfolio page, newest first (by publish date), and gets its own page at `/portfolio/project-name/`.

**Project pages** change with what each project has. Everything in the two panels is optional, and anything left empty isn't shown. The one-line description and result only show on the project's tiles, not on its own page:

- **Main film link** (YouTube or Vimeo): the page opens with the title and then the film, large. Without a film it opens with a full-width photo and the title over it.
- **Header photo or film cover**: used at the top instead of the main photo.
- **Client logo and website**: shown in a row under the title. The logo links to the website too. Pages are black, so a dark logo can be shown all white or on a white background. Crop logo files close to the logo.

**Sections** are under Patterns → Apex project sections. **Project page: photo-led** and **Project page: film-led** add several at once; delete the ones that aren't needed.

| Section | For |
| --- | --- |
| Project introduction | Opening text, with a "What we did" list |
| Project films | One or more films side by side, using the Film block. Without a cover photo a film uses the main photo |
| Project photo mosaic | Any number of photos, big and small |
| Project photo strip | Five or more landscape photos that slide sideways as the page scrolls (swipe on phones) |
| Project brief, solution and results | A row for each, with a large heading beside the text, and up to three numbers that count up in the results |
| Project result | One very big number that counts up |
| Project quote | A client's quote, with its best line very large |
| Project behind the scenes | One photo beside a heading and sentence |

Photos in a mosaic or strip open full screen when clicked. The header and Film blocks are in the plugin (`blocks.php`), their styles in this theme.

**To make the Portfolio page:** add a page with the address `portfolio`, choose the **Apex Portfolio page** pattern and the **Page with contact form (full width)** template. The project type links go to `/portfolio/`, so the address matters.

The filter buttons list every type that has a project, in alphabetical order. A filtered view can be linked to, e.g. `/portfolio/?type=film`. The grid shows up to 100 projects, in rows of two, three and two tiles; a last row that isn't full stretches to fit. The tiles use the same wipe and parallax as Our work.

**The contact section** at the end of these pages is a template part, so editing it once (Appearance → Editor → Patterns → Contact section) changes it on every project and every page using that template. The homepage has its own copy, in the page itself.

The homepage's Our work section is still edited by hand.

## Apex testimonials pattern

"Don't take our word for it": three reviews in a Carousel of Review Items. All three show on desktop, two on tablets and one on phones, with dots to swipe between them. The section is a slightly lighter band with a thin line above. Each review has a thin line above it, then the quote, then a small square photo beside the person's name (in the heading font), role and a "See the project →" link to the case study. The people line up along the bottom of the row however long the quotes are. The photo is cropped around the focal point set in the review's Image settings (set to the face for these photos); without a photo the name starts at the left. In the person's name and role (the Review Item's author), the bold part is the name and the line after it (Shift+Enter) is the role. A company, if one is filled in, shows small above the quote.

The reviews are single sentences from the testimonials on the Van Haven, Autobead and The Lost Foundry case studies. The photos are the portraits from the current homepage (576px versions, linked from its media library).

## Apex contact pattern

The page's closing section: the red "Work With Us" label, "Ready to make something great?", a line promising a reply within 24 hours, and the phone number, email and studio, with the enquiry form beside them. On phones the form sits underneath. The bold word in each contact line is its label. The section has the anchor `contact`. Every "Start a project" (header, hero and footer) goes to the contact section on the page being viewed, or to the homepage's if the page doesn't have one, so keep this pattern on the homepage. Use only one per page: pages with the **Page with contact form** template already have it. The page glides down to it and stops just below the sticky header.

The form is the **Contact Form 7** form titled **Apex enquiry**, so the form must keep that title. To set it up, add a new form under Contact → Add New, title it `Apex enquiry` and replace its Form tab with:

```
<div class="apex-form">
<label>Name [text* your-name autocomplete:name]</label>
<label>Email [email* your-email autocomplete:email]</label>
<label>Company [text your-company autocomplete:organization]</label>
<label>What do you need? [select your-need "Not sure yet" "Brand film" "Social content" "Event or launch" "Product or commercial"]</label>
<label class="apex-form__full">Tell us about the project [textarea* your-message x4]</label>
<div class="apex-form__full">[turnstile theme:dark]</div>
<div class="apex-form__full">[submit "Send enquiry"]</div>
</div>
```

On the Mail tab, set **To** to `contact@apex-media.uk`, **Subject** to `New enquiry from [your-name]`, **Additional headers** to `Reply-To: [your-email]`, and list the fields in the **Message body**:

```
Name: [your-name]
Email: [your-email]
Company: [your-company]
What they need: [your-need]

[your-message]
```

Fields wrapped in `apex-form__full` span both columns. Before launch, set up an SMTP plugin so email is delivered reliably, and send a test enquiry.

**Spam:** the `[turnstile theme:dark]` line places Cloudflare Turnstile's check above the button. It shows nothing until Turnstile is set up:

1. In a free Cloudflare account, go to Turnstile → Add widget, enter the site's domain, and choose **Managed** mode.
2. In WordPress, go to Contact → Integration → Cloudflare Turnstile → Setup Integration, and paste in the site key and secret key.

If the form is missing the `[turnstile]` line, Contact Form 7 adds the check above the form instead, outside the dark box.

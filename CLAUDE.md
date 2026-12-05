# Responsive Carousel for Elementor — Free Plugin

## Identity
- **Plugin name:** Responsive Carousel for Elementor
- **Slug:** `responsive-owl-carousel-elementor`
- **Version:** 1.2.4
- **Text domain:** `responsive-owl-carousel-elementor`
- **PHP namespace:** `CarouselElementor` (main); `CarouselElementor\Widgets` (widget class)
- **Entry file:** `owl-carousel-elementor.php`

## Status
- Live on WP.org: `responsive-owl-carousel-elementor`
- Pro counterpart slug: `responsive-carousel-elementor-pro`

## Requirements
- WordPress 6.5+
- PHP 7.4+
- Elementor 3.16.0+ (tested to 4.0.8)
- No other premium/external dependencies

## Constraints
- Must follow WP.org plugin guidelines
- No premium/external dependencies in the free plugin
- Pro must be a strict superset — never break free's public API (constants, filters, helper functions)
- PHP 7.4 compat: do not use `str_starts_with`, `str_contains`, `match` — use `strpos() === 0`, `strpos() !== false`, `switch`

---

## Known Issues & Incomplete Areas

| Area | Status | Notes |
|---|---|---|
| `src/admin/js/index.js` | Stub | Reserved for future WP admin page scripts; not enqueued yet |
| Admin CSS (`src/admin/scss/index.scss`) | Unused | Exists but webpack entry commented out; not compiled or loaded |
| `Widget::register_controls()` | Empty stub | Hook commented out in `init()`; no custom controls registered |
| `rce_is_woocommerce_active()` | Dead code | Defined in helpers.php, never called; future WooCommerce layout prep |
| `image` layout styles | None | No style selector shown; `rce_get_carousel_layout_styles('image')` returns `[]`; silently falls back to `one` |
| `pro.js` setTimeout workaround | Commented out | Had a timing fix for async option rendering; marked `// Todo: improve` |
| `rce_icons_control()` default | Changed | Default icon changed from FA5 `fas fa-star` to `eicons/eicon-star` — no FA enqueue dependency |
| Quote icon default | Changed | Was FA4 `fa fa-quote-left`; now FA5 `solid/fas fa-quote-left` (both in `carousel-widget.php` control + `templates/quote.php` fallback) |
| Image placeholder on frontend | Fixed | `rce_get_img_with_size()` now renders plain `<img>` when no attachment ID but URL present (covers Elementor placeholder + external URLs) |

---

## File Structure

```
owl-carousel-elementor.php      Entry point: constants, boot hook, activation/update
index.php                       Empty silence file (WP.org requirement)
uninstall.php                   Deletes rce_version, rce_installed DB options

includes/
  Widget.php                    CarouselElementor\Widget singleton — Elementor compat check,
                                widget registration, custom image sizes
  widgets/
    carousel-widget.php         CarouselElementor\Widgets\Carousel_Widget — all controls + render()
  helpers.php                   Global helper functions (rce_* prefix)
  controls.php                  Elementor control wrapper functions (rce_*_control)

templates/
  basic/one.php                 Basic layout template
  image/one.php                 Image-only layout template
  testimonial/one.php           Testimonial style 1
  testimonial/two.php           Testimonial style 2
  testimonial/three.php         Testimonial style 3
  testimonial/four.php          Testimonial style 4
  team/one.php                  Team style 1
  team/two.php                  Team style 2
  thumbnail.php                 Partial: image with optional lightbox
  content.php                   Partial: content text
  title.php                     Partial: title with HTML tag
  subtitle.php                  Partial: subtitle with HTML tag
  quote.php                     Partial: quote icon
  rating.php                    Partial: star rating
  social.php                    Partial: social icon links

src/
  frontend/js/index.js          Owl Carousel init via elementorFrontend hooks
  frontend/scss/index.scss      Global frontend CSS
  frontend/scss/parts/          Per-layout SCSS (basic, image, team, testimonial)
  admin/js/index.js             Admin JS entry (imports parts)
  admin/js/editor.js            Elementor editor integration entry
  admin/js/parts/layout.js      Hides repeater fields per layout; live preview sync; auto image size
  admin/js/parts/pro.js         Disables "Pro Only" select options in editor panel
  admin/scss/index.scss         Admin CSS
  vendor/owl.carousel/          Owl Carousel 2.3.4 source
  vendor/animate.css/           animate.css 3.7.0 source

build/                          Webpack output (committed; served to browser)
  frontend/js/index.js
  frontend/css/index.css        + per-layout CSS + RTL variants
  admin/js/index.js
  admin/js/editor.js
  vendor/owl.carousel/
  vendor/animate.css/
```

---

## Constants (defined in entry file)

| Constant | Value |
|---|---|
| `RCE_VERSION` | `'1.2.4'` |
| `RCE_FILE` | `__FILE__` |
| `RCE_PATH` | `plugin_dir_path(__FILE__)` |
| `RCE_PATH_INC` | `RCE_PATH . 'includes/'` |
| `RCE_TEMPLATES` | `RCE_PATH . 'templates/'` |
| `RCE_URL` | `plugin_dir_url(__FILE__)` |
| `RCE_BUILD_URL` | `RCE_URL . 'build/'` |
| `RCE_FIELD_PREFIX` | `'carousel_'` |

Pro plugin adds `RCE_VERSION_PRO` and `RCE_TEMPLATES_PRO`.

---

## Boot Sequence

1. `plugins_loaded` → `rce_carousel()` — requires helpers, controls, Widget; calls `Widget::instance()`
2. `elementor/init` → `Widget::init()` → hooks `elementor/widgets/register`
3. `elementor/widgets/register` → registers `Carousel_Widget`
4. `init` → `Widget::i18n()` loads text domain
5. `after_setup_theme` → registers custom image sizes

---

## Layouts & Styles

Free layouts registered in `rce_get_carousel_layouts()`:
- `basic` — styles: `one`
- `image` — no per-style selector (single template)
- `testimonial` — styles: `one`, `two`, `three`, `four`
- `team` — styles: `one`, `two`

Pro-only placeholders shown in free (disabled in UI):
- Layout: `dynamic`
- Testimonial styles: `bubble`, `split`, `card`
- Team styles: `circle`, `horizontal`, `card`

Pro stub labels use plain dashes: `Bubble - Pro Only -` (not em dashes).  
Stubs auto-hide when pro is active (`rce_is_pro_active()` returns true → merged array excludes stubs).  
In dev, `RCE_VERSION_PRO = time()` → pro always active → stubs never visible in dev env.

---

## Template Loading (`rce_get_template_part`)

Lookup order for each template:
1. Theme override: `get_template_directory()/rce/{folder}/{file}.php`
2. Pro templates: `RCE_TEMPLATES_PRO/{folder}/{file}.php` (if `RCE_TEMPLATES_PRO` defined)
3. Free templates: `RCE_TEMPLATES/{folder}/{file}.php`

Filter `rce_locate_template` allows final path override.

Render path in `Carousel_Widget::render()`:
- Validates layout against `rce_get_carousel_layouts()` keys (path traversal guard)
- Validates style against `rce_get_carousel_layout_styles()` keys
- Resolves to `templates/{layout}/{style}.php`

---

## Widget Controls Summary

**Content tab — Items section:**
- Layout selector (basic/image/testimonial/team + pro stubs)
- Style selector (conditional on layout)
- Repeater: title, subtitle, content (textarea), image (media), rating (1–5), item URL, 4 social icons + links
- Options tab: image size, items count (responsive), slide-by (responsive), equal height, RTL, entry/exit animation (1-item only), autoplay + timeout + hover-pause, slide speed, rewind, loop (responsive), show nav (responsive), show dots (responsive), mouse drag, touch drag, lazy load, lightbox + title/description/editor-mode, auto height (1-item only)

**Style tab sections** (via `rce_common_controls_section`):
- Items (`.item`) — align, border, box shadow, border radius, padding, gap, background, hover animation
- Title (`.owl-title`) — tag, color, typography, margin
- Sub Title (`.owl-subtitle`) — same
- Content (`.owl-content`) — same + hide toggle
- Image (`.owl-thumb img`) — size, border, border radius, padding, hide
- Rating icon (`.owl-rating-icon`) — icon, font size, color
- Quote icon (`.owl-quote-icon`) — icon, font size, color, hide
- Social icon (`.owl-social-icon a`) — font size, color, hover color, background, hover background, border, border radius, padding, size, hover animation
- Navigation (`.owl-nav i`) — background, typography, color, padding, margin
- Bullets (`.owl-dot span`) — background, size

---

## JS Architecture

**Frontend (`build/frontend/js/index.js`):**
- Registers `WidgetOwlCarouselHandler` via `elementorFrontend.hooks.addAction('frontend/element_ready/owl-carousel-elementor.default', ...)`
- Reads `data-options` JSON from `.js-rce-carousel` element
- Responsive breakpoints: 0px (mobile), 768px (tablet), 1024px (desktop)
- Nav icons use Elementor icon classes (`eicon-chevron-left/right`)

**Editor (`build/admin/js/editor.js`):**
- Hooks `panel/open_editor/widget/owl-carousel-elementor`
- `layout.js`: hides repeater fields with `js_hide_on_layout_{layout}` class, live-previews text changes, auto-switches image size on layout change
- `pro.js`: finds options containing "pro only"/"coming soon" text and sets `disabled=true`
- `rceEditor.is_pro` localized var exposes pro status to JS

---

## CSS Strategy

- Layout-specific CSS injected inline via `rce_inline_style($layout)` at render time (once per request; deduped by static array; AJAX-safe with unique IDs)
- `@charset "UTF-8"` stripped to avoid WP Rocket conflicts
- Global `index.css` loaded as registered stylesheet dependency
- RTL variants compiled separately (`*-rtl.css`)

---

## Custom Image Sizes

| Handle | Width | Height | Crop |
|---|---|---|---|
| `owl_elementor_thumbnail` | 600 | 450 | no |
| `owl_elementor_team` | 350 | 450 | yes |
| `owl_elementor_testimonial` | 100 | 100 | yes |

Image size auto-switches in editor when layout changes (via `layout.js`).

---

## Pro Integration Pattern

- Detect pro: `rce_is_pro_active()` — checks `defined('RCE_VERSION_PRO')`
- Detect pro with version guard: `rce_is_pro_active('1.2.4')` — also checks free version
- Pro must define `RCE_VERSION_PRO` and `RCE_TEMPLATES_PRO`
- Missing `RCE_TEMPLATES_PRO` when pro active triggers `_doing_it_wrong()`
- Template path from `rce_locate_template` filter validated via `realpath()` against allowed roots (free templates, pro templates, theme override dir) — paths outside these are rejected
- Pro extends free via action/filter hooks only — free never `require`s pro

**Full pro API contract (all hooks, helpers, constants):** see `../CLAUDE.md`

**Deprecated filter migration** (1.2.4):
- `owce_layouts` → `rce_layouts`
- `owce_social_icons` → `rce_social_icons`

---

## DB Options

| Option | Purpose |
|---|---|
| `rce_installed` | Unix timestamp of first install |
| `rce_version` | Installed version (used for update migrations) |

Uninstall deletes both. Migration from legacy `owce_*` options runs on `plugins_loaded`.

---

## Build System

- `@wordpress/scripts` (webpack) via `wp-scripts build` / `wp-scripts start`
- `webpack.config.js` extends `@wordpress/scripts` default config
- Adds `copy-webpack-plugin` to copy `src/vendor/**` → `build/vendor/**`
- Adds `webpack-remove-empty-scripts` to strip empty JS files from CSS-only entries
- Per-layout SCSS compiled to separate CSS files for targeted inline injection

---

## Field Prefix Convention

All Elementor control IDs use prefix `carousel_` (`RCE_FIELD_PREFIX`).  
Inside a `Repeater` instance, `rce_get_field_prefix()` returns `''` (no prefix for repeater fields).  
`Carousel_Widget::FIELD_PREFIX` class constant also holds `'carousel_'` for local reference.

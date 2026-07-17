# WP 7.1 Font Awesome Icons (demo)

A minimal demo plugin for the **custom icon registration API** targeted for **WordPress 7.1**. It registers a `font-awesome` icon *collection* and a handful of Font Awesome Free icons, which then appear in the core **Icon block** (`core/icon`) picker.

> ⚠️ **Beta.** These APIs landed in **Gutenberg 23.6** and are targeted for WordPress 7.1. Stable Gutenberg on wordpress.org is still 23.5.3, so the blueprint pins the **23.6 RC** zip. Function and class names may still change before GA. Don't use this in production yet.
>
> Verified working on WordPress 7.0.2 + Gutenberg 23.6.0-rc.1.

## What it demonstrates

- `wp_register_icon_collection( $slug, $args )` — create a named set (label + description).
- `wp_register_icon( $icon_name, $args )` — register an icon as `collection/icon-slug` with a `label` and either a `file_path` or inline `content`.
- `wp_get_icon( $name, $args )` — render a registered icon's SVG server-side (used here by a `[fa_icon]` shortcode).

Icons always belong to exactly one collection and are identified as `{collection-slug}/{icon-slug}` (e.g. `font-awesome/heart`). The core collection is `core/`.

## Try it in WordPress Playground

**▶ [Try it in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ryanwelcher/registering-custom-icons-7-1/trunk/blueprint.json)** — opens a live site with Gutenberg 23.6 RC and this plugin already active, on a demo page with a few Font Awesome icons placed. Insert an **Icon block**, click **Browse icons**, and the "Font Awesome" collection sits alongside the core icons.

The link points at [`blueprint.json`](./blueprint.json), which installs Gutenberg 23.6 RC (the 7.1 icon API isn't in stable Gutenberg yet) and this plugin from [`wp71-fontawesome-icons.zip`](./wp71-fontawesome-icons.zip).

> The blueprint installs the plugin from the committed `wp71-fontawesome-icons.zip`, so **rebuild that zip whenever the plugin changes** (it must contain a top-level `wp71-fontawesome-icons/` folder):
>
> ```bash
> rm -rf build && mkdir -p build/wp71-fontawesome-icons
> cp wp71-fontawesome-icons.php build/wp71-fontawesome-icons/
> cp -r icons build/wp71-fontawesome-icons/
> ( cd build && zip -rq ../wp71-fontawesome-icons.zip wp71-fontawesome-icons -x '*.DS_Store' )
> rm -rf build
> ```
>
> The Playground link reads from raw GitHub, so the updated `blueprint.json` and zip must be pushed to `trunk` for it to reflect changes.

## Manual install

1. Install and activate the **Gutenberg plugin** (23.6 or newer).
2. Copy this folder to `wp-content/plugins/` and activate it.
3. Insert an **Icon block** and pick a Font Awesome icon, or use the shortcode:
   `[fa_icon name="font-awesome/heart" label="I heart WordPress"]`

Sample block markup:

```html
<!-- wp:icon {"icon":"font-awesome/heart"} /-->
```

## Adding your own icons

Drop an `.svg` into `/icons`, then add a `slug => label` entry to the `$icons` array in `wp71-fontawesome-icons.php`. The `label` is what the picker search matches on (there is no separate per-icon `keywords` field in the current build).

## Licensing

The bundled icons are from **Font Awesome Free** and are licensed **CC BY 4.0** (https://fontawesome.com/license/free). The attribution comment is preserved inside each SVG. Plugin code is GPL-2.0-or-later.

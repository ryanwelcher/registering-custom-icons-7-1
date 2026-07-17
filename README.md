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

The 7.1 APIs come from the Gutenberg plugin, so the blueprint installs Gutenberg and activates this plugin. Run from the plugin folder with the CLI so the local files are mounted:

```bash
npx @wp-playground/cli@latest server \
  --mount=.:/wordpress/wp-content/plugins/wp71-fontawesome-icons \
  --blueprint=./_playground/blueprint.json
```

Then add an **Icon block** and open the picker — the "Font Awesome" collection is listed alongside the core icons.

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

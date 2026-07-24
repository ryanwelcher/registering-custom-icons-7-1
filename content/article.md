# Registering custom icons for the Icon block in WordPress 7.1

WordPress 7.0 gave us the Icon block. It ships with the full library of core WordPress icons, a nice picker, and server-side rendering. The one thing it didn't give us was a way to add our own icons. The namespace was hardcoded to `core/`, so if you wanted your brand's icon set in that picker, you were out of luck.

WordPress 7.1 fixes that. There's now a proper registration API: you create a *collection*, register icons into it, and they show up in the Icon block picker right alongside the core set. Let's wire one up.

A heads-up before we start: this is landing in 7.1, and at the time of writing it lives in the Gutenberg plugin (23.6+), not a stable WordPress release yet. The function names are stable enough to build on, but treat them as beta — I'll flag the gotchas at the end.

## The mental model: collections and icons

Two concepts, and they're both small.

- A **collection** is a named set of icons. Think "Font Awesome", "Material Icons", or "My Brand". The core icons live in a collection with the slug `core`.
- An **icon** always belongs to exactly one collection, and it's identified by `collection-slug/icon-slug` — for example `core/star` or `font-awesome/heart`.

You register the collection first, then register icons into it. That's the whole shape of the API.

## The minimal example

Here's the smallest thing that works: one collection, one icon, registered on `init`.

```php
add_action(
	'init',
	function () {
		wp_register_icon_collection(
			'font-awesome',
			array(
				'label'       => __( 'Font Awesome', 'my-plugin' ),
				'description' => __( 'A sample set of Font Awesome Free icons.', 'my-plugin' ),
			)
		);

		wp_register_icon(
			'font-awesome/heart',
			array(
				'label'   => __( 'Heart', 'my-plugin' ),
				'content' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M47.6 300.4L228.3 469.1c7.5 7 17.4 10.9 27.7 10.9s20.2-3.9 27.7-10.9L464.4 300.4c30.4-28.3 47.6-68 47.6-109.5v-5.8c0-69.9-50.5-129.5-119.4-141C347 36.5 300.6 51.4 268 84L256 96 244 84c-32.6-32.6-79-47.5-124.6-39.9C50.5 55.6 0 115.2 0 185.1v5.8c0 41.5 17.2 81.2 47.6 109.5z"/></svg>',
			)
		);
	},
	20
);
```

A few things worth calling out:

- `wp_register_icon_collection( $slug, $args )` needs a `label`. The `description` is optional.
- `wp_register_icon( $name, $args )` takes the fully namespaced name — `font-awesome/heart`, not just `heart`. Name it after a collection you've registered so it lands in the right group in the picker.
- The `label` on the icon is required. It's also what the picker searches on, so make it descriptive.
- I registered on `init` at priority `20`. The core collection registers at priority `0`, so registering after that keeps your collection and its icons in a sensible order.

Activate the plugin, drop an Icon block on a page, open the picker, and there's your Font Awesome collection with a heart in it.

## Loading icons from files

Inlining SVG markup is fine for one icon. For a real set it gets ugly fast. Instead of `content`, you can pass a `file_path` and let WordPress read the SVG off disk — this is exactly how the core icons are registered.

Drop your SVG files into an `/icons` directory and loop over them:

```php
add_action(
	'init',
	function () {
		$collection = 'font-awesome';

		wp_register_icon_collection(
			$collection,
			array(
				'label'       => __( 'Font Awesome', 'my-plugin' ),
				'description' => __( 'A sample set of Font Awesome Free icons.', 'my-plugin' ),
			)
		);

		// slug => human-readable label.
		$icons = array(
			'github'    => __( 'GitHub', 'my-plugin' ),
			'x-twitter' => __( 'X (Twitter)', 'my-plugin' ),
			'wordpress' => __( 'WordPress', 'my-plugin' ),
			'heart'     => __( 'Heart', 'my-plugin' ),
			'star'      => __( 'Star', 'my-plugin' ),
			'mug-hot'   => __( 'Hot Mug', 'my-plugin' ),
		);

		$icons_dir = plugin_dir_path( __FILE__ ) . 'icons/';

		foreach ( $icons as $slug => $label ) {
			wp_register_icon(
				$collection . '/' . $slug,
				array(
					'label'     => $label,
					'file_path' => $icons_dir . $slug . '.svg',
				)
			);
		}
	},
	20
);
```

It's `content` **or** `file_path` — one or the other, never both. If you set neither, or both, the icon won't register.

Six icons, one collection, and the whole thing is data-driven. Adding a seventh is now a matter of dropping a file in the directory and adding a line to the array.

## Rendering an icon yourself

The Icon block renders icons for you, but you'll often want one in your own templates or blocks. WordPress 7.1 ships `wp_get_icon()` for exactly that — give it a registered name and it returns the SVG markup.

Here's a tiny shortcode that renders any registered icon:

```php
add_shortcode(
	'fa_icon',
	function ( $atts ) {
		$atts = shortcode_atts(
			array(
				'name'  => 'font-awesome/heart',
				'label' => '',
			),
			$atts,
			'fa_icon'
		);

		return wp_get_icon(
			$atts['name'],
			array( 'label' => $atts['label'] )
		);
	}
);
```

Now `[fa_icon name="font-awesome/heart" label="I heart WordPress"]` prints the SVG.

One nice detail: `wp_get_icon()` normalizes the output for you. It injects `width` and `height` of `24`, sets `focusable="false"`, and handles accessibility based on the `label` argument. Pass a `label` and it adds an `aria-label`; leave it empty and it marks the SVG `aria-hidden="true"` so screen readers skip the decoration. You get sensible, accessible output without thinking about it.

## Gotchas

A handful of things that'll trip you up.

- **You need Gutenberg 23.6 or newer, and it's not in core yet.** The registration API landed in Gutenberg 23.6 (the current stable version on WordPress.org, released 22 July 2026), and it is *not* in a stable WordPress release — not 7.0, nothing you can download from WordPress.org core today. Most sites don't run the Gutenberg plugin, so ship this unguarded and it does nothing for them at best, and fatals at worst. Guard your code with `if ( function_exists( 'wp_register_icon' ) )` so it fails quietly on older setups, and drop the guard once 7.1 ships.
- **Register the collection first.** Register the collection before the icons that belong to it, so everything is in place when the picker builds its list. (The `init` priority ordering above handles this for you.)
- **`label` is required, and it's your search field.** There's no separate `keywords` field on an icon in this build. The picker searches on the name and the label, so a vague label makes your icon hard to find.
- **Namespacing is strict.** Icon names must be `collection-slug/icon-slug` — lowercase, one slash. `font-awesome/heart` works; `heart` or `Font Awesome/Heart` won't.
- **SVGs get sanitized.** Registered SVG content is run through sanitization, so anything that isn't valid, safe SVG markup gets stripped or rejected. Keep your source SVGs clean.
- **Names may still shift.** This is beta. I don't expect big changes, but pin your testing to a specific Gutenberg version and re-check against the final 7.1 dev note before you ship.

## Try it in WordPress Playground

Because this needs the Gutenberg plugin, the quickest way to poke at it is a Playground blueprint that installs Gutenberg, activates this plugin, and drops you on a page with a few icons already placed. This repo ships one at [`blueprint.json`](../blueprint.json), so you can launch it in one click:

**▶ [Try it in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ryanwelcher/registering-custom-icons-7-1/trunk/blueprint.json)**

Insert an **Icon** block, open the picker, and the "Font Awesome" collection is sitting there alongside the core WordPress icons.

Prefer to run it locally against your own plugin folder? Point the Playground CLI at it with your own blueprint:

```bash
npx @wp-playground/cli@latest server \
  --mount=.:/wordpress/wp-content/plugins/my-plugin \
  --blueprint=./blueprint.json
```

## What's coming next

The registration API is the foundation, and there's more being built on top of it — a reusable `IconPickerModal` component so blocks other than the Icon block can offer an icon picker, optional links on icons, and making the hardcoded icons in blocks like Navigation and Details swappable through this same API. The collection model is deliberately set up to grow.

For now, the win is simple: your icons, in the picker, rendered server-side, with three functions.

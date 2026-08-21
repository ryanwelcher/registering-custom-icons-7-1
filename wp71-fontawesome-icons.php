<?php
/**
 * Plugin Name:       WP 7.1 Font Awesome Icons
 * Description:       Demo plugin: registers a custom icon collection and icons for the Icon block using the WordPress 7.1 icon registration API.
 * Version:           1.0.0
 * Requires at least: 7.1
 * Tested up to:      7.1
 * Requires PHP:      7.4
 * Author:            Ryan Welcher
 * License:           GPL-2.0-or-later
 * Text Domain:       wp71-fa-icons
 *
 * The icon registration API (wp_register_icon_collection(), wp_register_icon(),
 * wp_get_icon()) shipped in WordPress 7.1 core, so no Gutenberg plugin is needed.
 * The bundled Font Awesome Free icons are licensed CC BY 4.0 — see README.md.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the icon collection and its icons.
 *
 * Icons must belong to a collection, and the collection has to be registered
 * first. Every icon is identified as "{collection-slug}/{icon-slug}".
 */
add_action(
	'init',
	static function () {
		// `Requires at least: 7.1` blocks activation on older sites, but guard anyway
		// in case the file is copied in by hand.
		if ( ! function_exists( 'wp_register_icon_collection' ) || ! function_exists( 'wp_register_icon' ) ) {
			return;
		}

		$collection = 'font-awesome';

		wp_register_icon_collection(
			$collection,
			array(
				'label'       => __( 'Font Awesome', 'wp71-fa-icons' ),
				'description' => __( 'A sample set of Font Awesome Free icons.', 'wp71-fa-icons' ),
			)
		);

		// slug => human-readable label. The label is what the picker searches on,
		// so make it descriptive (there is no separate per-icon keywords field yet).
		$icons = array(
			'github'    => __( 'GitHub', 'wp71-fa-icons' ),
			'x-twitter' => __( 'X (Twitter)', 'wp71-fa-icons' ),
			'wordpress' => __( 'WordPress', 'wp71-fa-icons' ),
			'heart'     => __( 'Heart', 'wp71-fa-icons' ),
			'star'      => __( 'Star', 'wp71-fa-icons' ),
			'mug-hot'   => __( 'Hot Mug', 'wp71-fa-icons' ),
		);

		$icons_dir = plugin_dir_path( __FILE__ ) . 'icons/';

		foreach ( $icons as $slug => $label ) {
			// Two ways to provide the SVG: a `file_path` (used here, mirrors core)
			// or inline `content`. Provide one or the other, never both.
			wp_register_icon(
				$collection . '/' . $slug,
				array(
					'label'     => $label,
					'file_path' => $icons_dir . $slug . '.svg',
				)
			);
		}
	},
	// Priority > 0 so the core collection (registered at priority 0) exists first.
	20
);

/**
 * Bonus: a tiny shortcode to prove server-side rendering via wp_get_icon().
 *
 * Usage: [fa_icon name="font-awesome/heart" label="I heart WordPress"]
 */
add_shortcode(
	'fa_icon',
	static function ( $atts ) {
		if ( ! function_exists( 'wp_get_icon' ) ) {
			return '';
		}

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

<?php
/**
 * Inline SVG icons.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the allowed tags for inline SVG output.
 *
 * @return array
 */
function storeglut_svg_kses() {
	return array(
		'svg'    => array(
			'viewbox'         => true,
			'viewBox'         => true,
			'aria-hidden'     => true,
			'fill'            => true,
			'stroke'          => true,
			'class'           => true,
			'xmlns'           => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'path'   => array(
			'd'              => true,
			'fill'           => true,
			'stroke'         => true,
			'stroke-width'   => true,
			'stroke-linecap' => true,
		),
		'circle' => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'   => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'fill'   => true,
			'stroke' => true,
		),
	);
}

/**
 * Returns the allowed HTML for snippets that mix post content tags and inline SVG.
 *
 * @return array
 */
function storeglut_allowed_html() {
	return array_merge( wp_kses_allowed_html( 'post' ), storeglut_svg_kses() );
}

/**
 * Returns the markup for an icon.
 *
 * @param string $name Icon key.
 * @return string
 */
function storeglut_icon( $name ) {
	$icons = array(
		'search'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>',
		'bag'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 12H6zM9 8V6a3 3 0 016 0v2"/></svg>',
		'eye'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>',
		'menu'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'user'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>',
		'phone'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2 1a11 11 0 005 5l1-2 5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>',
		'pin'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6-7-11a7 7 0 0114 0c0 5-7 11-7 11zM12 12a2 2 0 100-4 2 2 0 000 4z"/></svg>',
		'mail'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>',
		'truck'     => '<svg viewBox="0 0 36 36" aria-hidden="true"><path d="M3 10h18v15H3zM21 15h8l4 5v5H21zM9 28a3 3 0 100-.1M27 28a3 3 0 100-.1"/></svg>',
		'ret'       => '<svg viewBox="0 0 36 36" aria-hidden="true"><path d="M8 14h16a6 6 0 010 12H12M8 14l5-5M8 14l5 5"/></svg>',
		'sup'       => '<svg viewBox="0 0 36 36" aria-hidden="true"><path d="M6 20v-3a12 12 0 0124 0v3M6 20h4v8H6zM26 20h4v8h-4z"/></svg>',
		'lock'      => '<svg viewBox="0 0 36 36" aria-hidden="true"><rect x="7" y="16" width="22" height="15" rx="2"/><path d="M12 16v-4a6 6 0 0112 0v4"/></svg>',
		'generic'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9h16v11H4zM4 9l2-5h12l2 5M10 13h4"/></svg>',
		// Social icons.
		'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.2 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H8.5v3h2.6V21z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>',
		'x'         => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.2-8.2L1.9 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/></svg>',
		'pinterest' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 00-3.6 19.3c-.1-.8-.2-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.4 1.8-2.4.9 0 1.3.6 1.3 1.4 0 .9-.5 2.1-.8 3.3-.2 1 .5 1.8 1.5 1.8 1.8 0 3.1-1.9 3.1-4.6 0-2.4-1.7-4.1-4.2-4.1-2.9 0-4.5 2.2-4.5 4.4 0 .9.3 1.8.8 2.3.1.1.1.2.1.3l-.3 1.2c0 .2-.2.2-.4.1-1.3-.6-2.1-2.5-2.1-4 0-3.3 2.4-6.3 6.9-6.3 3.6 0 6.4 2.6 6.4 6 0 3.6-2.3 6.5-5.4 6.5-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.9 2.1-1.3 2.8A10 10 0 1012 2z"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.6 2.6 0 00-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.6 2.6 0 002.4 7.2 27 27 0 002 12a27 27 0 00.4 4.8 2.6 2.6 0 001.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 001.8-1.8A27 27 0 0022 12a27 27 0 00-.4-4.8zM10 15V9l5.2 3z"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Prints an icon.
 *
 * @param string $name Icon key.
 */
function storeglut_the_icon( $name ) {
	echo wp_kses( storeglut_icon( $name ), storeglut_svg_kses() );
}

/**
 * Returns the line-icon path for a product category slug.
 *
 * @param string $slug Category slug.
 * @return string SVG path data.
 */
function storeglut_category_icon_path( $slug ) {
	$paths = array(
		'chairs'    => 'M7 3v18M17 3v18M7 12h10M7 16h10M7 3h10',
		'tables'    => 'M3 8h18M5 8v12M19 8v12M8 8v5h8V8',
		'sofas'     => 'M3 11a2 2 0 014 0v3h10v-3a2 2 0 014 0v6H3zM5 9V7a2 2 0 012-2h10a2 2 0 012 2v2M5 17v2M19 17v2',
		'armchairs' => 'M5 10V6a2 2 0 012-2h10a2 2 0 012 2v4M3 12a2 2 0 014 0v2h10v-2a2 2 0 014 0v5H3zM6 17v3M18 17v3',
		'beds'      => 'M3 18V7M3 13h18v5M21 18v-4M7 10h4v3H7z',
		'storage'   => 'M5 3h14v18H5zM5 9h14M5 15h14M11 6h2M11 12h2M11 18h2',
		'rugs'      => 'M5 4h14v16H5zM8 7h8v10H8zM3 6v12M21 6v12',
		'lighting'  => 'M12 2v6M7 14a5 6 0 0110 0zM10 17a2 2 0 004 0',
		'stools'    => 'M6 7h12M8 7l-2 14M16 7l2 14M7 14h10',
		'decor'     => 'M9 3h6M10 3v3c-3 2-4 5-4 8a6 6 0 0012 0c0-3-1-6-4-8V3',
	);
	return isset( $paths[ $slug ] ) ? $paths[ $slug ] : 'M4 9h16v11H4zM4 9l2-5h12l2 5M10 13h4';
}

/**
 * Prints a category line icon.
 *
 * @param string $slug Category slug.
 */
function storeglut_the_category_icon( $slug ) {
	echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( storeglut_category_icon_path( $slug ) ) . '"/></svg>';
}

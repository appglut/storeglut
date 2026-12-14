<?php
/**
 * Accent, text and background colours.
 *
 * The stylesheet holds the default colours as CSS variables. When a colour is
 * changed in the Customizer, the variables that depend on it are overridden.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the colours the stylesheet uses when nothing is chosen.
 *
 * @return string[]
 */
function storeglut_color_defaults() {
	return array(
		'accent'     => '#5f7a61',
		'text'       => '#23261f',
		'background' => '#f4f2ed',
	);
}

/**
 * Splits a hex colour into red, green and blue.
 *
 * @param string $hex Colour such as #fff or #5f7a61.
 * @return int[]
 */
function storeglut_hex_to_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Blends one colour toward another.
 *
 * @param string $color  Starting colour.
 * @param string $other  Colour to blend toward.
 * @param float  $amount From 0 (unchanged) to 1 (all of the other colour).
 * @return string
 */
function storeglut_mix( $color, $other, $amount ) {
	$from = storeglut_hex_to_rgb( $color );
	$to   = storeglut_hex_to_rgb( $other );
	$rgb  = array();
	foreach ( $from as $i => $value ) {
		$rgb[] = (int) round( $value + ( $to[ $i ] - $value ) * $amount );
	}
	return sprintf( '#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2] );
}

/**
 * Relative luminance of a colour, as defined by WCAG.
 *
 * @param string $hex Colour.
 * @return float
 */
function storeglut_luminance( $hex ) {
	$channels = array();
	foreach ( storeglut_hex_to_rgb( $hex ) as $value ) {
		$value     /= 255;
		$channels[] = $value <= 0.03928 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Contrast ratio between two colours, from 1 to 21.
 *
 * @param string $first  Colour.
 * @param string $second Colour.
 * @return float
 */
function storeglut_contrast( $first, $second ) {
	$a = storeglut_luminance( $first ) + 0.05;
	$b = storeglut_luminance( $second ) + 0.05;
	return max( $a, $b ) / min( $a, $b );
}

/**
 * Returns the chosen colours, adjusted where needed so that text stays readable.
 *
 * The design is made for a light page: a dark background is lightened, and a
 * light text or accent colour is darkened.
 *
 * @return string[]
 */
function storeglut_colors() {
	$colors = array();
	foreach ( storeglut_color_defaults() as $key => $fallback ) {
		$value          = sanitize_hex_color( get_theme_mod( 'storeglut_' . $key . '_color', $fallback ) );
		$colors[ $key ] = $value ? storeglut_mix( $value, $value, 0 ) : $fallback;
	}

	for ( $i = 0; $i < 40 && storeglut_luminance( $colors['background'] ) < 0.75; $i++ ) {
		$colors['background'] = storeglut_mix( $colors['background'], '#ffffff', 0.1 );
	}
	for ( $i = 0; $i < 40 && storeglut_contrast( $colors['text'], $colors['background'] ) < 7; $i++ ) {
		$colors['text'] = storeglut_mix( $colors['text'], '#000000', 0.1 );
	}
	// White text sits on the accent colour, and the accent is also used as text.
	for ( $i = 0; $i < 40 && storeglut_contrast( $colors['accent'], '#ffffff' ) < 4.5; $i++ ) {
		$colors['accent'] = storeglut_mix( $colors['accent'], '#000000', 0.08 );
	}

	return $colors;
}

/**
 * Returns the CSS that applies the chosen colours; empty when the defaults are in use.
 *
 * @return string
 */
function storeglut_color_css() {
	$defaults = storeglut_color_defaults();
	$colors   = storeglut_colors();
	$vars     = array();

	if ( $colors['background'] !== $defaults['background'] ) {
		$vars['ivory'] = $colors['background'];
		$vars['line']  = storeglut_mix( $colors['background'], $colors['text'], 0.08 );
	}

	if ( $colors['text'] !== $defaults['text'] ) {
		$body        = storeglut_mix( $colors['text'], '#ffffff', 0.18 );
		$vars['ink'] = $colors['text'];
		foreach ( array( 'body', 'body2', 'body3', 'body-article', 'body-strong', 'nav-text' ) as $name ) {
			$vars[ $name ] = $body;
		}
		$vars['stone'] = storeglut_mix( $colors['text'], '#ffffff', 0.35 );
	}

	if ( $colors['accent'] !== $defaults['accent'] ) {
		$accent        = $colors['accent'];
		$vars['brass'] = $accent;
		$shades        = array(
			'brass-d'       => array( '#000000', 0.2 ),
			'accent-text'   => array( '#000000', 0.3 ),
			'accent-ink'    => array( '#000000', 0.45 ),
			'accent-night'  => array( '#000000', 0.55 ),
			'accent-deep'   => array( '#000000', 0.7 ),
			'accent-muted'  => array( '#ffffff', 0.35 ),
			'accent-muted2' => array( '#ffffff', 0.4 ),
			'accent-soft2'  => array( '#ffffff', 0.55 ),
			'accent-soft'   => array( '#ffffff', 0.6 ),
			'leaf'          => array( '#ffffff', 0.65 ),
			'accent-edge'   => array( '#ffffff', 0.75 ),
			'accent-pale'   => array( '#ffffff', 0.8 ),
			'accent-tint3'  => array( '#ffffff', 0.8 ),
			'wash'          => array( '#ffffff', 0.8 ),
			'wash2'         => array( '#ffffff', 0.78 ),
			'accent-tint2'  => array( '#ffffff', 0.9 ),
			'mint'          => array( '#ffffff', 0.9 ),
			'accent-tint'   => array( '#ffffff', 0.93 ),
		);
		foreach ( $shades as $name => $shade ) {
			$vars[ $name ] = storeglut_mix( $accent, $shade[0], $shade[1] );
		}
	}

	if ( ! $vars ) {
		return '';
	}

	$css = '';
	foreach ( $vars as $name => $value ) {
		$css .= '--' . $name . ':' . $value . ';';
	}
	return ':root{' . $css . '}';
}

/**
 * Adds the three colour controls to the Customizer's Colors section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function storeglut_customize_colors( $wp_customize ) {
	$controls = array(
		'accent'     => array(
			esc_html__( 'Accent colour', 'storeglut' ),
			esc_html__( 'Buttons, links and highlights. A light colour is darkened until white text on it can be read.', 'storeglut' ),
		),
		'text'       => array(
			esc_html__( 'Text colour', 'storeglut' ),
			esc_html__( 'Headings and body text. A colour too faint to read on the background is darkened.', 'storeglut' ),
		),
		'background' => array(
			esc_html__( 'Page background colour', 'storeglut' ),
			esc_html__( 'The design is made for light backgrounds, so a dark colour is lightened.', 'storeglut' ),
		),
	);
	$defaults = storeglut_color_defaults();

	foreach ( $controls as $key => $control ) {
		$id = 'storeglut_' . $key . '_color';
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $control[0],
					'description' => $control[1],
					'section'     => 'colors',
				)
			)
		);
	}
}
add_action( 'customize_register', 'storeglut_customize_colors' );

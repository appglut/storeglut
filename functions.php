<?php
/**
 * StoreGlut functions and definitions.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STOREGLUT_VERSION', '1.1.0' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function storeglut_setup() {
	load_theme_textdomain( 'storeglut', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_editor_style( 'assets/css/editor-style.css' );

	add_image_size( 'storeglut-blog', 900, 600, true );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Category bar (under the header)', 'storeglut' ),
			'topbar'  => esc_html__( 'Top bar links', 'storeglut' ),
			'footer'  => esc_html__( 'Footer links', 'storeglut' ),
		)
	);
}
add_action( 'after_setup_theme', 'storeglut_setup' );

/**
 * Sets the content width in pixels, based on the theme's design.
 */
function storeglut_content_width() {
	// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	$GLOBALS['content_width'] = apply_filters( 'storeglut_content_width', 860 );
}
add_action( 'after_setup_theme', 'storeglut_content_width', 0 );

/**
 * Registers widget areas.
 */
function storeglut_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Blog sidebar', 'storeglut' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Shown beside the journal (blog) pages.', 'storeglut' ),
			'before_widget' => '<section id="%1$s" class="bx widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Shop filters', 'storeglut' ),
			'id'            => 'shop-sidebar',
			'description'   => esc_html__( 'Shown beside the shop. Add the WooCommerce filter widgets here.', 'storeglut' ),
			'before_widget' => '<section id="%1$s" class="bx widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer contact column', 'storeglut' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Third footer column. Leave empty to show the contact details from the Customizer.', 'storeglut' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'storeglut_widgets_init' );

/**
 * Enqueues scripts and styles.
 */
function storeglut_scripts() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'storeglut-style', get_stylesheet_uri(), array(), $version );

	$color_css = storeglut_color_css();
	if ( $color_css ) {
		wp_add_inline_style( 'storeglut-style', $color_css );
	}

	if ( storeglut_is_woocommerce_active() ) {
		wp_enqueue_style( 'storeglut-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css', array( 'storeglut-style' ), $version );
	}

	wp_enqueue_script(
		'storeglut-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		storeglut_is_woocommerce_active() ? array( 'jquery' ) : array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'storeglut-theme',
		'storeglutData',
		array(
			'readMore' => esc_html__( 'Read more', 'storeglut' ),
			'readLess' => esc_html__( 'Read less', 'storeglut' ),
			/* translators: %d: slide number. */
			'slide'    => esc_html__( 'Go to slide %d', 'storeglut' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'storeglut_scripts' );

/**
 * Adds a helpful class when the cart drawer exists, and marks the storefront template.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function storeglut_body_classes( $classes ) {
	if ( storeglut_is_woocommerce_active() ) {
		$classes[] = 'has-woocommerce';
	}
	if ( is_page_template( 'page-templates/storefront-home.php' ) ) {
		$classes[] = 'storeglut-home';
	}
	return $classes;
}
add_filter( 'body_class', 'storeglut_body_classes' );

/**
 * Adds a pingback link on single posts.
 */
function storeglut_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'storeglut_pingback_header' );

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function storeglut_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/colors.php';
if ( storeglut_is_woocommerce_active() ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

<?php
/**
 * Customizer settings.
 *
 * All the home page, header and footer text can be edited here. Defaults are
 * translatable and reference images that ship with the theme.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the URL of an image bundled with the theme.
 *
 * @param string $name File name without extension.
 * @return string
 */
function storeglut_image_url( $name ) {
	return get_template_directory_uri() . '/assets/images/' . $name . '.webp';
}

/**
 * Returns every Customizer field with its section, label, type and default.
 *
 * @return array[]
 */
function storeglut_fields() {
	static $fields = null;
	if ( null !== $fields ) {
		return $fields;
	}

	$fields = array();
	$add    = static function ( $section, $key, $label, $default_value, $type = 'text' ) use ( &$fields ) {
		$fields[ $key ] = array(
			'section' => $section,
			'label'   => $label,
			'default' => $default_value,
			'type'    => $type,
		);
	};

	// Header.
	$add( 'header', 'topbar_phone', __( 'Phone number', 'storeglut' ), '(555) 016-3300' );
	$add( 'header', 'topbar_cta', __( 'Highlight link text', 'storeglut' ), __( 'Talk to a designer', 'storeglut' ) );
	$add( 'header', 'topbar_cta_url', __( 'Highlight link URL', 'storeglut' ), '', 'url' );
	$add( 'header', 'topbar_avatars', __( 'Initials in the avatar bubbles (comma separated, up to 3)', 'storeglut' ), 'EM,HB,OT' );
	$add( 'header', 'delivery_note', __( 'Delivery note beside the category bar', 'storeglut' ), __( 'Free delivery on orders over $1,500', 'storeglut' ) );

	// Hero slides.
	$slides = array(
		1 => array( __( 'Twin Bottle Vases', 'storeglut' ), 'Elise Marchetti', '$59', __( 'Decor', 'storeglut' ), 'room19' ),
		2 => array( __( 'Scarlet Wingback', 'storeglut' ), 'Hugo Bramwell', '$1,190', __( 'Armchairs', 'storeglut' ), 'room9' ),
		3 => array( __( 'Cognac Leather Sofa', 'storeglut' ), 'Olive Tran', '$2,690', __( 'Sofas', 'storeglut' ), 'room5' ),
	);
	foreach ( $slides as $n => $s ) {
		/* translators: %d: slide number. */
		$prefix = sprintf( __( 'Slide %d: ', 'storeglut' ), $n );
		$add( 'hero', "slide{$n}_title", $prefix . __( 'heading', 'storeglut' ), $s[0] );
		$add( 'hero', "slide{$n}_by", $prefix . __( 'designer name (optional)', 'storeglut' ), $s[1] );
		$add( 'hero', "slide{$n}_price", $prefix . __( 'price text', 'storeglut' ), $s[2] );
		$add( 'hero', "slide{$n}_cat", $prefix . __( 'category name', 'storeglut' ), $s[3] );
		$add( 'hero', "slide{$n}_url", $prefix . __( 'button link', 'storeglut' ), '', 'url' );
		$add( 'hero', "slide{$n}_image", $prefix . __( 'image', 'storeglut' ), storeglut_image_url( $s[4] ), 'image' );
	}

	// Home sections.
	$add( 'home', 'cats_title', __( 'Categories: heading', 'storeglut' ), __( 'Shop by category', 'storeglut' ) );
	$add( 'home', 'cats_sub', __( 'Categories: sub heading', 'storeglut' ), __( 'Hand-picked pieces and new collections for every room', 'storeglut' ) );
	$add( 'home', 'best_title', __( 'Bestsellers: heading', 'storeglut' ), __( 'This week’s bestsellers', 'storeglut' ) );
	$add( 'home', 'tags_title', __( 'Shop by tag: heading', 'storeglut' ), __( 'Shop by maker', 'storeglut' ) );
	$add( 'home', 'tags_sub', __( 'Shop by tag: sub heading', 'storeglut' ), __( 'Small workshops we’re proud to work with', 'storeglut' ) );
	$add( 'home', 'coll_title', __( 'Collections: heading', 'storeglut' ), __( 'Our collections', 'storeglut' ) );
	$add( 'home', 'coll_sub', __( 'Collections: sub heading', 'storeglut' ), __( 'Rooms styled by our design team, ready to shop', 'storeglut' ) );
	$add( 'home', 'coll_a_title', __( 'Collection note 1: title', 'storeglut' ), __( 'ARDEN', 'storeglut' ) );
	$add( 'home', 'coll_a_text', __( 'Collection note 1: text', 'storeglut' ), __( 'Soft forms, pale oak and linen in quiet, natural tones.', 'storeglut' ) );
	$add( 'home', 'coll_a_url', __( 'Collection note 1: link', 'storeglut' ), '', 'url' );
	$add( 'home', 'coll_b_title', __( 'Collection note 2: title', 'storeglut' ), __( 'MERRIN', 'storeglut' ) );
	$add( 'home', 'coll_b_text', __( 'Collection note 2: text', 'storeglut' ), __( 'Restored classics in walnut and cherry, made for everyday life.', 'storeglut' ) );
	$add( 'home', 'coll_b_url', __( 'Collection note 2: link', 'storeglut' ), '', 'url' );
	$add( 'home', 'coll_link', __( 'Collection note link label', 'storeglut' ), __( 'Shop the collection', 'storeglut' ) );
	$tiles = array( 'room10', 'room11', 'room19', 'room6', 'room2', 'room21', 'room20', 'room13' );
	foreach ( $tiles as $i => $img ) {
		/* translators: %d: tile number. */
		$add( 'home', 'tile' . ( $i + 1 ) . '_image', sprintf( __( 'Collection tile %d: image', 'storeglut' ), $i + 1 ), storeglut_image_url( $img ), 'image' );
		/* translators: %d: tile number. */
		$add( 'home', 'tile' . ( $i + 1 ) . '_url', sprintf( __( 'Collection tile %d: link', 'storeglut' ), $i + 1 ), '', 'url' );
	}
	$add( 'home', 'feat_title', __( 'Featured edit: heading', 'storeglut' ), __( 'This week’s featured edit', 'storeglut' ) );
	$add( 'home', 'feat_sub', __( 'Featured edit: sub heading', 'storeglut' ), __( 'The pieces everyone is asking about', 'storeglut' ) );
	$add( 'home', 'feat_image', __( 'Featured edit: room image (hotspots show your featured products)', 'storeglut' ), storeglut_image_url( 'room4' ), 'image' );
	$add( 'home', 'guide_title', __( 'Guide: heading', 'storeglut' ), __( 'How to choose furniture', 'storeglut' ) );
	$add( 'home', 'guide_lead', __( 'Guide: lead line', 'storeglut' ), __( 'The rooms you use most deserve the most thought.', 'storeglut' ) );
	$add( 'home', 'guide_text', __( 'Guide: text', 'storeglut' ), __( 'Your living room is where the day begins and ends, where friends gather and where you finally sit down. Choose pieces that welcome people in, feel good to use, and stand up to everyday life for years to come.', 'storeglut' ), 'textarea' );
	$guide_items = array(
		1 => __( 'Pick one colour family and a single main wood', 'storeglut' ),
		2 => __( 'Measure the room, then measure it again', 'storeglut' ),
		3 => __( 'Leave space: buy fewer, better pieces', 'storeglut' ),
	);
	foreach ( $guide_items as $n => $item ) {
		/* translators: %d: bullet point number. */
		$add( 'home', "guide_item{$n}", sprintf( __( 'Guide: bullet point %d', 'storeglut' ), $n ), $item );
	}
	$add( 'home', 'guide_image', __( 'Guide: image', 'storeglut' ), storeglut_image_url( 'armchair3' ), 'image' );
	$add( 'home', 'guide_card_label', __( 'Guide card: small label', 'storeglut' ), __( 'Inside the workshop', 'storeglut' ) );
	$add( 'home', 'guide_card_title', __( 'Guide card: title', 'storeglut' ), __( 'The MERRIN restoration', 'storeglut' ) );
	$add( 'home', 'guide_card_url', __( 'Guide card: link', 'storeglut' ), '', 'url' );
	$add( 'home', 'guide_card_image', __( 'Guide card: image', 'storeglut' ), storeglut_image_url( 'room3' ), 'image' );
	$add( 'home', 'journal_title', __( 'Journal: heading', 'storeglut' ), __( 'From the journal', 'storeglut' ) );
	$add( 'home', 'journal_link', __( 'Journal: link label', 'storeglut' ), __( 'Visit the journal →', 'storeglut' ) );
	$add( 'home', 'seo_title', __( 'Story: heading', 'storeglut' ), __( 'Timeless furniture and decor, online and in our showrooms', 'storeglut' ) );
	$add( 'home', 'seo_text', __( 'Story: first paragraph', 'storeglut' ), __( 'StoreGlut brings together carefully restored classics and new pieces made to order by small workshops. Chairs, sofas, tables, storage, beds, rugs, lighting and decor, all chosen to be lived with for decades.', 'storeglut' ), 'textarea' );
	$add( 'home', 'seo_sub', __( 'Story: sub heading', 'storeglut' ), __( 'Made to last, made to order', 'storeglut' ) );
	$add( 'home', 'seo_text2', __( 'Story: second paragraph', 'storeglut' ), __( 'Our modern pieces are built in solid wood and natural fabrics once you order them, so there’s less waste and more choice. Our restored classics are cleaned, repaired and refinished by hand.', 'storeglut' ) );
	$add( 'home', 'seo_list', __( 'Story: bullet points (one per line)', 'storeglut' ), __( "Free design advice in store or by video call\nWhite-glove delivery and assembly\nA five-year warranty on every frame", 'storeglut' ), 'textarea' );

	// Footer.
	$perks = array(
		1 => array( 'truck', __( 'Free delivery', 'storeglut' ), __( 'On orders over $1,500', 'storeglut' ) ),
		2 => array( 'ret', __( '30-day returns', 'storeglut' ), __( 'From the day it arrives', 'storeglut' ) ),
		3 => array( 'sup', __( 'Design advice', 'storeglut' ), __( 'Free, in store or online', 'storeglut' ) ),
		4 => array( 'lock', __( '5-year warranty', 'storeglut' ), __( 'On every frame', 'storeglut' ) ),
	);
	foreach ( $perks as $n => $p ) {
		/* translators: %d: perk number. */
		$prefix = sprintf( __( 'Perk %d: ', 'storeglut' ), $n );
		$add( 'footer', "perk{$n}_title", $prefix . __( 'title', 'storeglut' ), $p[1] );
		$add( 'footer', "perk{$n}_text", $prefix . __( 'text', 'storeglut' ), $p[2] );
	}
	$add( 'footer', 'footer_links_title', __( 'First column heading', 'storeglut' ), __( 'The studio', 'storeglut' ) );
	$add( 'footer', 'footer_cats_title', __( 'Categories column heading', 'storeglut' ), __( 'Categories', 'storeglut' ) );
	$add( 'footer', 'footer_contact_title', __( 'Contact column heading', 'storeglut' ), __( 'Contact us', 'storeglut' ) );
	$add( 'footer', 'footer_address', __( 'Address', 'storeglut' ), __( '12 Maker’s Row, Bath', 'storeglut' ) );
	$add( 'footer', 'footer_email', __( 'Email address', 'storeglut' ), 'hello@example.com', 'email' );
	$add( 'footer', 'footer_hours', __( 'Opening hours', 'storeglut' ), __( 'Mon–Sat, 10:00–18:00', 'storeglut' ) );
	$add( 'footer', 'copyright', __( 'Copyright text (leave empty to show the site name and year)', 'storeglut' ), '' );
	foreach ( array( 'facebook', 'x', 'instagram', 'youtube', 'pinterest' ) as $network ) {
		/* translators: %s: social network name. */
		$add( 'footer', 'social_' . $network, sprintf( __( '%s URL', 'storeglut' ), ucfirst( $network ) ), '', 'url' );
	}

	return $fields;
}

/**
 * Returns a Customizer value, falling back to its default.
 *
 * @param string $key Field key.
 * @return string
 */
function storeglut_get( $key ) {
	$fields  = storeglut_fields();
	$default = isset( $fields[ $key ] ) ? $fields[ $key ]['default'] : '';
	$value   = get_theme_mod( 'storeglut_' . $key, $default );
	if ( '' === $value && in_array( $fields[ $key ]['type'] ?? '', array( 'image' ), true ) ) {
		return $default;
	}
	return $value;
}

/**
 * Sanitizes an email or empty value.
 *
 * @param string $value Value.
 * @return string
 */
function storeglut_sanitize_email_field( $value ) {
	return sanitize_email( $value );
}

/**
 * Registers the Customizer panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function storeglut_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'storeglut_panel',
		array(
			'title'    => esc_html__( 'StoreGlut options', 'storeglut' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'header' => esc_html__( 'Header', 'storeglut' ),
		'hero'   => esc_html__( 'Home: hero slider', 'storeglut' ),
		'home'   => esc_html__( 'Home: sections', 'storeglut' ),
		'footer' => esc_html__( 'Footer', 'storeglut' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			'storeglut_' . $id,
			array(
				'title' => $title,
				'panel' => 'storeglut_panel',
			)
		);
	}

	foreach ( storeglut_fields() as $key => $field ) {
		switch ( $field['type'] ) {
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'image':
				$sanitize = 'esc_url_raw';
				break;
			case 'email':
				$sanitize = 'storeglut_sanitize_email_field';
				break;
			case 'textarea':
				$sanitize = 'wp_kses_post';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}

		$wp_customize->add_setting(
			'storeglut_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		$args = array(
			'label'    => $field['label'],
			'section'  => 'storeglut_' . $field['section'],
			'settings' => 'storeglut_' . $key,
		);

		if ( 'image' === $field['type'] ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'storeglut_' . $key, $args ) );
		} else {
			$args['type'] = $field['type'];
			$wp_customize->add_control( 'storeglut_' . $key, $args );
		}
	}
}
add_action( 'customize_register', 'storeglut_customize_register' );

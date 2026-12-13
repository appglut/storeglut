<?php
/**
 * Template tags used across the theme.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the site logo: the uploaded logo, or the built-in mark plus site name.
 */
function storeglut_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<svg class="lmark" viewBox="0 0 40 40" aria-hidden="true"><rect x="2" y="2" width="36" height="36" rx="4"/><path d="M12 30V14a8 8 0 0116 0v16M12 22h16" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/></svg>
		<span><?php bloginfo( 'name' ); ?></span>
	</a>
	<?php
}

/**
 * Returns the non-empty lines of a text block.
 *
 * @param string $text Multi-line text.
 * @return string[]
 */
function storeglut_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Returns the URL of the shop page (or the posts page without WooCommerce).
 *
 * @return string
 */
function storeglut_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/' );
}

/**
 * Returns the URL of the journal (blog posts page).
 *
 * @return string
 */
function storeglut_journal_url() {
	$page = (int) get_option( 'page_for_posts' );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

/**
 * Returns a Customizer URL, falling back to the shop URL.
 *
 * @param string $key Field key.
 * @return string
 */
function storeglut_url_or_shop( $key ) {
	$url = storeglut_get( $key );
	return $url ? $url : storeglut_shop_url();
}

/**
 * Prints the social network links set in the Customizer.
 *
 * @param string $css_class Wrapper class.
 */
function storeglut_social_links( $css_class = 'soc' ) {
	$out = '';
	foreach ( array( 'facebook', 'x', 'instagram', 'youtube', 'pinterest' ) as $network ) {
		$url = storeglut_get( 'social_' . $network );
		if ( ! $url ) {
			continue;
		}
		$label = ucfirst( $network );
		$out  .= '<a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '" title="' . esc_attr( $label ) . '" rel="noopener">' . wp_kses( storeglut_icon( $network ), storeglut_svg_kses() ) . '</a>';
	}
	if ( $out ) {
		echo '<div class="' . esc_attr( $css_class ) . '">' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
	}
}

/**
 * Returns the list of top level product categories (or an empty array).
 *
 * @param int $number Maximum number of terms.
 * @return WP_Term[]
 */
function storeglut_product_categories( $number = 10 ) {
	if ( ! storeglut_is_woocommerce_active() ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'number'     => $number,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Prints the category bar links when no menu is assigned.
 */
function storeglut_category_bar_fallback() {
	$terms = storeglut_product_categories( 12 );
	if ( ! $terms ) {
		return;
	}
	echo '<ul class="cats-list">';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		echo '<li><a href="' . esc_url( $link ) . '">';
		storeglut_the_category_icon( $term->slug );
		echo esc_html( $term->name ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Chooses the banner image for the current view.
 *
 * @return string Image URL.
 */
function storeglut_banner_image() {
	if ( is_singular() && has_post_thumbnail() && ! ( function_exists( 'is_product' ) && is_product() ) ) {
		$url = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
		if ( $url ) {
			return $url;
		}
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return storeglut_image_url( 'room18' );
	}
	if ( is_home() || is_singular( 'post' ) || is_archive() || is_search() || is_404() ) {
		return storeglut_image_url( 'room17' );
	}
	return storeglut_image_url( 'room1' );
}

/**
 * Prints a simple breadcrumb trail.
 */
function storeglut_breadcrumbs() {
	if ( function_exists( 'woocommerce_breadcrumb' ) && function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		woocommerce_breadcrumb(
			array(
				'delimiter'   => ' / ',
				'wrap_before' => '<nav class="crumbs woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'storeglut' ) . '">',
				'wrap_after'  => '</nav>',
			)
		);
		return;
	}

	$trail = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'storeglut' ) . '</a>' );

	if ( is_singular( 'post' ) ) {
		$trail[] = '<a href="' . esc_url( storeglut_journal_url() ) . '">' . esc_html__( 'Journal', 'storeglut' ) . '</a>';
		$trail[] = esc_html( get_the_title() );
	} elseif ( is_page() ) {
		$trail[] = esc_html( get_the_title() );
	} elseif ( is_search() ) {
		$trail[] = esc_html__( 'Search', 'storeglut' );
	} elseif ( is_404() ) {
		$trail[] = '404';
	} elseif ( is_archive() ) {
		$trail[] = esc_html( wp_strip_all_tags( get_the_archive_title() ) );
	} elseif ( is_home() ) {
		$trail[] = esc_html__( 'Journal', 'storeglut' );
	}

	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'storeglut' ) . '">' . wp_kses_post( implode( ' / ', $trail ) ) . '</nav>';
}

/**
 * Prints the page banner (photo, title and breadcrumb).
 *
 * @param array $args Optional title, subtitle and meta.
 */
function storeglut_page_banner( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title'    => '',
			'subtitle' => '',
			'meta'     => '',
			'image'    => storeglut_banner_image(),
		)
	);
	?>
	<section class="pbanner">
		<div class="bgimg"><img src="<?php echo esc_url( $args['image'] ); ?>" alt=""></div>
		<div class="wrap">
			<?php if ( $args['meta'] ) : ?>
				<div class="pmeta"><?php echo wp_kses_post( $args['meta'] ); ?></div>
			<?php endif; ?>
			<h1><?php echo wp_kses_post( $args['title'] ); ?></h1>
			<?php if ( $args['subtitle'] ) : ?>
				<p><?php echo esc_html( $args['subtitle'] ); ?></p>
			<?php endif; ?>
			<?php storeglut_breadcrumbs(); ?>
		</div>
	</section>
	<?php
}

/**
 * Prints the article meta line (date, categories, read time, author).
 */
function storeglut_entry_meta() {
	$cats = get_the_category_list( ', ' );
	echo '<div class="m">';
	echo '<time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time>';
	if ( $cats ) {
		echo ' · ' . wp_kses_post( $cats );
	}
	echo '</div>';
}

/**
 * Returns the estimated reading time in minutes.
 *
 * @return string
 */
function storeglut_reading_time() {
	$words   = str_word_count( wp_strip_all_tags( get_the_content() ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );
	/* translators: %d: minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'storeglut' ), $minutes );
}

/**
 * Prints the numbered pagination.
 */
function storeglut_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => esc_html__( 'Previous', 'storeglut' ),
			'next_text' => esc_html__( 'Next', 'storeglut' ),
			'class'     => 'pg',
		)
	);
}

/**
 * Prints the default top bar links when no menu is assigned.
 */
function storeglut_topbar_fallback() {
	echo '<ul>';
	if ( storeglut_is_woocommerce_active() ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop', 'storeglut' ) . '</a></li>';
	}
	echo '<li><a href="' . esc_url( storeglut_journal_url() ) . '">' . esc_html__( 'Journal', 'storeglut' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Returns the cart link markup (also used as a WooCommerce fragment).
 *
 * @return string
 */
function storeglut_get_cart_link() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	$total = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_subtotal() : '';
	$url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#';

	ob_start();
	?>
	<a class="hcart" href="<?php echo esc_url( $url ); ?>">
		<?php storeglut_the_icon( 'bag' ); ?>
		<span class="ctotal"><?php echo wp_kses_post( $total ); ?></span>
		<em class="cnt"><?php echo esc_html( $count ); ?></em>
		<span class="screen-reader-text">
			<?php
			/* translators: %d: number of items in the cart. */
			echo esc_html( sprintf( _n( '%d item in cart', '%d items in cart', $count, 'storeglut' ), $count ) );
			?>
		</span>
	</a>
	<?php
	return ob_get_clean();
}

/**
 * Prints the cart link.
 */
function storeglut_cart_link() {
	echo wp_kses( storeglut_get_cart_link(), storeglut_allowed_html() );
}

/**
 * Prints the default footer links when no menu is assigned.
 */
function storeglut_footer_links_fallback() {
	echo '<ul>';
	if ( storeglut_is_woocommerce_active() ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop', 'storeglut' ) . '</a></li>';
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'My account', 'storeglut' ) . '</a></li>';
	}
	echo '<li><a href="' . esc_url( storeglut_journal_url() ) . '">' . esc_html__( 'Journal', 'storeglut' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Prints a single comment.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Arguments.
 * @param int        $depth   Depth.
 */
function storeglut_comment( $comment, $args, $depth ) {
	$name     = get_comment_author( $comment );
	$initials = storeglut_initials( $name );
	?>
	<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'rev' ); ?>>
		<div class="av2" aria-hidden="true"><?php echo esc_html( $initials ); ?></div>
		<div class="cbody">
			<div class="rt">
				<b><?php echo esc_html( $name ); ?></b>
				<small><a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>"><time datetime="<?php comment_time( DATE_W3C ); ?>"><?php echo esc_html( get_comment_date( '', $comment ) ); ?></time></a></small>
			</div>
			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p><em><?php esc_html_e( 'Your comment is awaiting moderation.', 'storeglut' ); ?></em></p>
			<?php endif; ?>
			<?php comment_text(); ?>
			<?php
			comment_reply_link(
				array_merge(
					$args,
					array(
						'depth'     => $depth,
						'max_depth' => $args['max_depth'],
						'before'    => '<div class="reply">',
						'after'     => '</div>',
					)
				)
			);
			?>
		</div>
	</li>
	<?php
}

/**
 * Returns the initials (up to two letters) of a name.
 *
 * @param string $name Name.
 * @return string
 */
function storeglut_initials( $name ) {
	$out = '';
	foreach ( array_slice( preg_split( '/\s+/', trim( (string) $name ) ), 0, 2 ) as $part ) {
		if ( '' === $part ) {
			continue;
		}
		$letter = function_exists( 'mb_substr' ) ? mb_substr( $part, 0, 1 ) : substr( $part, 0, 1 );
		$out   .= function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $letter ) : strtoupper( $letter );
	}
	return $out;
}

/**
 * Lower-cases a string safely.
 *
 * @param string $text Text.
 * @return string
 */
function storeglut_lower( $text ) {
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $text ) : strtolower( $text );
}

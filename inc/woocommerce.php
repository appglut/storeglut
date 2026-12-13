<?php
/**
 * WooCommerce integration: wrappers, layout hooks and cart fragments.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Swaps WooCommerce's default wrappers for the theme's own layout.
 */
function storeglut_wc_init() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	add_action( 'woocommerce_before_main_content', 'storeglut_wc_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'storeglut_wc_wrapper_end', 10 );

	// Wrap the result count and sorting dropdown in a toolbar.
	add_action( 'woocommerce_before_shop_loop', 'storeglut_wc_toolbar_start', 19 );
	add_action( 'woocommerce_before_shop_loop', 'storeglut_wc_toolbar_end', 31 );
}
add_action( 'init', 'storeglut_wc_init', 20 );

add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Removes WooCommerce's layout and small screen stylesheets (the theme provides its own).
 *
 * @param array $styles Registered WooCommerce styles.
 * @return array
 */
function storeglut_wc_styles( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'storeglut_wc_styles' );

/**
 * Opens the main wrappers for shop pages.
 */
function storeglut_wc_wrapper_start() {
	if ( is_singular( 'product' ) ) {
		echo '<div class="crumbbar"><div class="wrap">';
		storeglut_breadcrumbs();
		echo '</div></div>';
		echo '<main id="content" class="site-main"><div class="wrap pd-wrap">';
		return;
	}

	$image = storeglut_image_url( 'room1' );
	if ( is_product_category() ) {
		$term     = get_queried_object();
		$image_id = $term ? get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;
		if ( $image_id ) {
			$image = wp_get_attachment_image_url( $image_id, 'full' );
		}
	}

	$subtitle = '';
	if ( is_product_taxonomy() ) {
		$subtitle = wp_strip_all_tags( term_description() );
	}

	storeglut_page_banner(
		array(
			'title'    => esc_html( woocommerce_page_title( false ) ),
			'subtitle' => $subtitle,
			'image'    => $image,
		)
	);

	echo '<main id="content" class="site-main"><div class="wrap shop">';
	storeglut_wc_sidebar();
	echo '<div class="shopmain">';
}

/**
 * Closes the main wrappers for shop pages.
 */
function storeglut_wc_wrapper_end() {
	if ( is_singular( 'product' ) ) {
		echo '</div></main>';
		return;
	}
	echo '</div></div></main>';
}

/**
 * Prints the shop filter sidebar.
 */
function storeglut_wc_sidebar() {
	?>
	<aside class="fl" id="shop-filters" aria-label="<?php esc_attr_e( 'Shop filters', 'storeglut' ); ?>">
		<?php if ( is_active_sidebar( 'shop-sidebar' ) ) : ?>
			<?php dynamic_sidebar( 'shop-sidebar' ); ?>
		<?php else : ?>
			<?php
			$args = array(
				'before_widget' => '<section class="bx widget">',
				'after_widget'  => '</section>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			);
			the_widget( 'WC_Widget_Product_Search', array( 'title' => __( 'Search', 'storeglut' ) ), $args );
			the_widget(
				'WC_Widget_Product_Categories',
				array(
					'title' => __( 'Categories', 'storeglut' ),
					'count' => 1,
				),
				$args
			);
			the_widget( 'WC_Widget_Price_Filter', array( 'title' => __( 'Filter by price', 'storeglut' ) ), $args );
			the_widget( 'WC_Widget_Rating_Filter', array( 'title' => __( 'Rating', 'storeglut' ) ), $args );
			the_widget(
				'WC_Widget_Top_Rated_Products',
				array(
					'title'  => __( 'Top rated', 'storeglut' ),
					'number' => 3,
				),
				$args
			);
			?>
		<?php endif; ?>
	</aside>
	<?php
}

/**
 * Opens the shop toolbar.
 */
function storeglut_wc_toolbar_start() {
	echo '<div class="tool"><button type="button" class="btn sm ghost" id="ftoggle" aria-controls="shop-filters" aria-expanded="false">' . esc_html__( 'Filters', 'storeglut' ) . '</button>';
}

/**
 * Closes the shop toolbar.
 */
function storeglut_wc_toolbar_end() {
	echo '</div>';
}

/**
 * Shop grid: three columns beside the filters, 12 products per page.
 *
 * @return int
 */
function storeglut_wc_loop_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'storeglut_wc_loop_columns' );

/**
 * Number of products per shop page.
 *
 * @return int
 */
function storeglut_wc_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'storeglut_wc_per_page' );

/**
 * Four related products in four columns.
 *
 * @param array $args Related products arguments.
 * @return array
 */
function storeglut_wc_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'storeglut_wc_related_args' );

/**
 * Four up-sell columns.
 *
 * @param array $args Up-sell arguments.
 * @return array
 */
function storeglut_wc_upsell_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_upsell_display_args', 'storeglut_wc_upsell_args' );

/**
 * Keeps the header cart link in sync when items are added with AJAX.
 *
 * @param array $fragments Fragments to refresh.
 * @return array
 */
function storeglut_wc_cart_fragments( $fragments ) {
	$fragments['a.hcart'] = storeglut_get_cart_link();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'storeglut_wc_cart_fragments' );

/**
 * Returns the best-selling, category-filtered or featured products for the home page.
 *
 * @param array $args Arguments for wc_get_products().
 * @return WC_Product[]
 */
function storeglut_get_products( $args = array() ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$args     = wp_parse_args(
		$args,
		array(
			'status'     => 'publish',
			'limit'      => 10,
			'visibility' => 'catalog',
		)
	);
	$products = wc_get_products( $args );
	return is_array( $products ) ? $products : array();
}

/**
 * Prints product cards for a list of products inside the current loop markup.
 *
 * @param WC_Product[] $products Products.
 */
function storeglut_the_product_cards( $products ) {
	global $product, $post; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- WooCommerce loop globals.

	$previous_product = $product;
	$previous_post    = $post;

	foreach ( $products as $item ) {
		$post    = get_post( $item->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$product = $item; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited,WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
		setup_postdata( $post );
		wc_get_template_part( 'content', 'product' );
	}

	$product = $previous_product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited,WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$post    = $previous_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	if ( $post ) {
		setup_postdata( $post );
	} else {
		wp_reset_postdata();
	}
}

/**
 * Returns the image URL for a product category (its thumbnail, or a product photo).
 *
 * @param WP_Term $term Product category.
 * @return string Image URL or empty string.
 */
function storeglut_category_image_url( $term ) {
	$image_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $image_id ) {
		$url = wp_get_attachment_image_url( $image_id, 'woocommerce_single' );
		if ( $url ) {
			return $url;
		}
	}
	$items = storeglut_get_products(
		array(
			'limit'    => 1,
			'category' => array( $term->slug ),
		)
	);
	if ( $items && $items[0]->get_image_id() ) {
		return wp_get_attachment_image_url( $items[0]->get_image_id(), 'woocommerce_single' );
	}
	return '';
}

/**
 * Uses the theme's grid classes for WooCommerce product lists.
 *
 * @return string
 */
function storeglut_wc_loop_start() {
	$columns = (int) wc_get_loop_prop( 'columns', 3 );
	$columns = max( 2, min( 5, $columns ) );
	return '<ul class="products grid g' . $columns . ' columns-' . $columns . '">';
}
add_filter( 'woocommerce_product_loop_start', 'storeglut_wc_loop_start' );

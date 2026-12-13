<?php
/**
 * The template for displaying a product card within loops.
 *
 * Based on the WooCommerce template of the same name.
 *
 * @package StoreGlut
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$storeglut_terms = get_the_terms( $product->get_id(), 'product_cat' );
$storeglut_cat   = '';
if ( $storeglut_terms && ! is_wp_error( $storeglut_terms ) ) {
	foreach ( $storeglut_terms as $storeglut_term ) {
		if ( (int) get_option( 'default_product_cat' ) !== (int) $storeglut_term->term_id ) {
			$storeglut_cat = $storeglut_term->name;
			break;
		}
	}
}

$storeglut_created = $product->get_date_created();
$storeglut_is_new  = $storeglut_created && ( time() - $storeglut_created->getTimestamp() ) < ( 30 * DAY_IN_SECONDS );
$storeglut_sale    = '';
if ( $product->is_on_sale() ) {
	$storeglut_regular = (float) $product->get_regular_price();
	$storeglut_current = (float) $product->get_price();
	if ( $product->is_type( 'simple' ) && $storeglut_regular > 0 && $storeglut_current < $storeglut_regular ) {
		$storeglut_sale = '−' . round( ( 1 - $storeglut_current / $storeglut_regular ) * 100 ) . '%';
	} else {
		$storeglut_sale = __( 'Sale', 'storeglut' );
	}
}
$storeglut_rating = (float) $product->get_average_rating();
?>
<li <?php wc_product_class( 'pc fc', $product ); ?>>
	<div class="pimgw">
		<a class="pimg" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?>
		</a>
		<div class="tags">
			<?php if ( $storeglut_sale ) : ?>
				<span class="tag sale"><?php echo esc_html( $storeglut_sale ); ?></span>
			<?php endif; ?>
			<?php if ( $storeglut_is_new && ! $storeglut_sale ) : ?>
				<span class="tag nw"><?php esc_html_e( 'New', 'storeglut' ); ?></span>
			<?php endif; ?>
		</div>
		<div class="pact"><?php woocommerce_template_loop_add_to_cart(); ?></div>
	</div>
	<div class="pi">
		<div class="nr">
			<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<?php if ( $storeglut_rating > 0 ) : ?>
				<span class="rt"><?php echo esc_html( number_format_i18n( $storeglut_rating, 1 ) ); ?> <b>★</b></span>
			<?php endif; ?>
		</div>
		<?php if ( $storeglut_cat ) : ?>
			<div class="c"><?php echo esc_html( $storeglut_cat ); ?></div>
		<?php endif; ?>
		<div class="pf"><div class="pr"><?php echo wp_kses_post( $product->get_price_html() ); ?></div></div>
	</div>
</li>

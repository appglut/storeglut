<?php
/**
 * The search form.
 *
 * Variants (passed as the "variant" argument to get_search_form()):
 * "header" (the header search box), "overlay" (the full screen search) and the default sidebar form.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_variant = isset( $args['variant'] ) ? $args['variant'] : '';
$storeglut_id      = wp_unique_id( 'search-form-' );
$storeglut_class   = array(
	'header'  => 'search',
	'overlay' => 'search-overlay-form',
);
$storeglut_class   = isset( $storeglut_class[ $storeglut_variant ] ) ? $storeglut_class[ $storeglut_variant ] : 'fsearch';
$storeglut_holder  = 'overlay' === $storeglut_variant ? __( 'Search the shop', 'storeglut' ) : __( 'Search for products', 'storeglut' );
if ( '' === $storeglut_variant ) {
	$storeglut_holder = __( 'Search…', 'storeglut' );
}
?>
<form role="search" method="get" class="<?php echo esc_attr( $storeglut_class ); ?>" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php if ( 'header' === $storeglut_variant ) : ?>
		<?php storeglut_the_icon( 'search' ); ?>
	<?php endif; ?>
	<label class="screen-reader-text" for="<?php echo esc_attr( $storeglut_id ); ?>"><?php esc_html_e( 'Search for:', 'storeglut' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $storeglut_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $storeglut_holder ); ?>"<?php echo '' === $storeglut_variant ? '' : ' autocomplete="off"'; ?>>
	<?php if ( '' !== $storeglut_variant && storeglut_is_woocommerce_active() ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<?php if ( 'header' !== $storeglut_variant ) : ?>
		<button type="submit" class="<?php echo 'overlay' === $storeglut_variant ? 'hbtn' : ''; ?>" aria-label="<?php esc_attr_e( 'Search', 'storeglut' ); ?>"><?php storeglut_the_icon( 'search' ); ?></button>
	<?php endif; ?>
</form>

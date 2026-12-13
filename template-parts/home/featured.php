<?php
/**
 * Home: this week's featured edit with a shoppable room image.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_items = storeglut_get_products(
	array(
		'limit'    => 3,
		'featured' => true,
	)
);
if ( count( $storeglut_items ) < 3 ) {
	$storeglut_items = storeglut_get_products(
		array(
			'limit'   => 3,
			'orderby' => 'popularity',
			'order'   => 'DESC',
		)
	);
}
if ( ! $storeglut_items ) {
	return;
}
$storeglut_spots = array(
	array( 58, 62 ),
	array( 24, 40 ),
	array( 80, 32 ),
);
?>
<section class="wrap osec cwk">
	<div>
		<div class="rhead">
			<div>
				<h2><?php echo esc_html( storeglut_get( 'feat_title' ) ); ?></h2>
				<?php if ( storeglut_get( 'feat_sub' ) ) : ?>
					<p><?php echo esc_html( storeglut_get( 'feat_sub' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<ul class="grid g3c products">
			<?php storeglut_the_product_cards( $storeglut_items ); ?>
		</ul>
	</div>
	<div class="hsp">
		<img src="<?php echo esc_url( storeglut_get( 'feat_image' ) ); ?>" alt="" loading="lazy">
		<?php foreach ( array_slice( $storeglut_items, 0, 3 ) as $storeglut_i => $storeglut_item ) : ?>
			<div class="hot" style="left:<?php echo (int) $storeglut_spots[ $storeglut_i ][0]; ?>%;top:<?php echo (int) $storeglut_spots[ $storeglut_i ][1]; ?>%">
				<button type="button" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'Show %s', 'storeglut' ), $storeglut_item->get_name() ) ); ?>">+</button>
				<a class="tip" href="<?php echo esc_url( get_permalink( $storeglut_item->get_id() ) ); ?>">
					<span class="im"><?php echo wp_kses_post( $storeglut_item->get_image( 'woocommerce_gallery_thumbnail' ) ); ?></span>
					<span><b><?php echo esc_html( $storeglut_item->get_name() ); ?></b><span><?php echo wp_kses_post( $storeglut_item->get_price_html() ); ?></span></span>
				</a>
			</div>
		<?php endforeach; ?>
	</div>
</section>

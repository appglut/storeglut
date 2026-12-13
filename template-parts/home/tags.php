<?php
/**
 * Home: shop by tag (the "maker" tiles).
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! storeglut_is_woocommerce_active() ) {
	return;
}

$storeglut_tags = get_terms(
	array(
		'taxonomy'   => 'product_tag',
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 5,
		'hide_empty' => true,
	)
);
if ( is_wp_error( $storeglut_tags ) || ! $storeglut_tags ) {
	return;
}
?>
<section class="wrap osec">
	<div class="rhead">
		<div>
			<h2><?php echo esc_html( storeglut_get( 'tags_title' ) ); ?></h2>
			<?php if ( storeglut_get( 'tags_sub' ) ) : ?>
				<p><?php echo esc_html( storeglut_get( 'tags_sub' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="makers">
		<?php foreach ( $storeglut_tags as $storeglut_tag ) : ?>
			<?php
			$storeglut_link = get_term_link( $storeglut_tag );
			if ( is_wp_error( $storeglut_link ) ) {
				continue;
			}
			$storeglut_items = storeglut_get_products(
				array(
					'limit' => 1,
					'tag'   => array( $storeglut_tag->slug ),
				)
			);
			$storeglut_img   = ( $storeglut_items && $storeglut_items[0]->get_image_id() ) ? wp_get_attachment_image_url( $storeglut_items[0]->get_image_id(), 'woocommerce_single' ) : '';
			$storeglut_init  = storeglut_initials( $storeglut_tag->name );
			?>
			<a class="mkr" href="<?php echo esc_url( $storeglut_link ); ?>">
				<?php if ( $storeglut_img ) : ?>
					<img src="<?php echo esc_url( $storeglut_img ); ?>" alt="" loading="lazy">
				<?php endif; ?>
				<div>
					<i aria-hidden="true"><?php echo esc_html( $storeglut_init ); ?></i>
					<span>
						<b><?php echo esc_html( $storeglut_tag->name ); ?></b>
						<small>
							<?php
							/* translators: %d: number of products. */
							echo esc_html( sprintf( _n( '%d product', '%d products', $storeglut_tag->count, 'storeglut' ), $storeglut_tag->count ) );
							?>
						</small>
					</span>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>

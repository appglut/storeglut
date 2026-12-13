<?php
/**
 * Home: shop by category circles.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_terms = storeglut_product_categories( 10 );
if ( ! $storeglut_terms ) {
	return;
}
?>
<section class="wrap osec">
	<div class="rhead">
		<div>
			<h2><?php echo esc_html( storeglut_get( 'cats_title' ) ); ?></h2>
			<?php if ( storeglut_get( 'cats_sub' ) ) : ?>
				<p><?php echo esc_html( storeglut_get( 'cats_sub' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="circles">
		<?php foreach ( $storeglut_terms as $storeglut_term ) : ?>
			<?php
			$storeglut_link = get_term_link( $storeglut_term );
			if ( is_wp_error( $storeglut_link ) ) {
				continue;
			}
			$storeglut_img = storeglut_category_image_url( $storeglut_term );
			?>
			<a class="circ" href="<?php echo esc_url( $storeglut_link ); ?>">
				<i>
				<?php
				if ( $storeglut_img ) :
					?>
					<img src="<?php echo esc_url( $storeglut_img ); ?>" alt="" loading="lazy"><?php endif; ?></i>
				<span><?php echo esc_html( $storeglut_term->name ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

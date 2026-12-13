<?php
/**
 * Home: collections mosaic.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Mosaic order: tiles 1-3, note A, tiles 4-5, note B, tiles 6-8.
 * Tiles 2, 4 and 6 are the tall ones.
 */
$storeglut_tall  = array( 2, 4, 6 );
$storeglut_label = esc_attr__( 'Shop the collection', 'storeglut' );
$storeglut_notes = array(
	3 => array( 'a', '' ),
	5 => array( 'b', ' g' ),
);
?>
<section class="osec">
	<div class="rhead ctr">
		<div>
			<h2><?php echo esc_html( storeglut_get( 'coll_title' ) ); ?></h2>
			<?php if ( storeglut_get( 'coll_sub' ) ) : ?>
				<p><?php echo esc_html( storeglut_get( 'coll_sub' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="msn">
		<?php for ( $storeglut_n = 1; $storeglut_n <= 8; $storeglut_n++ ) : ?>
			<a href="<?php echo esc_url( storeglut_url_or_shop( "tile{$storeglut_n}_url" ) ); ?>" class="<?php echo in_array( $storeglut_n, $storeglut_tall, true ) ? 't2' : ''; ?>" aria-label="<?php echo esc_attr( $storeglut_label ); ?>">
				<img src="<?php echo esc_url( storeglut_get( "tile{$storeglut_n}_image" ) ); ?>" alt="" loading="lazy">
			</a>
			<?php if ( isset( $storeglut_notes[ $storeglut_n ] ) ) : ?>
				<?php $storeglut_k = $storeglut_notes[ $storeglut_n ][0]; ?>
				<div class="txc<?php echo esc_attr( $storeglut_notes[ $storeglut_n ][1] ); ?>">
					<h3><?php echo esc_html( storeglut_get( "coll_{$storeglut_k}_title" ) ); ?></h3>
					<p><?php echo esc_html( storeglut_get( "coll_{$storeglut_k}_text" ) ); ?></p>
					<a class="link" href="<?php echo esc_url( storeglut_url_or_shop( "coll_{$storeglut_k}_url" ) ); ?>"><?php echo esc_html( storeglut_get( 'coll_link' ) ); ?></a>
				</div>
			<?php endif; ?>
		<?php endfor; ?>
	</div>
</section>

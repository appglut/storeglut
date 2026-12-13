<?php
/**
 * Home: tabbed bestsellers.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_panels = array();
$storeglut_all    = storeglut_get_products(
	array(
		'limit'   => 10,
		'orderby' => 'popularity',
		'order'   => 'DESC',
	)
);
if ( ! $storeglut_all ) {
	return;
}
$storeglut_panels[] = array(
	'label'    => __( 'All', 'storeglut' ),
	'products' => $storeglut_all,
);

foreach ( array_slice( storeglut_product_categories( 12 ), 0, 4 ) as $storeglut_term ) {
	$storeglut_items = storeglut_get_products(
		array(
			'limit'    => 10,
			'orderby'  => 'popularity',
			'order'    => 'DESC',
			'category' => array( $storeglut_term->slug ),
		)
	);
	if ( $storeglut_items ) {
		$storeglut_panels[] = array(
			'label'    => $storeglut_term->name,
			'products' => $storeglut_items,
		);
	}
}
$storeglut_uid = wp_unique_id( 'sgtabs-' );
?>
<section class="wrap osec">
	<div class="rhead">
		<div><h2><?php echo esc_html( storeglut_get( 'best_title' ) ); ?></h2></div>
		<?php if ( count( $storeglut_panels ) > 1 ) : ?>
			<div class="wtabs" role="tablist" aria-label="<?php echo esc_attr( storeglut_get( 'best_title' ) ); ?>">
				<?php foreach ( $storeglut_panels as $storeglut_i => $storeglut_panel ) : ?>
					<button type="button" role="tab" id="<?php echo esc_attr( $storeglut_uid . '-t' . $storeglut_i ); ?>" aria-controls="<?php echo esc_attr( $storeglut_uid . '-p' . $storeglut_i ); ?>" aria-selected="<?php echo 0 === $storeglut_i ? 'true' : 'false'; ?>" class="<?php echo 0 === $storeglut_i ? 'on' : ''; ?>"><?php echo esc_html( $storeglut_panel['label'] ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php foreach ( $storeglut_panels as $storeglut_i => $storeglut_panel ) : ?>
		<div class="tabpanel" role="tabpanel" id="<?php echo esc_attr( $storeglut_uid . '-p' . $storeglut_i ); ?>" aria-labelledby="<?php echo esc_attr( $storeglut_uid . '-t' . $storeglut_i ); ?>" <?php echo 0 === $storeglut_i ? '' : 'hidden'; ?>>
			<ul class="grid g5 products">
				<?php storeglut_the_product_cards( $storeglut_panel['products'] ); ?>
			</ul>
		</div>
	<?php endforeach; ?>
</section>

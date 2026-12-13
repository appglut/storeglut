<?php
/**
 * Home: hero slider.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_slides = array();
for ( $storeglut_n = 1; $storeglut_n <= 3; $storeglut_n++ ) {
	$storeglut_title = storeglut_get( "slide{$storeglut_n}_title" );
	$storeglut_image = storeglut_get( "slide{$storeglut_n}_image" );
	if ( ! $storeglut_title && ! $storeglut_image ) {
		continue;
	}
	$storeglut_slides[] = array(
		'title' => $storeglut_title,
		'by'    => storeglut_get( "slide{$storeglut_n}_by" ),
		'price' => storeglut_get( "slide{$storeglut_n}_price" ),
		'cat'   => storeglut_get( "slide{$storeglut_n}_cat" ),
		'url'   => storeglut_url_or_shop( "slide{$storeglut_n}_url" ),
		'image' => $storeglut_image,
	);
}

if ( ! $storeglut_slides ) {
	return;
}
?>
<section class="ohero" id="hslide" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured', 'storeglut' ); ?>">
	<?php foreach ( $storeglut_slides as $storeglut_i => $storeglut_slide ) : ?>
		<?php
		$storeglut_heading = 0 === $storeglut_i ? 'h1' : 'h2';
		$storeglut_init    = storeglut_initials( $storeglut_slide['by'] );
		?>
		<div class="sl" role="group" aria-roledescription="slide">
			<div class="wrap">
				<div class="tx">
					<?php if ( $storeglut_slide['cat'] ) : ?>
						<div class="disc2">
							<i><?php storeglut_the_category_icon( sanitize_title( $storeglut_slide['cat'] ) ); ?></i>
							<span>
								<?php
								printf(
									/* translators: %s: category name link. */
									esc_html__( 'Discover more pieces in the %s category', 'storeglut' ),
									'<a href="' . esc_url( $storeglut_slide['url'] ) . '">' . esc_html( storeglut_lower( $storeglut_slide['cat'] ) ) . '</a>'
								);
								?>
							</span>
						</div>
					<?php endif; ?>
					<<?php echo esc_attr( $storeglut_heading ); ?>>
						<?php echo esc_html( $storeglut_slide['title'] ); ?>
						<?php if ( $storeglut_slide['by'] ) : ?>
							<br><?php esc_html_e( 'by', 'storeglut' ); ?> <i class="av" data-i="<?php echo esc_attr( $storeglut_init ); ?>" aria-hidden="true"></i> <?php echo esc_html( $storeglut_slide['by'] ); ?>
						<?php endif; ?>
					</<?php echo esc_attr( $storeglut_heading ); ?>>
					<div class="hbt">
						<a class="btn light" href="<?php echo esc_url( $storeglut_slide['url'] ); ?>"><?php esc_html_e( 'Shop now', 'storeglut' ); ?></a>
						<?php if ( $storeglut_slide['price'] ) : ?>
							<b><?php echo esc_html( $storeglut_slide['price'] ); ?></b>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="im"><img src="<?php echo esc_url( $storeglut_slide['image'] ); ?>" alt="" <?php echo 0 === $storeglut_i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>></div>
		</div>
	<?php endforeach; ?>
	<?php if ( count( $storeglut_slides ) > 1 ) : ?>
		<button type="button" class="sarrow l sprev" aria-label="<?php esc_attr_e( 'Previous slide', 'storeglut' ); ?>">‹</button>
		<button type="button" class="sarrow r snext" aria-label="<?php esc_attr_e( 'Next slide', 'storeglut' ); ?>">›</button>
		<div class="sdots"></div>
	<?php endif; ?>
</section>

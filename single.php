<?php
/**
 * The template for a single post.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$storeglut_meta = '<span>' . esc_html( get_the_date() ) . '</span>';
	$storeglut_cats = get_the_category();
	if ( $storeglut_cats ) {
		$storeglut_meta .= '<span>' . esc_html( $storeglut_cats[0]->name ) . '</span>';
	}
	$storeglut_meta .= '<span>' . esc_html( storeglut_reading_time() ) . '</span>';
	/* translators: %s: author name. */
	$storeglut_meta .= '<span>' . esc_html( sprintf( __( 'By %s', 'storeglut' ), get_the_author() ) ) . '</span>';

	storeglut_page_banner(
		array(
			'title' => esc_html( get_the_title() ),
			'meta'  => $storeglut_meta,
		)
	);
	?>
	<main id="content" class="site-main">
		<div class="wrap blogw">
			<?php get_template_part( 'template-parts/content', 'single' ); ?>
			<?php get_sidebar(); ?>
		</div>

		<?php
		$storeglut_related = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'category__in'        => wp_get_post_categories( get_the_ID() ),
			)
		);
		if ( $storeglut_related->have_posts() ) :
			?>
			<section class="sec ivory">
				<div class="wrap">
					<div class="shead"><span class="eyebrow"><?php esc_html_e( 'Keep reading', 'storeglut' ); ?></span><h2><?php esc_html_e( 'Related articles', 'storeglut' ); ?></h2></div>
					<div class="bgrid bgrid3">
						<?php
						while ( $storeglut_related->have_posts() ) :
							$storeglut_related->the_post();
							get_template_part( 'template-parts/content', 'card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();

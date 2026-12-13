<?php
/**
 * The main template file: the journal (blog) listing.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_home() && ! is_front_page() ) {
	$storeglut_title = single_post_title( '', false );
} else {
	$storeglut_title = __( 'The journal', 'storeglut' );
}

storeglut_page_banner(
	array(
		'title'    => esc_html( $storeglut_title ),
		'subtitle' => __( 'Interiors, styling ideas and care guides from our design team.', 'storeglut' ),
	)
);
?>
<main id="content" class="site-main">
	<div class="wrap blogw">
		<div>
			<?php if ( have_posts() ) : ?>
				<div class="bgrid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>
				<?php storeglut_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();

<?php
/**
 * The template for search results.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

storeglut_page_banner(
	array(
		/* translators: %s: search query. */
		'title' => esc_html( sprintf( __( 'Search results for “%s”', 'storeglut' ), get_search_query() ) ),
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

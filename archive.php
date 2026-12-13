<?php
/**
 * The template for archive pages (categories, tags, authors, dates).
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

storeglut_page_banner(
	array(
		'title'    => wp_kses_post( get_the_archive_title() ),
		'subtitle' => wp_strip_all_tags( get_the_archive_description() ),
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

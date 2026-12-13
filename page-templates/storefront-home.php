<?php
/**
 * Template Name: Storefront Home
 *
 * The storefront home page: hero, categories, products and journal sections,
 * with the page's own content. Assign it to a page and set that page as the
 * homepage in Settings > Reading.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="site-main">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/categories' );
	get_template_part( 'template-parts/home/bestsellers' );
	get_template_part( 'template-parts/home/tags' );
	get_template_part( 'template-parts/home/collections' );
	get_template_part( 'template-parts/home/featured' );
	get_template_part( 'template-parts/home/guide' );
	get_template_part( 'template-parts/home/journal' );

	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<section class="wrap osec home-content">
				<div class="abody entry-content"><?php the_content(); ?></div>
			</section>
			<?php
		endif;
	endwhile;

	get_template_part( 'template-parts/home/story' );
	?>
</main>
<?php
get_footer();

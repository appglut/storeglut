<?php
/**
 * The template for pages.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	storeglut_page_banner( array( 'title' => esc_html( get_the_title() ) ) );

	$storeglut_wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
	?>
	<main id="content" class="site-main">
		<div class="wrap page-wrap<?php echo $storeglut_wide ? ' page-wrap--wide' : ''; ?>">
			<?php get_template_part( 'template-parts/content', 'page' ); ?>
		</div>
	</main>
	<?php
endwhile;

get_footer();

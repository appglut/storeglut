<?php
/**
 * The template for 404 pages.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

storeglut_page_banner( array( 'title' => esc_html__( 'Page not found', 'storeglut' ) ) );
?>
<main id="content" class="site-main">
	<div class="e404">
		<b>404</b>
		<h2><?php esc_html_e( 'This room is still being designed', 'storeglut' ); ?></h2>
		<p><?php esc_html_e( 'The page you are looking for doesn’t exist or has moved.', 'storeglut' ); ?></p>
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'storeglut' ); ?></a>
		<?php if ( storeglut_is_woocommerce_active() ) : ?>
			&nbsp; <a class="btn ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse the shop', 'storeglut' ); ?></a>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();

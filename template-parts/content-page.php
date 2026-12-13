<?php
/**
 * Template part: page content.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'article2 page-article' ); ?>>
	<div class="abody entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page links', 'storeglut' ) . '"><span>' . esc_html__( 'Pages:', 'storeglut' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</article>

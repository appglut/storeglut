<?php
/**
 * The blog sidebar.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="bside fl" aria-label="<?php esc_attr_e( 'Sidebar', 'storeglut' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<?php
		$storeglut_widget_args = array(
			'before_widget' => '<section class="bx widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		);
		the_widget( 'WP_Widget_Search', array( 'title' => __( 'Search', 'storeglut' ) ), $storeglut_widget_args );
		the_widget(
			'WP_Widget_Categories',
			array(
				'title' => __( 'Categories', 'storeglut' ),
				'count' => 1,
			),
			$storeglut_widget_args
		);
		the_widget(
			'WP_Widget_Recent_Posts',
			array(
				'title'  => __( 'Recent posts', 'storeglut' ),
				'number' => 4,
			),
			$storeglut_widget_args
		);
		the_widget( 'WP_Widget_Tag_Cloud', array( 'title' => __( 'Tags', 'storeglut' ) ), $storeglut_widget_args );
		?>
	<?php endif; ?>
</aside>

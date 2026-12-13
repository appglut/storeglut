<?php
/**
 * Home: latest journal posts.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $storeglut_posts->have_posts() ) {
	return;
}
?>
<section class="wrap osec">
	<div class="rhead">
		<div><h2><?php echo esc_html( storeglut_get( 'journal_title' ) ); ?></h2></div>
		<a class="vb" href="<?php echo esc_url( storeglut_journal_url() ); ?>"><?php echo esc_html( storeglut_get( 'journal_link' ) ); ?></a>
	</div>
	<div class="arts">
		<?php
		while ( $storeglut_posts->have_posts() ) :
			$storeglut_posts->the_post();
			$storeglut_cats = get_the_category();
			$storeglut_name = get_the_author();
			$storeglut_init = storeglut_initials( $storeglut_name );
			?>
			<article <?php post_class( 'art' ); ?>>
				<a class="artl" href="<?php the_permalink(); ?>">
					<div class="im">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'storeglut-blog', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( storeglut_image_url( 'room17' ) ); ?>" alt="" loading="lazy">
						<?php endif; ?>
						<span class="au"><i aria-hidden="true"><?php echo esc_html( $storeglut_init ); ?></i><?php echo esc_html( $storeglut_name ); ?></span>
					</div>
					<div class="bd">
						<div class="m"><?php echo $storeglut_cats ? esc_html( $storeglut_cats[0]->name ) . ' / ' : ''; ?><?php echo esc_html( get_the_date() ); ?></div>
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						<span class="more"><?php esc_html_e( 'Continue reading', 'storeglut' ); ?></span>
					</div>
				</a>
			</article>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>

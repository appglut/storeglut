<?php
/**
 * Template part: a post card used in listings.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;
$storeglut_is_feat = ( 0 === $wp_query->current_post && is_home() && ! is_paged() && ! is_search() && ! is_archive() );
$storeglut_cats    = get_the_category();
?>
<article <?php post_class( 'bp' . ( $storeglut_is_feat ? ' feat' : '' ) ); ?>>
	<a class="bpl" href="<?php the_permalink(); ?>">
		<div class="im">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'storeglut-blog', array( 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( storeglut_image_url( 'room17' ) ); ?>" alt="" loading="lazy">
			<?php endif; ?>
			<?php if ( $storeglut_cats ) : ?>
				<span class="cat"><?php echo esc_html( $storeglut_cats[0]->name ); ?></span>
			<?php endif; ?>
		</div>
		<div class="bd">
			<div class="m"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( storeglut_reading_time() ); ?></div>
			<h3><?php the_title(); ?></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
			<span class="more"><?php esc_html_e( 'Continue reading →', 'storeglut' ); ?></span>
		</div>
	</a>
</article>

<?php
/**
 * Template part: a single post.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_author_id = get_the_author_meta( 'ID' );
$storeglut_name      = get_the_author();
$storeglut_initials  = storeglut_initials( $storeglut_name );
?>
<article <?php post_class( 'article2' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="hi"><?php the_post_thumbnail( 'large' ); ?></div>
	<?php endif; ?>

	<div class="abody entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Post pages', 'storeglut' ) . '"><span>' . esc_html__( 'Pages:', 'storeglut' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php if ( has_tag() ) : ?>
		<div class="ashare tagrow"><span><?php esc_html_e( 'Tags', 'storeglut' ); ?></span><?php the_tags( '', '', '' ); ?></div>
	<?php endif; ?>

	<div class="abox">
		<div class="mono sm" aria-hidden="true"><?php echo esc_html( $storeglut_initials ); ?></div>
		<div>
			<small><?php esc_html_e( 'Written by', 'storeglut' ); ?></small>
			<b><?php echo esc_html( $storeglut_name ); ?></b>
			<p><?php echo esc_html( get_the_author_meta( 'description', $storeglut_author_id ) ); ?></p>
		</div>
	</div>

	<?php
	$storeglut_prev = get_previous_post();
	$storeglut_next = get_next_post();
	if ( $storeglut_prev || $storeglut_next ) :
		?>
		<nav class="anav" aria-label="<?php esc_attr_e( 'Post navigation', 'storeglut' ); ?>">
			<?php if ( $storeglut_prev ) : ?>
				<a href="<?php echo esc_url( get_permalink( $storeglut_prev ) ); ?>" rel="prev"><small><?php esc_html_e( '← Previous', 'storeglut' ); ?></small><b><?php echo esc_html( get_the_title( $storeglut_prev ) ); ?></b></a>
			<?php else : ?>
				<span></span>
			<?php endif; ?>
			<?php if ( $storeglut_next ) : ?>
				<a href="<?php echo esc_url( get_permalink( $storeglut_next ) ); ?>" rel="next" style="text-align:right"><small><?php esc_html_e( 'Next →', 'storeglut' ); ?></small><b><?php echo esc_html( get_the_title( $storeglut_next ) ); ?></b></a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</article>

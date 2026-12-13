<?php
/**
 * Home: story / read more block.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! storeglut_get( 'seo_title' ) ) {
	return;
}
$storeglut_list = storeglut_lines( storeglut_get( 'seo_list' ) );
?>
<section class="wrap osec seo">
	<div class="readmore">
		<div class="rmb">
			<h2><?php echo esc_html( storeglut_get( 'seo_title' ) ); ?></h2>
			<p><?php echo wp_kses_post( storeglut_get( 'seo_text' ) ); ?></p>
			<?php if ( storeglut_get( 'seo_sub' ) ) : ?>
				<h3><?php echo esc_html( storeglut_get( 'seo_sub' ) ); ?></h3>
			<?php endif; ?>
			<p><?php echo wp_kses_post( storeglut_get( 'seo_text2' ) ); ?></p>
			<?php if ( $storeglut_list ) : ?>
				<ul>
					<?php foreach ( $storeglut_list as $storeglut_li ) : ?>
						<li><?php echo esc_html( $storeglut_li ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<button type="button" aria-expanded="false"><?php esc_html_e( 'Read more', 'storeglut' ); ?> <span aria-hidden="true">▾</span></button>
	</div>
</section>

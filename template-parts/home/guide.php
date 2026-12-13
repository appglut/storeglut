<?php
/**
 * Home: buying guide with a story card.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_list = array_filter(
	array(
		storeglut_get( 'guide_item1' ),
		storeglut_get( 'guide_item2' ),
		storeglut_get( 'guide_item3' ),
	)
);
$storeglut_card = storeglut_get( 'guide_card_url' );
?>
<section class="wrap osec rules">
	<div class="rl">
		<h2><?php echo esc_html( storeglut_get( 'guide_title' ) ); ?></h2>
		<div class="blobs"><i class="b1"></i><i class="b2"></i><i class="dots"></i><img src="<?php echo esc_url( storeglut_get( 'guide_image' ) ); ?>" alt="" loading="lazy"></div>
	</div>
	<div class="rr">
		<h4><?php echo esc_html( storeglut_get( 'guide_lead' ) ); ?></h4>
		<p><?php echo wp_kses_post( storeglut_get( 'guide_text' ) ); ?></p>
		<?php if ( $storeglut_list ) : ?>
			<ul>
				<?php foreach ( $storeglut_list as $storeglut_li ) : ?>
					<li><?php echo esc_html( $storeglut_li ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="vid" href="<?php echo esc_url( $storeglut_card ? $storeglut_card : storeglut_journal_url() ); ?>">
			<img src="<?php echo esc_url( storeglut_get( 'guide_card_image' ) ); ?>" alt="" loading="lazy">
			<span><small><?php echo esc_html( storeglut_get( 'guide_card_label' ) ); ?></small><b><?php echo esc_html( storeglut_get( 'guide_card_title' ) ); ?></b><i aria-hidden="true">▶</i></span>
		</a>
	</div>
</section>

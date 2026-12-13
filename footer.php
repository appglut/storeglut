<?php
/**
 * The footer template.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_perk_icons = array(
	1 => 'truck',
	2 => 'ret',
	3 => 'sup',
	4 => 'lock',
);
$storeglut_copyright  = storeglut_get( 'copyright' );
?>

<div class="wrap fperks">
	<div class="perks">
		<?php foreach ( $storeglut_perk_icons as $storeglut_n => $storeglut_icon ) : ?>
			<?php if ( storeglut_get( "perk{$storeglut_n}_title" ) ) : ?>
				<div class="perk">
					<?php storeglut_the_icon( $storeglut_icon ); ?>
					<div>
						<b><?php echo esc_html( storeglut_get( "perk{$storeglut_n}_title" ) ); ?></b>
						<span><?php echo esc_html( storeglut_get( "perk{$storeglut_n}_text" ) ); ?></span>
					</div>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</div>

<footer class="footer">
	<div class="wrap">
		<div class="ftop">
			<?php storeglut_logo(); ?>
			<?php
			ob_start();
			storeglut_social_links( 'soc' );
			$storeglut_social = ob_get_clean();
			if ( $storeglut_social ) :
				?>
				<div class="subs"><b><?php esc_html_e( 'Follow us:', 'storeglut' ); ?></b><?php echo wp_kses( $storeglut_social, storeglut_allowed_html() ); ?></div>
			<?php endif; ?>
		</div>

		<div class="fcols">
			<div>
				<h4><?php echo esc_html( storeglut_get( 'footer_links_title' ) ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'storeglut_footer_links_fallback',
					)
				);
				?>
			</div>
			<div class="c2">
				<h4><?php echo esc_html( storeglut_get( 'footer_cats_title' ) ); ?></h4>
				<ul>
					<?php foreach ( storeglut_product_categories( 12 ) as $storeglut_term ) : ?>
						<?php $storeglut_link = get_term_link( $storeglut_term ); ?>
						<?php if ( ! is_wp_error( $storeglut_link ) ) : ?>
							<li><a href="<?php echo esc_url( $storeglut_link ); ?>"><?php echo esc_html( $storeglut_term->name ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="fcontact">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h4><?php echo esc_html( storeglut_get( 'footer_contact_title' ) ); ?></h4>
					<ul class="clist">
						<?php if ( storeglut_get( 'footer_address' ) ) : ?>
							<li><?php storeglut_the_icon( 'pin' ); ?><span><?php echo esc_html( storeglut_get( 'footer_address' ) ); ?></span></li>
						<?php endif; ?>
						<?php if ( storeglut_get( 'topbar_phone' ) ) : ?>
							<li><?php storeglut_the_icon( 'phone' ); ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', storeglut_get( 'topbar_phone' ) ) ); ?>"><?php echo esc_html( storeglut_get( 'topbar_phone' ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( storeglut_get( 'footer_email' ) ) : ?>
							<li><?php storeglut_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( storeglut_get( 'footer_email' ) ) ); ?>"><?php echo esc_html( antispambot( storeglut_get( 'footer_email' ) ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( storeglut_get( 'footer_hours' ) ) : ?>
							<li><span class="hrs"><?php echo esc_html( storeglut_get( 'footer_hours' ) ); ?></span></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="fbot">
			<span>
				<?php
				if ( $storeglut_copyright ) {
					echo esc_html( $storeglut_copyright );
				} else {
					/* translators: 1: year, 2: site name. */
					echo esc_html( sprintf( __( '© %1$s %2$s. All rights reserved.', 'storeglut' ), gmdate( 'Y' ), get_bloginfo( 'name' ) ) );
				}
				?>
			</span>
			<a class="wpcredit" href="<?php echo esc_url( __( 'https://wordpress.org/', 'storeglut' ) ); ?>"><?php esc_html_e( 'Proudly powered by WordPress', 'storeglut' ); ?></a>
		</div>
	</div>
</footer>

<button type="button" id="totop" aria-label="<?php esc_attr_e( 'Back to top', 'storeglut' ); ?>">&uarr;</button>

<?php wp_footer(); ?>
</body>
</html>

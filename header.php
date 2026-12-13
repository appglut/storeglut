<?php
/**
 * The header template.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$storeglut_phone   = storeglut_get( 'topbar_phone' );
$storeglut_cta     = storeglut_get( 'topbar_cta' );
$storeglut_cta_url = storeglut_get( 'topbar_cta_url' );
$storeglut_avatars = array_slice( array_filter( array_map( 'trim', explode( ',', storeglut_get( 'topbar_avatars' ) ) ) ), 0, 3 );
$storeglut_woo     = storeglut_is_woocommerce_active();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'storeglut' ); ?></a>

<div class="topbar">
	<div class="wrap">
		<nav class="l" aria-label="<?php esc_attr_e( 'Top bar', 'storeglut' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'topbar',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'storeglut_topbar_fallback',
				)
			);
			?>
		</nav>
		<div class="r">
			<?php if ( $storeglut_phone ) : ?>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $storeglut_phone ) ); ?>"><?php storeglut_the_icon( 'phone' ); ?><?php echo esc_html( $storeglut_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $storeglut_cta ) : ?>
				<a class="exp" href="<?php echo esc_url( $storeglut_cta_url ? $storeglut_cta_url : home_url( '/' ) ); ?>">
					<?php if ( $storeglut_avatars ) : ?>
						<span class="avs" aria-hidden="true">
							<?php foreach ( $storeglut_avatars as $storeglut_initials ) : ?>
								<i><?php echo esc_html( $storeglut_initials ); ?></i>
							<?php endforeach; ?>
						</span>
					<?php endif; ?>
					<?php echo esc_html( $storeglut_cta ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>

<header class="hdr" id="hdr">
	<div class="wrap hmain">
		<button type="button" class="hbtn burger" id="burger" aria-label="<?php esc_attr_e( 'Open menu', 'storeglut' ); ?>" aria-controls="nav" aria-expanded="false"><?php storeglut_the_icon( 'menu' ); ?></button>
		<?php storeglut_logo(); ?>
		<?php get_search_form( array( 'variant' => 'header' ) ); ?>
		<div class="hic">
			<button type="button" class="hbtn msearch" data-osearch aria-label="<?php esc_attr_e( 'Search', 'storeglut' ); ?>"><?php storeglut_the_icon( 'search' ); ?></button>
			<?php if ( $storeglut_woo ) : ?>
				<a class="lgp" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php storeglut_the_icon( 'user' ); ?>
					<?php echo esc_html( is_user_logged_in() ? __( 'My account', 'storeglut' ) : __( 'Login / Register', 'storeglut' ) ); ?>
				</a>
				<?php storeglut_cart_link(); ?>
			<?php else : ?>
				<a class="lgp" href="<?php echo esc_url( wp_login_url() ); ?>">
					<?php storeglut_the_icon( 'user' ); ?>
					<?php echo esc_html( is_user_logged_in() ? __( 'My account', 'storeglut' ) : __( 'Login', 'storeglut' ) ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<div class="catbar<?php echo has_nav_menu( 'primary' ) ? ' has-menu' : ''; ?>">
		<div class="wrap">
			<nav class="cats" aria-label="<?php esc_attr_e( 'Categories', 'storeglut' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'storeglut_category_bar_fallback',
					)
				);
				?>
			</nav>
			<?php $storeglut_note = storeglut_get( 'delivery_note' ); ?>
			<?php if ( $storeglut_note ) : ?>
				<span class="fsp"><?php echo esc_html( $storeglut_note ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</header>

<div class="ov" id="ov"></div>

<nav class="mnav" id="nav" aria-label="<?php esc_attr_e( 'Mobile menu', 'storeglut' ); ?>">
	<div class="mh">
		<?php storeglut_logo(); ?>
		<button type="button" data-close aria-label="<?php esc_attr_e( 'Close menu', 'storeglut' ); ?>">&times;</button>
	</div>
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
			)
		);
	} else {
		foreach ( storeglut_product_categories( 12 ) as $storeglut_term ) {
			$storeglut_link = get_term_link( $storeglut_term );
			if ( is_wp_error( $storeglut_link ) ) {
				continue;
			}
			echo '<a href="' . esc_url( $storeglut_link ) . '">';
			storeglut_the_category_icon( $storeglut_term->slug );
			echo esc_html( $storeglut_term->name ) . '</a>';
		}
	}
	?>
	<hr>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'storeglut' ); ?></a>
	<?php if ( $storeglut_woo ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop all', 'storeglut' ); ?></a>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'storeglut' ); ?></a>
	<?php endif; ?>
	<a href="<?php echo esc_url( storeglut_journal_url() ); ?>"><?php esc_html_e( 'Journal', 'storeglut' ); ?></a>
</nav>

<div class="sov" id="sov" role="dialog" aria-label="<?php esc_attr_e( 'Search', 'storeglut' ); ?>">
	<button type="button" class="cl" data-close aria-label="<?php esc_attr_e( 'Close search', 'storeglut' ); ?>">&times;</button>
	<?php get_search_form( array( 'variant' => 'overlay' ) ); ?>
	<?php $storeglut_terms = storeglut_product_categories( 6 ); ?>
	<?php if ( $storeglut_terms ) : ?>
		<div class="tg">
			<?php foreach ( $storeglut_terms as $storeglut_term ) : ?>
				<?php $storeglut_link = get_term_link( $storeglut_term ); ?>
				<?php if ( ! is_wp_error( $storeglut_link ) ) : ?>
					<a href="<?php echo esc_url( $storeglut_link ); ?>"><?php echo esc_html( $storeglut_term->name ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>

<?php if ( $storeglut_woo ) : ?>
	<aside class="drawer" id="drawer" aria-label="<?php esc_attr_e( 'Shopping cart', 'storeglut' ); ?>">
		<header>
			<h3><?php esc_html_e( 'Shopping cart', 'storeglut' ); ?></h3>
			<button type="button" class="hbtn" data-close aria-label="<?php esc_attr_e( 'Close cart', 'storeglut' ); ?>" style="font-size:28px">&times;</button>
		</header>
		<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
	</aside>
<?php endif; ?>

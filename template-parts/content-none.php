<?php
/**
 * Template part: nothing found.
 *
 * @package StoreGlut
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="empty">
	<h3><?php esc_html_e( 'Nothing found', 'storeglut' ); ?></h3>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Sorry, nothing matched your search. Please try again with different words.', 'storeglut' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing to show here yet.', 'storeglut' ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</div>

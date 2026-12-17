<?php
/**
 * Plugin Name: StationeryStop – header cart count on block Cart
 * Description: Keeps the Kadence header cart count in step with the WooCommerce block Cart when quantities change or items are removed on the Cart page. Display only: reads the cart store, changes no cart data.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! function_exists( 'is_cart' ) || ! is_cart() || ! has_block( 'woocommerce/cart' ) ) {
			return;
		}
		$deps = array( 'wp-data' );
		if ( wp_script_is( 'wc-blocks-data-store', 'registered' ) ) {
			$deps[] = 'wc-blocks-data-store';
		}
		wp_register_script( 'stationerystop-header-cart-count', false, $deps, '1.0.0', true );
		wp_enqueue_script( 'stationerystop-header-cart-count' );
		wp_add_inline_script(
			'stationerystop-header-cart-count',
			"( function () {
	if ( ! window.wp || ! wp.data || ! wp.data.select( 'wc/store/cart' ) ) { return; }
	var last = null;
	wp.data.subscribe( function () {
		var cart = wp.data.select( 'wc/store/cart' ).getCartData();
		if ( ! cart || typeof cart.itemsCount !== 'number' || cart.itemsCount === last ) { return; }
		last = cart.itemsCount;
		document.querySelectorAll( '.header-cart-total' ).forEach( function ( el ) {
			el.textContent = String( last );
			el.classList.toggle( 'header-cart-is-empty-true', last === 0 );
			el.classList.toggle( 'header-cart-is-empty-false', last !== 0 );
		} );
	}, 'wc/store/cart' );
} )();"
		);
	}
);

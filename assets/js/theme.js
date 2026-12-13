/**
 * StoreGlut front-end behaviour.
 * Mobile menu, search overlay, cart drawer, hero slider, tabs, hotspots,
 * read-more, shop filter toggle, back-to-top and scroll reveal.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var data = window.storeglutData || {};
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	root.classList.add( 'js' );

	function $( selector, scope ) {
		return ( scope || doc ).querySelector( selector );
	}

	function $$( selector, scope ) {
		return Array.prototype.slice.call( ( scope || doc ).querySelectorAll( selector ) );
	}

	/* ---------- overlays: mobile menu, search, cart drawer ---------- */
	var overlay = $( '#ov' );
	var panels = [ '#nav', '#sov', '#drawer' ];
	var lastTrigger = null;

	function closeAll() {
		panels.forEach( function ( selector ) {
			var el = $( selector );
			if ( el ) {
				el.classList.remove( 'open' );
			}
		} );
		if ( overlay ) {
			overlay.classList.remove( 'open' );
		}
		var burger = $( '#burger' );
		if ( burger ) {
			burger.setAttribute( 'aria-expanded', 'false' );
		}
		doc.body.classList.remove( 'no-scroll' );
		if ( lastTrigger ) {
			lastTrigger.focus();
			lastTrigger = null;
		}
	}

	function openPanel( selector, trigger, focusSelector ) {
		var el = $( selector );
		if ( ! el ) {
			return;
		}
		lastTrigger = trigger || null;
		el.classList.add( 'open' );
		if ( overlay && selector !== '#sov' ) {
			overlay.classList.add( 'open' );
		}
		doc.body.classList.add( 'no-scroll' );
		var focusTarget = focusSelector ? $( focusSelector, el ) : null;
		if ( focusTarget ) {
			window.setTimeout( function () {
				focusTarget.focus();
			}, 150 );
		}
	}

	doc.addEventListener( 'click', function ( event ) {
		var target = event.target;
		if ( ! ( target instanceof Element ) ) {
			return;
		}

		var burger = target.closest( '#burger' );
		if ( burger ) {
			burger.setAttribute( 'aria-expanded', 'true' );
			openPanel( '#nav', burger, 'a' );
			return;
		}

		var search = target.closest( '[data-osearch]' );
		if ( search ) {
			openPanel( '#sov', search, 'input[type="search"]' );
			return;
		}

		var cart = target.closest( '.hcart' );
		if ( cart ) {
			// On the cart and checkout pages the link goes straight to the page.
			if ( doc.body.classList.contains( 'woocommerce-cart' ) || doc.body.classList.contains( 'woocommerce-checkout' ) || ! $( '#drawer' ) ) {
				return;
			}
			event.preventDefault();
			openPanel( '#drawer', cart, 'a, button' );
			return;
		}

		if ( target.closest( '[data-close]' ) || target === overlay ) {
			closeAll();
		}
	} );

	doc.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			closeAll();
		}
	} );

	// Open the cart drawer after an AJAX add to cart (WooCommerce triggers this on jQuery).
	if ( window.jQuery ) {
		window.jQuery( doc.body ).on( 'added_to_cart', function () {
			if ( $( '#drawer' ) && ! doc.body.classList.contains( 'woocommerce-cart' ) && ! doc.body.classList.contains( 'woocommerce-checkout' ) ) {
				openPanel( '#drawer', null, null );
			}
		} );
	}

	/* ---------- sticky header shadow ---------- */
	var header = $( '#hdr' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'stuck', window.scrollY > 40 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* ---------- dropdown menus: open to the left near the screen edge ---------- */
	$$( '.cats .menu-item-has-children' ).forEach( function ( item ) {
		var place = function () {
			var menu = $( '.sub-menu', item );
			if ( ! menu ) {
				return;
			}
			menu.classList.remove( 'flip' );
			if ( menu.getBoundingClientRect().right > root.clientWidth ) {
				menu.classList.add( 'flip' );
			}
		};
		item.addEventListener( 'mouseenter', place );
		item.addEventListener( 'focusin', place );
	} );

	/* ---------- hero slider ---------- */
	var hero = $( '#hslide' );
	if ( hero ) {
		var slides = $$( '.sl', hero );
		var dots = $( '.sdots', hero );
		var current = 0;
		var timer = null;

		var show = function ( index ) {
			current = ( index + slides.length ) % slides.length;
			slides.forEach( function ( slide, i ) {
				slide.classList.toggle( 'on', i === current );
				slide.setAttribute( 'aria-hidden', i === current ? 'false' : 'true' );
			} );
			if ( dots ) {
				$$( 'button', dots ).forEach( function ( button, i ) {
					button.classList.toggle( 'on', i === current );
					button.setAttribute( 'aria-current', i === current ? 'true' : 'false' );
				} );
			}
		};

		var stop = function () {
			window.clearInterval( timer );
			timer = null;
		};

		var play = function () {
			stop();
			if ( ! reduceMotion && slides.length > 1 ) {
				timer = window.setInterval( function () {
					show( current + 1 );
				}, 7000 );
			}
		};

		if ( dots ) {
			dots.innerHTML = '';
			slides.forEach( function ( slide, i ) {
				var button = doc.createElement( 'button' );
				button.type = 'button';
				button.setAttribute( 'aria-label', ( data.slide || 'Go to slide %d' ).replace( '%d', i + 1 ) );
				button.addEventListener( 'click', function () {
					show( i );
					play();
				} );
				dots.appendChild( button );
			} );
		}

		var prev = $( '.sprev', hero );
		var next = $( '.snext', hero );
		if ( prev ) {
			prev.addEventListener( 'click', function () {
				show( current - 1 );
				play();
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				show( current + 1 );
				play();
			} );
		}
		hero.addEventListener( 'mouseenter', stop );
		hero.addEventListener( 'mouseleave', play );
		hero.addEventListener( 'focusin', stop );
		hero.addEventListener( 'focusout', play );

		show( 0 );
		play();
	}

	/* ---------- tabs ---------- */
	$$( '.wtabs' ).forEach( function ( tablist ) {
		var tabs = $$( '[role="tab"]', tablist );
		var activate = function ( tab ) {
			tabs.forEach( function ( item ) {
				var selected = item === tab;
				item.classList.toggle( 'on', selected );
				item.setAttribute( 'aria-selected', selected ? 'true' : 'false' );
				item.tabIndex = selected ? 0 : -1;
				var panel = doc.getElementById( item.getAttribute( 'aria-controls' ) );
				if ( panel ) {
					panel.hidden = ! selected;
				}
			} );
		};
		tabs.forEach( function ( tab, i ) {
			tab.addEventListener( 'click', function () {
				activate( tab );
			} );
			tab.addEventListener( 'keydown', function ( event ) {
				var move = 0;
				if ( 'ArrowRight' === event.key ) {
					move = 1;
				} else if ( 'ArrowLeft' === event.key ) {
					move = -1;
				}
				if ( move ) {
					var nextTab = tabs[ ( i + move + tabs.length ) % tabs.length ];
					nextTab.focus();
					activate( nextTab );
				}
			} );
		} );
	} );

	/* ---------- room image hotspots ---------- */
	$$( '.hot' ).forEach( function ( hot ) {
		var button = $( 'button', hot );
		if ( ! button ) {
			return;
		}
		button.addEventListener( 'click', function () {
			var open = hot.classList.toggle( 'open' );
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	} );

	/* ---------- read more ---------- */
	$$( '.readmore' ).forEach( function ( block ) {
		var button = $( 'button', block );
		if ( ! button ) {
			return;
		}
		button.addEventListener( 'click', function () {
			var open = block.classList.toggle( 'open' );
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			button.firstChild.textContent = ( open ? data.readLess || 'Read less' : data.readMore || 'Read more' ) + ' ';
		} );
	} );

	/* ---------- shop filters toggle (small screens) ---------- */
	var filterToggle = $( '#ftoggle' );
	var filters = $( '#shop-filters' );
	if ( filterToggle && filters ) {
		filterToggle.addEventListener( 'click', function () {
			var open = filters.classList.toggle( 'open' );
			filterToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	/* ---------- back to top ---------- */
	var toTop = $( '#totop' );
	if ( toTop ) {
		window.addEventListener(
			'scroll',
			function () {
				toTop.classList.toggle( 'show', window.scrollY > 700 );
			},
			{ passive: true }
		);
		toTop.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: reduceMotion ? 'auto' : 'smooth' } );
		} );
	}

	/* ---------- scroll reveal ---------- */
	if ( 'IntersectionObserver' in window && ! reduceMotion ) {
		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'in' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
		);
		$$( '.rhead, .circ, .mkr, .art, .msn > *' ).forEach( function ( el, i ) {
			el.classList.add( 'rv' );
			if ( i % 4 ) {
				el.classList.add( 'd' + ( i % 4 ) );
			}
			observer.observe( el );
		} );
	}
}() );

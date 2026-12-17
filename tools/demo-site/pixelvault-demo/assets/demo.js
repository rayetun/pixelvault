/**
 * Rail scrollspy.
 *
 * Eight of the rail's entries point at sections of /pro/ rather than at pages
 * of their own. The server cannot know which one a visitor is looking at, so
 * it marks none of them and this marks whichever is actually in view.
 *
 * Progressive enhancement: with JS off the rail still navigates correctly,
 * it just never shows a current section.
 */
( function () {
	'use strict';

	var rows = [].slice.call( document.querySelectorAll( '.pvd-tree a[data-spy]' ) );
	if ( ! rows.length ) {
		return;
	}

	var here = ( window.location.pathname || '/' ).replace( /\/$/, '' );

	// Only spy on rows whose page is the one we are on.
	var mine = rows.filter( function ( a ) {
		return ( a.getAttribute( 'data-spy-path' ) || '' ) === here;
	} );
	if ( ! mine.length ) {
		return;
	}

	var pairs = mine
		.map( function ( a ) {
			var el = document.getElementById( a.getAttribute( 'data-spy' ) );
			return el ? { link: a, section: el } : null;
		} )
		.filter( Boolean );

	pairs.sort( function ( a, b ) {
		// Node.DOCUMENT_POSITION_FOLLOWING === 4
		return ( a.section.compareDocumentPosition( b.section ) & 4 ) ? -1 : 1;
	} );

	if ( ! pairs.length ) {
		return;
	}

	var active = null;

	function mark( link ) {
		if ( link === active ) {
			return;
		}
		if ( active ) {
			active.removeAttribute( 'aria-current' );
		}
		if ( link ) {
			link.setAttribute( 'aria-current', 'true' );

			// Keep the marked row visible without yanking the whole page.
			if ( typeof link.scrollIntoView === 'function' ) {
				link.scrollIntoView( { block: 'nearest' } );
			}
		}
		active = link;
	}

	function update() {
		// Mark the last section whose top has passed a line set a third of the
		// way down the viewport. Deliberately not pixel-matched to the header:
		// the admin bar adds 32px for logged-in users, and an exact threshold
		// made every anchor landing mark the section above the one you asked
		// for.
		var line = Math.max( 140, window.innerHeight * 0.3 );
		var best = null;

		// pairs is in document order, so the last match is the deepest section
		// whose top is above the line — the one being read.
		pairs.forEach( function ( p ) {
			if ( p.section.getBoundingClientRect().top <= line ) {
				best = p.link;
			}
		} );

		mark( best );
	}

	var ticking = false;
	function onScroll() {
		if ( ticking ) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame( function () {
			ticking = false;
			update();
		} );
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll, { passive: true } );
	window.addEventListener( 'hashchange', onScroll );
	update();
}() );

/**
 * Live metadata search.
 *
 * The Pro block is server-rendered on a plain GET, which is the right default:
 * it works with JavaScript off and the results are linkable. On a tour page it
 * reads badly, though — submitting reloads /pro/ and drops you at the top of a
 * long page, so the thing you just searched for is nine screens away.
 *
 * So: intercept the submit, fetch the same URL the form would have gone to,
 * and swap in just the results. Same request, same markup, same URL in the
 * address bar — only without the reload and the lost scroll position. With JS
 * off none of this runs and the form submits normally.
 */
( function () {
	'use strict';

	if ( ! window.fetch || ! window.DOMParser || ! window.history || ! history.pushState ) {
		return;
	}

	var blocks = [].slice.call( document.querySelectorAll( '.pvpro-search' ) );
	if ( ! blocks.length ) {
		return;
	}

	blocks.forEach( function ( block, index ) {
		var form = block.querySelector( '.pvpro-search-form' );
		if ( ! form ) {
			return;
		}

		// Everything after the form is the result set. Gather it into one
		// element so there is a single thing to replace and to announce.
		var results = document.createElement( 'div' );
		results.className = 'pvdemo-results';
		results.setAttribute( 'aria-live', 'polite' );
		results.setAttribute( 'aria-busy', 'false' );

		while ( form.nextSibling ) {
			results.appendChild( form.nextSibling );
		}
		block.appendChild( results );

		var input = form.querySelector( 'input[name="pvpro_q"]' ) || form.querySelector( 'input[type="search"], input[type="text"]' );
		var seq = 0;

		function urlFor( query ) {
			var url = new URL( window.location.href );
			url.search = '';

			// Built fresh each time, and the section hash is added back on
			// push — leaving the old one here appended a second copy.
			url.hash = '';

			// Carry every named field the block renders, not just the query —
			// the folder scope is one of them.
			[].slice.call( form.elements ).forEach( function ( el ) {
				if ( ! el.name || el.disabled ) {
					return;
				}
				if ( ( 'checkbox' === el.type || 'radio' === el.type ) && ! el.checked ) {
					return;
				}
				url.searchParams.set( el.name, el.name === 'pvpro_q' && null !== query ? query : el.value );
			} );

			return url;
		}

		function run( query, push ) {
			var url = urlFor( typeof query === 'string' ? query : null );
			var mine = ++seq;

			// Ask for the block on its own. The full page renders nine live
			// blocks, which turns a search into a several-second wait.
			var fragment = new URL( url.toString() );
			fragment.searchParams.set( 'pvdemo_search', '1' );

			results.setAttribute( 'aria-busy', 'true' );
			block.classList.add( 'is-searching' );

			fetch( fragment.toString(), { credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch' } } )
				.then( function ( res ) {
					if ( ! res.ok ) {
						throw new Error( String( res.status ) );
					}
					return res.text();
				} )
				.then( function ( html ) {
					// A later search already landed; this one is stale.
					if ( mine !== seq ) {
						return;
					}

					var doc = new DOMParser().parseFromString( html, 'text/html' );

					// The fragment holds one block; a whole page would hold
					// this block at its own index.
					var found = doc.querySelectorAll( '.pvpro-search' );
					var fresh = 1 === found.length ? found[ 0 ] : found[ index ];
					if ( ! fresh ) {
						throw new Error( 'no block' );
					}

					var freshForm = fresh.querySelector( '.pvpro-search-form' );
					var frag = document.createDocumentFragment();
					var node = freshForm ? freshForm.nextSibling : fresh.firstChild;

					while ( node ) {
						var next = node.nextSibling;
						frag.appendChild( node );
						node = next;
					}

					results.innerHTML = '';
					results.appendChild( frag );
					results.setAttribute( 'aria-busy', 'false' );
					block.classList.remove( 'is-searching' );

					if ( push ) {
						var section = block.closest ? block.closest( '.pvd-sec' ) : null;
						history.pushState( {}, '', url.toString() + ( section && section.id ? '#' + section.id : '' ) );
					}
				} )
				.catch( function () {
					// Fall back to what the form would have done anyway.
					window.location.href = url.toString();
				} );
		}

		form.addEventListener( 'submit', function ( ev ) {
			ev.preventDefault();
			run( null, true );
		} );

		// The suggested-query chips above the block run the same search rather
		// than navigating, so the page never jumps.
		var section = block.closest ? block.closest( '.pvd-sec' ) : null;
		if ( section && input ) {
			[].slice.call( section.querySelectorAll( 'a.pvd-qchip[href*="pvpro_q="]' ) ).forEach( function ( chip ) {
				chip.addEventListener( 'click', function ( ev ) {
					if ( ev.metaKey || ev.ctrlKey || ev.shiftKey || 1 === ev.button ) {
						return;
					}

					var q = new URL( chip.href, window.location.origin ).searchParams.get( 'pvpro_q' );
					if ( null === q ) {
						return;
					}

					ev.preventDefault();
					input.value = q;
					run( q, true );
				} );
			} );
		}
	} );
}() );

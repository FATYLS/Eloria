/**
 * Eloria — interactions du thème : menu mobile, navigation active, filtres,
 * favoris, panier en tiroir et inscription à la newsletter.
 */
( () => {
	const CONFIG = Object.assign(
		{ shopEmail: '', freeShipping: 150, subscribeUrl: '' },
		window.ELORIA || {}
	);
	const BAG_KEY = 'eloria-bag';

	const $ = ( s, el = document ) => el.querySelector( s );
	const $$ = ( s, el = document ) => [ ...el.querySelectorAll( s ) ];
	const money = ( n ) => '$' + n.toLocaleString( 'en-US' );
	const plural = ( n, one, many ) => `${ n } ${ n === 1 ? one : many }`;

	/* ---------- Menu mobile ---------- */
	const menuButton = $( '#mobile-menu-button' );
	const mobileNav = $( '#mobile-nav' );
	const setMenu = ( open ) => {
		if ( ! menuButton || ! mobileNav ) return;
		mobileNav.classList.toggle( 'open', open );
		menuButton.setAttribute( 'aria-expanded', String( open ) );
		menuButton.setAttribute( 'aria-label', open ? 'Close menu' : 'Open menu' );
	};
	if ( menuButton && mobileNav ) {
		menuButton.addEventListener( 'click', () => setMenu( ! mobileNav.classList.contains( 'open' ) ) );
		$$( 'a', mobileNav ).forEach( ( a ) => a.addEventListener( 'click', () => setMenu( false ) ) );
	}

	/* ---------- Lien actif dans la navigation ---------- */
	const navLinks = $$( '.nav-left a' );
	const hashOf = ( a ) => ( a.getAttribute( 'href' ) || '' ).split( '#' )[ 1 ] || '';
	if ( 'IntersectionObserver' in window && navLinks.length ) {
		const sectionObserver = new IntersectionObserver(
			( entries ) => {
				entries.forEach( ( entry ) => {
					if ( ! entry.isIntersecting ) return;
					navLinks.forEach( ( a ) =>
						a.setAttribute( 'aria-current', String( !! entry.target.id && hashOf( a ) === entry.target.id ) )
					);
				} );
			},
			{ rootMargin: '-45% 0px -50% 0px' }
		);
		const ids = new Set( [ ...navLinks.map( hashOf ), 'bestsellers', 'our-story', 'newsletter' ] );
		ids.forEach( ( id ) => {
			const s = id && document.getElementById( id );
			if ( s ) sectionObserver.observe( s );
		} );
		const hero = $( '.hero' );
		if ( hero ) sectionObserver.observe( hero );
	}

	/* ---------- Filtres des best-sellers ---------- */
	const chips = $$( '.chip' );
	const cards = $$( '.product-card' );
	const filterStatus = $( '#filter-status' );
	const applyFilter = ( cat ) => {
		if ( ! cards.length ) return;
		chips.forEach( ( c ) => c.setAttribute( 'aria-pressed', String( c.dataset.filter === cat ) ) );
		let shown = 0;
		cards.forEach( ( card ) => {
			const match = cat === 'all' || card.dataset.cat === cat;
			card.hidden = ! match;
			if ( match ) shown++;
		} );
		if ( filterStatus ) filterStatus.textContent = plural( shown, 'piece', 'pieces' ) + ' shown';
	};
	chips.forEach( ( c ) => c.addEventListener( 'click', () => applyFilter( c.dataset.filter ) ) );

	// Les liens vers les best-sellers appliquent le bon filtre.
	const filterForLink = ( a ) => {
		const card = a.closest( '.category-card' );
		if ( card ) {
			const cls = [ ...card.classList ].find( ( c ) => c.startsWith( 'cat-' ) );
			if ( cls ) return cls.slice( 4 );
		}
		if ( a.closest( '#personalized' ) ) return 'bracelets';
		return 'all';
	};
	$$( 'a[href$="#bestsellers"]' ).forEach( ( a ) => a.addEventListener( 'click', () => applyFilter( filterForLink( a ) ) ) );

	/* ---------- Favoris ---------- */
	$$( '.favorite' ).forEach( ( btn ) =>
		btn.addEventListener( 'click', () => {
			const on = btn.getAttribute( 'aria-pressed' ) !== 'true';
			const name = btn.closest( '.product-card' ).dataset.name;
			btn.setAttribute( 'aria-pressed', String( on ) );
			btn.setAttribute( 'aria-label', ( on ? 'Remove ' : 'Save ' ) + name + ( on ? ' from favorites' : ' to favorites' ) );
		} )
	);

	/* ---------- Panier ---------- */
	const drawer = $( '#bag-drawer' );
	const backdrop = $( '#drawer-backdrop' );
	const bagBtn = $( '#bag-button' );
	const bagStatus = $( '#bag-status' );
	const closeBtn = $( '#close-bag' );
	if ( ! drawer || ! bagBtn ) return;

	let bag = [];
	try {
		bag = JSON.parse( localStorage.getItem( BAG_KEY ) ) || [];
	} catch ( e ) {
		bag = [];
	}
	const saveBag = () => {
		try {
			localStorage.setItem( BAG_KEY, JSON.stringify( bag.map( ( { name, price, qty } ) => ( { name, price, qty } ) ) ) );
		} catch ( e ) {}
	};
	const thumbFor = ( name ) => {
		const c = cards.find( ( x ) => x.dataset.name === name );
		const img = c && $( '.img-main', c );
		return img ? img.currentSrc || img.src : '';
	};

	const pageRegions = $$( '.wp-site-blocks, #wpadminbar' );
	const openBag = () => {
		drawer.inert = false;
		drawer.classList.add( 'open' );
		backdrop.classList.add( 'open' );
		pageRegions.forEach( ( el ) => ( el.inert = true ) );
		bagBtn.setAttribute( 'aria-expanded', 'true' );
		closeBtn.focus();
	};
	const closeBag = () => {
		drawer.inert = true;
		drawer.classList.remove( 'open' );
		backdrop.classList.remove( 'open' );
		pageRegions.forEach( ( el ) => ( el.inert = false ) );
		bagBtn.setAttribute( 'aria-expanded', 'false' );
		bagBtn.focus();
	};
	bagBtn.addEventListener( 'click', openBag );
	closeBtn.addEventListener( 'click', closeBag );
	backdrop.addEventListener( 'click', closeBag );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key !== 'Escape' ) return;
		if ( drawer.classList.contains( 'open' ) ) closeBag();
		else if ( mobileNav && mobileNav.classList.contains( 'open' ) ) {
			setMenu( false );
			menuButton.focus();
		}
	} );

	const el = ( tag, props = {}, kids = [] ) => {
		const n = Object.assign( document.createElement( tag ), props );
		n.append( ...kids );
		return n;
	};

	const renderBag = () => {
		const box = $( '#drawer-items' );
		box.replaceChildren();
		let total = 0;
		let count = 0;
		bag.forEach( ( item ) => {
			total += item.price * item.qty;
			count += item.qty;
		} );

		if ( ! bag.length ) {
			const link = el( 'a', { href: cards.length ? '#bestsellers' : ( window.location.origin + '/#bestsellers' ), className: 'text-link', textContent: 'Discover our favorites' } );
			link.addEventListener( 'click', closeBag );
			box.append( el( 'div', { className: 'empty-bag' }, [ el( 'p', { textContent: 'Your bag is waiting for something lovely.' } ), link ] ) );
		}

		bag.forEach( ( item ) => {
			const minus = el( 'button', { type: 'button', textContent: '−' } );
			minus.setAttribute( 'aria-label', `Decrease ${ item.name } quantity` );
			minus.onclick = () => {
				item.qty--;
				if ( ! item.qty ) bag = bag.filter( ( x ) => x !== item );
				update( `${ item.name } quantity ${ item.qty || 'removed' }.` );
			};
			const plus = el( 'button', { type: 'button', textContent: '+' } );
			plus.setAttribute( 'aria-label', `Increase ${ item.name } quantity` );
			plus.onclick = () => {
				item.qty++;
				update( `${ item.name } quantity ${ item.qty }.` );
			};
			const qtyOut = el( 'output', { textContent: item.qty } );
			qtyOut.setAttribute( 'aria-label', `Quantity ${ item.qty }` );
			const remove = el( 'button', { type: 'button', className: 'remove-item', textContent: 'Remove' } );
			remove.setAttribute( 'aria-label', `Remove ${ item.name } from bag` );
			remove.onclick = () => {
				bag = bag.filter( ( x ) => x !== item );
				update( `${ item.name } removed from bag.` );
				closeBtn.focus();
			};

			const img = el( 'img', { src: thumbFor( item.name ), alt: '', width: 84, height: 105, decoding: 'async' } );
			box.append(
				el( 'div', { className: 'bag-item' }, [
					img,
					el( 'div', { className: 'bag-info' }, [
						el( 'strong', { textContent: item.name } ),
						el( 'span', { textContent: money( item.price ) } ),
						el( 'div', { className: 'qty' }, [ minus, qtyOut, plus ] ),
						remove,
					] ),
				] )
			);
		} );

		$( '#bag-total' ).textContent = money( total );
		$( '#bag-count' ).textContent = count;
		bagBtn.setAttribute( 'aria-label', `Open shopping bag, ${ plural( count, 'item', 'items' ) }` );
		$( '#drawer-footer' ).hidden = ! bag.length;
		$( '#bag-shipping' ).textContent =
			total >= CONFIG.freeShipping
				? 'Complimentary shipping applies.'
				: `Add ${ money( CONFIG.freeShipping - total ) } more for complimentary shipping.`;

		const lines = bag.map( ( i ) => `${ i.qty } × ${ i.name } — ${ money( i.price * i.qty ) }` ).join( '\n' );
		const body = `Hello ELORIA,\n\nI'd like to order:\n${ lines }\n\nSubtotal: ${ money( total ) }\n\nName:\nShipping address:\n`;
		$( '#checkout' ).href = `mailto:${ CONFIG.shopEmail }?subject=${ encodeURIComponent( 'Order request' ) }&body=${ encodeURIComponent( body ) }`;
		return count;
	};
	const update = ( msg ) => {
		saveBag();
		const count = renderBag();
		if ( msg && bagStatus ) bagStatus.textContent = `${ msg } ${ plural( count, 'item', 'items' ) } in bag.`;
	};

	cards.forEach( ( card ) =>
		$( '.quick-add', card ).addEventListener( 'click', () => {
			const { name } = card.dataset;
			const price = Number( card.dataset.price );
			const existing = bag.find( ( x ) => x.name === name );
			if ( existing ) existing.qty++;
			else bag.push( { name, price, qty: 1 } );
			update( `${ name } added to bag.` );
			openBag();
		} )
	);
	renderBag();

	/* ---------- Newsletter ---------- */
	const form = $( '#newsletter-form' );
	if ( form ) {
		const input = $( '#newsletter-email' );
		const msg = $( '#newsletter-message' );
		const submit = $( '#newsletter-submit' );
		const label = $( 'span', submit );
		const say = ( text, isError = false ) => {
			msg.textContent = text;
			msg.classList.toggle( 'error', isError );
			form.classList.toggle( 'invalid', isError );
			input.setAttribute( 'aria-invalid', String( isError ) );
		};
		input.addEventListener( 'input', () => {
			if ( form.classList.contains( 'invalid' ) && input.validity.valid ) say( '' );
		} );

		form.addEventListener( 'submit', async ( e ) => {
			e.preventDefault();
			const email = input.value.trim();
			if ( ! email ) {
				say( 'Please enter your email address.', true );
				input.focus();
				return;
			}
			if ( ! input.validity.valid ) {
				say( 'That email doesn’t look quite right — try something like name@example.com.', true );
				input.focus();
				return;
			}

			submit.disabled = true;
			label.textContent = 'Subscribing…';
			say( '' );
			try {
				const res = await fetch( CONFIG.subscribeUrl, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify( { email } ),
				} );
				if ( ! res.ok ) throw new Error( String( res.status ) );
				say( 'You’re on the list. Thank you for joining us.' );
				form.reset();
			} catch ( err ) {
				say( 'We couldn’t reach our mailing list just now. Your email is still in the field — please try again in a moment.', true );
			} finally {
				submit.disabled = false;
				label.textContent = 'Subscribe';
			}
		} );
	}
} )();

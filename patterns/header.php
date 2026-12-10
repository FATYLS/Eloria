<?php
/**
 * Title: Header
 * Slug: eloria/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package Eloria
 */

$home = home_url( '/' );
?>
<!-- wp:paragraph {"className":"announcement"} -->
<p class="announcement">Complimentary shipping on orders over $150 · Thoughtfully wrapped, always</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="header-main">
	<nav class="nav-left" aria-label="<?php esc_attr_e( 'Main navigation', 'eloria' ); ?>">
		<a href="<?php echo esc_url( $home . '#categories' ); ?>">Jewelry</a><a href="<?php echo esc_url( $home . '#new-collection' ); ?>">New Arrivals</a><a href="<?php echo esc_url( $home . '#personalized' ); ?>">Personalize</a><a href="<?php echo esc_url( $home . '#gifts' ); ?>">Gifts</a>
	</nav>
	<button id="mobile-menu-button" class="icon-btn mobile-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg></button>
	<a href="<?php echo esc_url( $home ); ?>" class="wordmark" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">ELORIA</a>
	<div class="nav-right">
		<button id="bag-button" class="icon-btn" type="button" aria-label="Open shopping bag, 0 items" aria-expanded="false" aria-controls="bag-drawer"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10a4 4 0 0 1-8 0"/><path d="M3.103 6.034h17.794"/><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"/></svg><span id="bag-count" class="bag-count" aria-hidden="true">0</span></button>
	</div>
</div>
<nav id="mobile-nav" class="mobile-nav" aria-label="<?php esc_attr_e( 'Mobile navigation', 'eloria' ); ?>">
	<a href="<?php echo esc_url( $home . '#categories' ); ?>">Shop Jewelry</a><a href="<?php echo esc_url( $home . '#new-collection' ); ?>">New Arrivals</a><a href="<?php echo esc_url( $home . '#bestsellers' ); ?>">Best Sellers</a><a href="<?php echo esc_url( $home . '#personalized' ); ?>">Personalize</a><a href="<?php echo esc_url( $home . '#gifts' ); ?>">Gifts</a><a href="<?php echo esc_url( $home . '#our-story' ); ?>">Our Story</a>
</nav>
<!-- /wp:html -->

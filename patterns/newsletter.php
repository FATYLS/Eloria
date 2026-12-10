<?php
/**
 * Title: Newsletter
 * Slug: eloria/newsletter
 * Categories: eloria
 * Description: Email sign-up saved in WordPress (Tools → Eloria newsletter).
 *
 * @package Eloria
 */

?>
<!-- wp:group {"tagName":"section","anchor":"newsletter","className":"newsletter","layout":{"type":"default"}} -->
<section id="newsletter" class="wp-block-group newsletter">
<!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">A note from ELORIA</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Something lovely in your inbox.</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Be first to know about new collections, stories, and little moments of beauty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<form id="newsletter-form" class="newsletter-form" novalidate>
	<label for="newsletter-email" class="screen-reader-text">Email address</label>
	<input id="newsletter-email" name="email" type="email" placeholder="Your email address" autocomplete="email" required aria-describedby="newsletter-message">
	<button id="newsletter-submit" type="submit"><span>Subscribe</span><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></button>
</form>
<p id="newsletter-message" class="form-message" role="status" aria-live="polite"></p>
<!-- /wp:html -->
</section>
<!-- /wp:group -->

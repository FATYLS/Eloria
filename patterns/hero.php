<?php
/**
 * Title: Hero
 * Slug: eloria/hero
 * Categories: eloria
 * Description: Full-width photo with headline and call to action.
 *
 * @package Eloria
 */

?>
<!-- wp:group {"tagName":"section","className":"hero","layout":{"type":"default"}} -->
<section class="wp-block-group hero">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-media"} -->
<figure class="wp-block-image size-full hero-media"><img src="<?php echo eloria_img( 'hero.webp' ); ?>" alt="Woman wearing layered gold chain necklaces against a soft grey background."/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"hero-content","layout":{"type":"default"}} -->
<div class="wp-block-group hero-content">
<!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">The art of being you</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hero-title"} -->
<h1 class="wp-block-heading hero-title">Made to<br>mean more.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hero-lead"} -->
<p class="hero-lead">Modern heirlooms for every version of you. Discover jewelry that becomes part of your story.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-light"} -->
<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button" href="#new-collection">Explore the collection</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

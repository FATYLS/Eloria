<?php
/**
 * Title: Footer
 * Slug: eloria/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Eloria
 */

$home  = home_url( '/' );
$email = eloria_shop_email();
?>
<!-- wp:group {"className":"footer-grid","layout":{"type":"default"}} -->
<div class="wp-block-group footer-grid">
<!-- wp:group {"className":"footer-about","layout":{"type":"default"}} -->
<div class="wp-block-group footer-about">
<!-- wp:paragraph {"className":"footer-brand"} -->
<p class="footer-brand">ELORIA</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"footer-brand-copy"} -->
<p class="footer-brand-copy">Contemporary jewelry for the moments that become your story.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"footer-links","layout":{"type":"default"}} -->
<div class="wp-block-group footer-links">
<!-- wp:heading {"level":3,"className":"footer-heading"} -->
<h3 class="wp-block-heading footer-heading">Explore</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#categories' ); ?>">All jewelry</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#new-collection' ); ?>">New collection</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#bestsellers' ); ?>">Best sellers</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#personalized' ); ?>">Personalize</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"footer-links","layout":{"type":"default"}} -->
<div class="wp-block-group footer-links">
<!-- wp:heading {"level":3,"className":"footer-heading"} -->
<h3 class="wp-block-heading footer-heading">Discover</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#our-story' ); ?>">Our story</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#gifts' ); ?>">The gift edit</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $home . '#newsletter' ); ?>">The newsletter</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"footer-links","layout":{"type":"default"}} -->
<div class="wp-block-group footer-links">
<!-- wp:heading {"level":3,"className":"footer-heading"} -->
<h3 class="wp-block-heading footer-heading">Here to help</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( $email ); ?>">Contact us</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( $email ); ?>?subject=Shipping%20enquiry">Shipping enquiries</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( $email ); ?>?subject=Care%20enquiry">Jewelry care</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"footer-bottom","layout":{"type":"default"}} -->
<div class="wp-block-group footer-bottom">
<!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> ELORIA. Made for the moments that matter.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Thoughtfully designed, endlessly worn.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

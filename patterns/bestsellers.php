<?php
/**
 * Title: Best sellers
 * Slug: eloria/bestsellers
 * Categories: eloria
 * Description: Filterable product grid with add-to-bag and favorites.
 *
 * @package Eloria
 */

$eloria_products = array(
	array(
		'cat'    => 'necklaces',
		'name'   => 'The Solis Necklace',
		'price'  => 128,
		'detail' => '18k gold vermeil',
		'badge'  => 'Bestseller',
		'img'    => 'solis.webp',
		'alt'    => 'Gold beaded chain necklace on folded cream paper.',
		'hover'  => 'solis-alt.webp',
	),
	array(
		'cat'    => 'rings',
		'name'   => 'The Aura Ring',
		'price'  => 96,
		'detail' => '18k gold vermeil',
		'badge'  => 'Most loved',
		'img'    => 'aura.webp',
		'alt'    => 'Stacked gold and rose-gold rings with pavé details on a cream rope.',
		'hover'  => 'aura-alt.webp',
	),
	array(
		'cat'    => 'bracelets',
		'name'   => 'The Celeste Bracelet',
		'price'  => 142,
		'detail' => 'Gold-plated sterling silver',
		'badge'  => '',
		'img'    => 'celeste.webp',
		'alt'    => 'Gold cuff bracelet with butterfly and bee charms on soft linen.',
		'hover'  => 'celeste-alt.webp',
	),
	array(
		'cat'    => 'earrings',
		'name'   => 'The Lumière Earrings',
		'price'  => 110,
		'detail' => '18k gold vermeil',
		'badge'  => 'New',
		'img'    => 'lumiere.webp',
		'alt'    => 'Pair of polished gold hoop earrings with a twisted silver inlay.',
		'hover'  => 'lumiere-alt.webp',
	),
);
$eloria_heart = '<svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/></svg>';
?>
<!-- wp:group {"tagName":"section","anchor":"bestsellers","className":"section-pad bestsellers","layout":{"type":"default"}} -->
<section id="bestsellers" class="wp-block-group section-pad bestsellers">
<!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head">
<!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Forever favorites</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">The pieces you love most</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>The ones worth keeping close. Discover our most-loved designs.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="filters" role="group" aria-label="Filter by category">
	<button class="chip" type="button" data-filter="all" aria-pressed="true">All</button>
	<button class="chip" type="button" data-filter="necklaces" aria-pressed="false">Necklaces</button>
	<button class="chip" type="button" data-filter="rings" aria-pressed="false">Rings</button>
	<button class="chip" type="button" data-filter="bracelets" aria-pressed="false">Bracelets</button>
	<button class="chip" type="button" data-filter="earrings" aria-pressed="false">Earrings</button>
</div>
<p id="filter-status" class="screen-reader-text" role="status" aria-live="polite"></p>
<div class="products">
<?php foreach ( $eloria_products as $p ) : ?>
	<article class="product-card" data-cat="<?php echo esc_attr( $p['cat'] ); ?>" data-name="<?php echo esc_attr( $p['name'] ); ?>" data-price="<?php echo (int) $p['price']; ?>">
		<div class="product-image">
			<img class="img-main" src="<?php echo eloria_img( $p['img'] ); ?>" width="480" height="600" alt="<?php echo esc_attr( $p['alt'] ); ?>" loading="lazy" decoding="async">
			<img class="img-alt" src="<?php echo eloria_img( $p['hover'] ); ?>" width="480" height="600" alt="" loading="lazy" decoding="async">
			<?php if ( $p['badge'] ) : ?><span class="product-badge"><?php echo esc_html( $p['badge'] ); ?></span><?php endif; ?>
			<button class="favorite" type="button" aria-label="Save <?php echo esc_attr( $p['name'] ); ?> to favorites" aria-pressed="false"><?php echo $eloria_heart; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<button class="quick-add" type="button" aria-label="Add <?php echo esc_attr( $p['name'] ); ?> to bag, $<?php echo (int) $p['price']; ?>">Add to bag — $<?php echo (int) $p['price']; ?></button>
		</div>
		<div class="product-meta"><h3><?php echo esc_html( $p['name'] ); ?></h3><span>$<?php echo (int) $p['price']; ?></span></div>
		<p class="product-detail"><?php echo esc_html( $p['detail'] ); ?></p>
	</article>
<?php endforeach; ?>
</div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"cta-link center-action"} -->
<p class="cta-link center-action"><a href="#categories">Browse by category</a></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

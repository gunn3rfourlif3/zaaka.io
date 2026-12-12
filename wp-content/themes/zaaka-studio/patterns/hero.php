<?php
/**
 * Title: Hero
 * Slug: zaaka/hero
 * Categories: zaaka, banner
 * Description: Dark opening statement with gradient field.
 */
?>
<!-- wp:group {"align":"full","className":"zk-hero zk-dark","backgroundColor":"void","textColor":"paper","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px","wideSize":"1280px"}} -->
<div class="wp-block-group alignfull zk-hero zk-dark has-paper-color has-void-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">

<!-- wp:paragraph {"className":"is-style-eyebrow zk-reveal"} -->
<p class="is-style-eyebrow zk-reveal">Design and engineering studio</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"align":"wide","className":"zk-reveal","textColor":"paper","fontSize":"mega"} -->
<h1 class="wp-block-heading alignwide zk-reveal has-paper-color has-text-color has-mega-font-size">Your <span class="zk-mark">platform</span>. Your <span class="zk-mark">brand</span>. One studio.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zk-measure zk-reveal","textColor":"mist","fontSize":"lg","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<p class="zk-measure zk-reveal has-mist-color has-text-color has-lg-font-size" style="margin-top:var(--wp--preset--spacing--30)">The systems your business runs on and the brand that sells it, built in Johannesburg by one team from first sketch to production — so nothing is lost between the design and the code.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"zk-reveal","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons zk-reveal" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Start a project</a></div><!-- /wp:button -->
<!-- wp:button {"className":"is-style-ghost"} --><div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="/work/">See the work</a></div><!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:html -->
<div class="zk-hero__facts zk-reveal"><?php echo zaaka_studio_facts_markup(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></div>
<!-- /wp:html -->


</div>
<!-- /wp:group -->

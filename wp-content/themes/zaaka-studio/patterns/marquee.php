<?php
/**
 * Title: Studio facts
 * Slug: zaaka/marquee
 * Categories: zaaka
 * Description: The plain facts of the studio, in a ruled strip under the hero.
 *
 * The home page shows these facts inside the hero (patterns/hero.php); this
 * pattern is the same strip on its own, for other pages. Until 1.13 this slot held a scrolling ticker of capabilities. A ticker reads
 * as a start-up; the people who sign off a platform build want to know who they
 * would be dealing with, where, and on what terms. The slug is kept so the
 * front-page template and any saved copy of it still resolve.
 */
?>
<!-- wp:group {"align":"full","className":"zk-dark zk-facts-band","backgroundColor":"void","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1280px","wideSize":"1280px"}} -->
<div class="wp-block-group alignfull zk-dark zk-facts-band has-void-background-color has-background" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:html -->
<?php echo zaaka_studio_facts_markup(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
<!-- /wp:html -->
</div>
<!-- /wp:group -->

<?php
/**
 * Title: Home Journal
 * Slug: interior-design-fse-theme/home-journal
 * Categories: posts, interior-design-fse-theme-patterns
 * Viewport width: 1440
 * Description: The three latest posts as cards with a photo, a category, a title and a short text.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"anchor":"journal","metadata":{"name":"<?php echo esc_html_x( 'Journal', 'Name of the journal section', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="journal" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section Heading', 'Name of the group holding a section label and heading', 'interior-design-fse-theme' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary"} -->
<p class="is-style-eyebrow has-primary-color has-text-color"><?php esc_html_e( 'Journal', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php esc_html_e( 'Notes from the studio', 'interior-design-fse-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"taxQuery":null,"parents":[]},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Post', 'Name of the group wrapping one post card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"},"dimensions":{"minHeight":"100%"}},"backgroundColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium);min-height:100%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"large","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-terms {"term":"category","className":"is-style-pill"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"letterSpacing":"-0.02em","lineHeight":"1.25"}},"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":15,"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No posts have been published yet.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

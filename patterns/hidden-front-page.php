<?php
/**
 * Title: Home
 * Slug: interior-design-fse-theme/hidden-front-page
 * Template Types: front-page
 * Inserter: no
 * Description: The Home template. It has the theme header, the home page sections, and the theme footer.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Body', 'Name of the main content area group', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"bottom":"var:preset|spacing|70"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0;padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"interior-design-fse-theme/home-hero"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-about"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-facts"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-services"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-process"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-testimonials"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-contact"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-journal"} /-->

<!-- wp:pattern {"slug":"interior-design-fse-theme/home-faqs"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->

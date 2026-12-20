<?php
/**
 * Title: Home Hero
 * Slug: interior-design-fse-theme/home-hero
 * Categories: banner, interior-design-fse-theme-patterns
 * Viewport width: 1440
 * Description: A panel in the brand color with a large heading, a short text and two buttons, beside a tall photo with a round badge.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero', 'Name of the hero section', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0"><!-- wp:columns {"align":"wide","style":{"dimensions":{"minHeight":"660px"},"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide" style="min-height:660px"><!-- wp:column {"width":"58.33%","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"}}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-column has-white-color has-primary-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--large);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);flex-basis:58.33%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Interior design studio', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Text', 'Name of the group holding the hero heading, text and buttons', 'interior-design-fse-theme' ); ?>"},"layout":{"type":"constrained","contentSize":"480px","wideSize":"100%","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"align":"wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"display"} -->
<h1 class="wp-block-heading alignwide has-display-font-size" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Rooms that feel like you live there', 'interior-design-fse-theme' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We plan, design and finish homes that are calm to look at and easy to use every day.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"backgroundColor":"white","textColor":"primary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background wp-element-button" href="#contact"><?php esc_html_e( 'Book a visit', 'interior-design-fse-theme' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"white","className":"is-style-outline","style":{":hover":{"color":{"background":"var:preset|color|primary-dark","text":"var:preset|color|white"}}},"borderColor":"secondary"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color has-border-color has-secondary-border-color wp-element-button" href="#services"><?php esc_html_e( 'Our services', 'interior-design-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"41.66%","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-1.webp","alt":"<?php esc_attr_e( 'Green living room with a curved cream sofa, an olive tree and a tall window', 'interior-design-fse-theme' ); ?>","dimRatio":0,"minHeight":480,"contentPosition":"bottom left","isDark":false,"style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left" style="border-radius:var(--wp--preset--border-radius--large);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:480px"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Green living room with a curved cream sofa, an olive tree and a tall window', 'interior-design-fse-theme' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-1.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Badge', 'Name of the round badge on the hero photo', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|pill"},"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group is-hero-badge has-contrast-color has-base-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"align":"center","className":"is-style-statement","style":{"typography":{"lineHeight":"1"}},"textColor":"primary","fontSize":"xx-large"} -->
<p class="has-text-align-center is-style-statement has-primary-color has-text-color has-xx-large-font-size" style="line-height:1"><?php echo esc_html_x( '18', 'Number of years shown on the hero badge', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","fontSize":"x-small"} -->
<p class="has-text-align-center has-x-small-font-size"><?php esc_html_e( 'Years of design', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

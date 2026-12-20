<?php
/**
 * Title: Home Testimonials
 * Slug: interior-design-fse-theme/home-testimonials
 * Categories: testimonials, interior-design-fse-theme-patterns
 * Viewport width: 1440
 * Description: A warm panel with a large client quote, a photo and a name.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Testimonials', 'Name of the testimonials section', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Testimonials Panel', 'Name of the colored panel behind the client quotes', 'interior-design-fse-theme' ); ?>"},"align":"wide","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"}}}},"backgroundColor":"secondary","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide has-secondary-background-color has-background" style="border-radius:var(--wp--preset--border-radius--large);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"lineHeight":"1.6"}}} -->
<h2 class="wp-block-heading is-style-eyebrow" style="margin-top:0;margin-bottom:0;line-height:1.6"><?php esc_html_e( 'Clients', 'interior-design-fse-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Testimonial', 'Name of the group holding one client quote', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Quote', 'Name of the group holding the words of a client', 'interior-design-fse-theme' ); ?>"},"layout":{"type":"constrained","contentSize":"960px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-statement","fontSize":"xx-large"} -->
<p class="is-style-statement has-xx-large-font-size"><?php esc_html_e( 'They listened first. The house is calmer, lighter, and it still feels like ours.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Client', 'Name of the row holding the photo and name of a client', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Client Photo', 'Name of the round group behind a client photo', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|pill"}},"backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-radius:var(--wp--preset--border-radius--pill)"><!-- wp:image {"width":"56px","height":"56px","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|pill"}}} -->
<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/client-1.webp" alt="" style="border-radius:var(--wp--preset--border-radius--pill);object-fit:cover;width:56px;height:56px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Client Name', 'Name of the group holding the name and project of a client', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-style:normal;font-weight:700"><?php esc_html_e( 'Helen M.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Whole house redesign', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

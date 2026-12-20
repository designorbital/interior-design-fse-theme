<?php
/**
 * Title: Contact Panel
 * Slug: interior-design-fse-theme/contact-panel
 * Categories: contact, call-to-action, interior-design-fse-theme-patterns
 * Viewport width: 1440
 * Description: A wide panel in the brand color with a heading, a short text and two buttons.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Contact', 'Name of the contact section', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Contact Panel', 'Name of the colored panel with a contact heading and buttons', 'interior-design-fse-theme' ); ?>"},"align":"wide","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"}}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide has-white-color has-primary-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--large);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Contact Text', 'Name of the group holding the contact heading and buttons', 'interior-design-fse-theme' ); ?>"},"style":{"layout":{"selfStretch":"fixed","flexSize":"720px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Get in touch', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}},"fontSize":"xxx-large"} -->
<h2 class="wp-block-heading has-xxx-large-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php esc_html_e( 'Show us the room that bothers you most', 'interior-design-fse-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'One visit is enough to tell you which service fits, and which one you can skip.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"white","textColor":"primary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Book a visit', 'interior-design-fse-theme' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"white","className":"is-style-outline","style":{":hover":{"color":{"background":"var:preset|color|primary-dark","text":"var:preset|color|white"}}},"borderColor":"secondary"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color has-border-color has-secondary-border-color wp-element-button" href="tel:+15550100"><?php esc_html_e( 'Call us', 'interior-design-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

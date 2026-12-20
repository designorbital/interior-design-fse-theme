<?php
/**
 * Title: Footer
 * Slug: interior-design-fse-theme/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport width: 1440
 * Description: The theme’s default footer, on the brand color with rounded top corners. It has the site title with a short text, a menu, contact details, and a row with the copyright and social links.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Footer', 'Name of the footer group', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|large","topRight":"var:preset|border-radius|large"}},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|60"},"elements":{"link":{"color":{"text":"var:preset|color|white"},":hover":{"color":{"text":"var:preset|color|white"}}}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background has-link-color" style="border-top-left-radius:var(--wp--preset--border-radius--large);border-top-right-radius:var(--wp--preset--border-radius--large);margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"340px","justifyContent":"left"}} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:site-title {"level":0,"fontSize":"x-large"} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Homes planned, designed and finished by one small team.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'Footer', 'Accessible name of the footer navigation', 'interior-design-fse-theme' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'interior-design-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#about' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Services', 'interior-design-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#services' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'interior-design-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/blog/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact', 'interior-design-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#contact' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( '12 Example Street', 'interior-design-fse-theme' ); ?><br><?php esc_html_e( 'Your City', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copyright and Social Links', 'Name of the group holding the copyright and social links', 'interior-design-fse-theme' ); ?>"},"align":"wide","style":{"border":{"top":{"color":"var:preset|color|secondary","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--secondary);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copyright and Credits', 'Name of the group holding the copyright and theme credit lines', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">
<?php
printf(
	'%1$s %2$s <a href="%3$s">%4$s</a>. %5$s',
	esc_html__( '&copy;', 'interior-design-fse-theme' ),
	esc_html( wp_date( 'Y' ) ),
	esc_url( home_url( '/' ) ),
	esc_html( get_bloginfo( 'name', 'display' ) ),
	esc_html__( 'All rights reserved.', 'interior-design-fse-theme' )
);
?>
</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">
<?php
printf(
	'<a href="%1$s" target="_blank">%2$s</a> &sdot; %3$s <a href="%4$s" target="_blank">%5$s</a>',
	esc_url( 'https://designorbital.com/wordpress-theme/free-interior-design-fse-architecture-decoration-wordpress-theme/' ),
	esc_html__( 'Interior Design FSE Theme', 'interior-design-fse-theme' ),
	esc_html__( 'Powered by', 'interior-design-fse-theme' ),
	esc_url( __( 'https://wordpress.org/', 'interior-design-fse-theme' ) ),
	esc_html__( 'WordPress', 'interior-design-fse-theme' )
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links has-small-icon-size is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"pinterest"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

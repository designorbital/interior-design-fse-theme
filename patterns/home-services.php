<?php
/**
 * Title: Home Services
 * Slug: interior-design-fse-theme/home-services
 * Categories: services, interior-design-fse-theme-patterns
 * Viewport width: 1440
 * Description: Nine service cards in a simple grid of three columns, each with a photo, a heading and a short text.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"anchor":"services","metadata":{"name":"<?php echo esc_html_x( 'Services', 'Name of the services section', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="services" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section Heading', 'Name of the group holding a section label and heading', 'interior-design-fse-theme' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary"} -->
<p class="is-style-eyebrow has-primary-color has-text-color"><?php esc_html_e( 'Services', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php esc_html_e( 'Take the whole service, or only the part you need', 'interior-design-fse-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Services Grid', 'Name of the group holding the service cards', 'interior-design-fse-theme' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"},"@tablet":{"layout":{"columnCount":2}},"@mobile":{"layout":{"columnCount":1}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-1.webp" alt="<?php esc_attr_e( 'Open-plan ground floor with a kitchen, dining table and sitting area', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Full home design', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'One plan for every room, so the house reads as a whole.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-2.webp" alt="<?php esc_attr_e( 'Green kitchen island with a stone top and oak stools', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Kitchens and dining', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Layouts that work on a busy morning, with joinery made to fit.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-3.webp" alt="<?php esc_attr_e( 'Stone bathroom with a freestanding bath and an oak vanity', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Bathrooms', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Durable surfaces, good light and somewhere to put things.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-4.webp" alt="<?php esc_attr_e( 'Living room with an oak floor, a linen sofa and green shelves', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Living rooms', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Seating, shelves and rugs planned around how you use the room.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-5.webp" alt="<?php esc_attr_e( 'Bedroom with linen bedding and doors open to a garden', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Bedrooms', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Calm rooms with soft light and storage that hides the clutter.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-6.webp" alt="<?php esc_attr_e( 'Hallway with oak storage, a green bench and a view of a lake', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Hallways and storage', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Built-in storage that keeps the entrance clear and tidy.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-7.webp" alt="<?php esc_attr_e( 'Paper pendant lamp glowing over a round oak table', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Lighting plans', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Layered light drawn before the electrician arrives.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-8.webp" alt="<?php esc_attr_e( 'Armchair with a side table, a floor lamp and a wool rug', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Furniture and styling', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Pieces chosen, ordered and placed for you.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Service', 'Name of the group wrapping one service card', 'interior-design-fse-theme' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"blockGap":"0"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium)"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|medium","topRight":"var:preset|border-radius|medium","bottomLeft":"0px","bottomRight":"0px"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/services-9.webp" alt="<?php esc_attr_e( 'Empty room with worn carpet and old floral wallpaper', 'interior-design-fse-theme' ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--medium);border-top-right-radius:var(--wp--preset--border-radius--medium);border-bottom-left-radius:0px;border-bottom-right-radius:0px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Text', 'Name of the group holding the text of a card', 'interior-design-fse-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Renovation planning', 'interior-design-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'A clear plan, budget and order of work before the builders start.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

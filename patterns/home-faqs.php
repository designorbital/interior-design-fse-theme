<?php
/**
 * Title: Home FAQs
 * Slug: interior-design-fse-theme/home-faqs
 * Categories: text, interior-design-fse-theme-patterns
 * Viewport width: 1440
 * Description: A heading and a short text beside five questions that open and close.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

?>
<!-- wp:group {"anchor":"faqs","metadata":{"name":"<?php echo esc_html_x( 'FAQs', 'Name of the questions section', 'interior-design-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="faqs" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"33.33%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"primary"} -->
<p class="is-style-eyebrow has-primary-color has-text-color"><?php esc_html_e( 'FAQs', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php esc_html_e( 'Before you book', 'interior-design-fse-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'If your question is not here, call us. A person answers.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:accordion {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item {"openByDefault":true,"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"white"} -->
<div class="wp-block-accordion-item is-open has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:accordion-heading {"openByDefault":true,"style":{"border":{"top":{"width":"0px","style":"none"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-medium-font-size" style="border-top-style:none;border-top-width:0px;line-height:1.4"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'How does a project start?', 'interior-design-fse-theme' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'With a visit to your home. We look at the rooms, talk about how you live, and agree what matters most before any drawing begins.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"white"} -->
<div class="wp-block-accordion-item has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:accordion-heading {"style":{"border":{"top":{"width":"0px","style":"none"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-medium-font-size" style="border-top-style:none;border-top-width:0px;line-height:1.4"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Can you work with furniture we already own?', 'interior-design-fse-theme' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Yes. We list the pieces you want to keep at the first visit and plan the room around them.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"white"} -->
<div class="wp-block-accordion-item has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:accordion-heading {"style":{"border":{"top":{"width":"0px","style":"none"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-medium-font-size" style="border-top-style:none;border-top-width:0px;line-height:1.4"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Do you manage the builders?', 'interior-design-fse-theme' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'We can. You choose between design only, or design with full project management until handover.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"white"} -->
<div class="wp-block-accordion-item has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:accordion-heading {"style":{"border":{"top":{"width":"0px","style":"none"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-medium-font-size" style="border-top-style:none;border-top-width:0px;line-height:1.4"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'How is the design fee worked out?', 'interior-design-fse-theme' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'It depends on the number of rooms and how much of the work we manage. You get a fixed written quote after the first visit.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"white"} -->
<div class="wp-block-accordion-item has-white-background-color has-background" style="border-radius:var(--wp--preset--border-radius--medium);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:accordion-heading {"style":{"border":{"top":{"width":"0px","style":"none"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-medium-font-size" style="border-top-style:none;border-top-width:0px;line-height:1.4"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Can you help with a single room?', 'interior-design-fse-theme' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Of course. Many clients start with one room and come back when they are ready for the next.', 'interior-design-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

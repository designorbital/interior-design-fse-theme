<?php
/**
 * Admin notice that offers DesignOrbital Starter Blocks (Dashboard and Themes screens).
 *
 * Loaded by Interior_Design_FSE_Theme_Theme_Info::render_theme_notification(), so $this is that class.
 * Permanently dismissible; the Theme Info page keeps the same banner as page content.
 *
 * @package Interior Design FSE Theme
 * @since Interior Design FSE Theme 1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="notice notice-info is-dismissible interior-design-fse-theme-notice" style="padding:0;overflow:hidden">
	<?php $this->render_banner( 'notice' ); ?>
</div>

<?php

/**
 * Logo of the header (Settings → Configuration), or the site name without
 * one, linked to the homepage. Also on the 500 page (system-page.php).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$logoId = optelya_logo_id();
?>
<a class="brand site-header__brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
    <?php if ($logoId > 0) : ?>
        <?php echo wp_get_attachment_image($logoId, 'medium', false, ['class' => 'site-header__logo', 'alt' => get_bloginfo('name'), 'loading' => 'eager', 'decoding' => 'async']); ?>
    <?php else : ?>
        <?php bloginfo('name'); ?>
    <?php endif; ?>
</a>

<?php

/**
 * First stop of the keyboard, to the main content (RGAA 12.7). On every page,
 * the 500 included (system-page.php).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<a class="skip-link" href="#<?php echo esc_attr(OPTELYA_MAIN_CONTENT_ID); ?>"><?php esc_html_e('Aller au contenu', 'optelya'); ?></a>

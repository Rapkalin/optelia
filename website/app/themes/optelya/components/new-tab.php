<?php
/**
 * After the label of a link that opens a new tab (RGAA 13.2): an arrow seen,
 * the words read.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<span class="new-tab" aria-hidden="true">↗</span><span class="visually-hidden"> <?php esc_html_e('(nouvel onglet)', 'optelya'); ?></span>

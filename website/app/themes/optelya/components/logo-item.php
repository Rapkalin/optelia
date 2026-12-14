<?php
/**
 * A logo of the references row: its name is what a screen reader says.
 *
 * @param int    $args['image_id']
 * @param string $args['name']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<li class="logos__item">
    <?php echo wp_get_attachment_image((int) ($args['image_id'] ?? 0), 'medium', false, [
        'class' => 'logos__image',
        'alt' => (string) ($args['name'] ?? ''),
        'loading' => 'lazy',
        'draggable' => 'false',
    ]); ?>
</li>

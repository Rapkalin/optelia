<?php
/**
 * A text typed in the admin, one paragraph per block of lines.
 *
 * @param string $args['text']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$paragraphs = optelya_paragraphs($args['text'] ?? '');

if ($paragraphs === []) {
    return;
}
?>
<div class="prose">
    <?php foreach ($paragraphs as $paragraph) : ?>
        <p><?php echo nl2br(esc_html($paragraph), false); ?></p>
    <?php endforeach; ?>
</div>

<?php
/**
 * A text typed in the admin: one paragraph per block of lines, a list when its
 * lines start with « - ».
 *
 * @param string $args['text']
 * @param string $args['class']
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
<div class="<?php echo esc_attr((string) ($args['class'] ?? 'prose')); ?>">
    <?php foreach ($paragraphs as $paragraph) : ?>
        <?php $items = optelya_list_items($paragraph); ?>
        <?php if ($items !== []) : ?>
            <ul>
                <?php foreach ($items as $item) : ?>
                    <li><?php echo esc_html($item); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p><?php echo nl2br(esc_html($paragraph), false); ?></p>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php

/**
 * Collapsed details, native <details>: keyboard and screen reader work
 * without script. An item without text has nothing to open: a plain row.
 * Technical details of a solution or of a study.
 *
 * @param list<array{title: string, text: string}> $args['items']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$items = (array) ($args['items'] ?? []);

if ($items === []) {
    return;
}
?>
<ul class="disclosure">
    <?php foreach ($items as $item) : ?>
        <li class="disclosure__item">
            <?php if ($item['text'] === '') : ?>
                <p class="disclosure__title"><?php echo esc_html($item['title']); ?></p>
            <?php else : ?>
                <details>
                    <summary class="disclosure__title disclosure__title--toggle"><?php echo esc_html($item['title']); ?></summary>
                    <p class="disclosure__content"><?php echo nl2br(esc_html($item['text'])); ?></p>
                </details>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

<?php

/**
 * What Optelya brings, one panel per reader (engineer, technical director):
 * on the homepage and on every solution.
 *
 * @param list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}> $args['panels']
 *        Already filled only (OptelyaCatalog::filledPanels()): any field may be empty.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

if ((array) ($args['panels'] ?? []) === []) {
    return;
}
?>
<div class="benefits">
    <?php foreach ((array) ($args['panels'] ?? []) as $panel) : ?>
        <div class="benefits__panel<?php echo ! empty($panel['is_dark']) ? ' benefits__panel--dark' : ''; ?>">
            <?php if ($panel['reader'] !== '') : ?>
                <h3 class="benefits__reader"><?php echo esc_html($panel['reader']); ?></h3>
            <?php endif; ?>
            <?php if ($panel['items'] !== []) : ?>
                <ul class="benefits__list">
                    <?php foreach ($panel['items'] as $item) : ?>
                        <li class="benefits__item">
                            <?php if ($item['title'] !== '') : ?>
                                <span class="benefits__title"><?php echo esc_html($item['title']); ?></span>
                            <?php endif; ?>
                            <?php if ($item['text'] !== '') : ?>
                                <span class="benefits__text"><?php echo esc_html($item['text']); ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

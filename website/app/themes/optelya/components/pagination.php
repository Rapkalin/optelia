<?php

/**
 * Pages of a list: previous, each page, next; nothing with a single page.
 *
 * @param list<array{label: string, url: string, current: bool}> $args['links']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$links = (array) ($args['links'] ?? []);

if ($links === []) {
    return;
}
?>
<nav class="pagination" aria-label="<?php esc_attr_e('Pagination', 'optelya'); ?>">
    <ul class="pagination__list">
        <?php foreach ($links as $link) : ?>
            <li><a class="pagination__link" href="<?php echo esc_url($link['url']); ?>"<?php echo $link['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($link['label']); ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>

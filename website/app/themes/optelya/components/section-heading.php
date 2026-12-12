<?php

/**
 * Title and intro of a homepage section.
 *
 * @param string $args['title']
 * @param string $args['intro']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$title = (string) ($args['title'] ?? '');
$intro = (string) ($args['intro'] ?? '');

// An optional title left empty (a block of an event page) leaves no empty heading.
if ($title === '' && $intro === '') {
    return;
}
?>
<div class="section-heading">
    <?php if ($title !== '') : ?>
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($intro !== '') : ?>
        <p class="section-heading__intro"><?php echo esc_html($intro); ?></p>
    <?php endif; ?>
</div>

<?php
/**
 * A row that scrolls (arrows, swipe, keyboard): the agenda's timeline and the
 * image carousel. The arrows are shown and wired by assets/scripts/scroller.js;
 * without it the row still scrolls.
 *
 * @param string                     $args['kind']     Class of the row: h-timeline or carousel.
 * @param string                     $args['label']    Name of the row, for screen readers.
 * @param string                     $args['previous'] Label of the left arrow.
 * @param string                     $args['next']     Label of the right arrow.
 * @param string                     $args['item']     Template of an item, which prints its own <li>.
 * @param list<array<string, mixed>> $args['items']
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
<div class="scroller <?php echo esc_attr((string) ($args['kind'] ?? '')); ?>" data-scroller>
    <div class="scroller__nav" hidden>
        <button type="button" class="scroller__button" data-dir="-1" aria-label="<?php echo esc_attr((string) ($args['previous'] ?? '')); ?>"><span aria-hidden="true">←</span></button>
        <button type="button" class="scroller__button" data-dir="1" aria-label="<?php echo esc_attr((string) ($args['next'] ?? '')); ?>"><span aria-hidden="true">→</span></button>
    </div>
    <ol class="scroller__track" tabindex="0" aria-label="<?php echo esc_attr((string) ($args['label'] ?? '')); ?>">
        <?php foreach ($items as $item) : ?>
            <?php get_template_part((string) ($args['item'] ?? ''), null, (array) $item); ?>
        <?php endforeach; ?>
    </ol>
</div>

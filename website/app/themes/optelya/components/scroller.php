<?php
/**
 * A row that scrolls (arrows, swipe, keyboard): the agenda's timeline, the
 * image carousel and the references' logos. The arrows are shown and wired by
 * assets/scripts/scroller.js; without it the row still scrolls.
 *
 * @param string                     $args['kind']     Class of the row: h-timeline, carousel or logos.
 * @param bool                       $args['drag']     The mouse drags the row (items that are not links).
 * @param bool                       $args['autoplay'] Scrolls by itself, with a pause button (RGAA 13.8), never for reduced motion.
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
<div class="scroller <?php echo esc_attr((string) ($args['kind'] ?? '')); ?>" data-scroller<?php echo ! empty($args['drag']) ? ' data-drag' : ''; ?><?php echo ! empty($args['autoplay']) ? ' data-autoplay' : ''; ?>>
    <div class="scroller__nav" hidden>
        <?php if (! empty($args['autoplay'])) : ?>
            <button type="button" class="scroller__button scroller__pause" data-pause data-play="<?php esc_attr_e('Reprendre le défilement', 'optelya'); ?>" aria-pressed="false" aria-label="<?php esc_attr_e('Mettre en pause le défilement', 'optelya'); ?>" hidden><span aria-hidden="true">❚❚</span></button>
        <?php endif; ?>
        <button type="button" class="scroller__button" data-dir="-1" aria-label="<?php echo esc_attr((string) ($args['previous'] ?? '')); ?>"><span aria-hidden="true">←</span></button>
        <button type="button" class="scroller__button" data-dir="1" aria-label="<?php echo esc_attr((string) ($args['next'] ?? '')); ?>"><span aria-hidden="true">→</span></button>
    </div>
    <ol class="scroller__track" tabindex="0" aria-label="<?php echo esc_attr((string) ($args['label'] ?? '')); ?>">
        <?php foreach ($items as $item) : ?>
            <?php get_template_part((string) ($args['item'] ?? ''), null, (array) $item); ?>
        <?php endforeach; ?>
    </ol>
</div>

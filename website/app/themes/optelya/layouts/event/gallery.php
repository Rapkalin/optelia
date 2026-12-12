<?php
/**
 * Block « Carrousel d'images »: photos and their captions, in a row that
 * scrolls.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);
$block = (array) $context['block'];
$title = optelya_text($block['title'] ?? '');
$images = array_values(array_filter(array_map('optelya_attachment_id', (array) ($block['images'] ?? [])), static fn(int $id): bool => $id > 0));
$sectionClass = $context['section_class'];
?>
<?php if ($images !== []) : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, ['title' => $title]); ?>
            <?php get_template_part('components/scroller', null, [
                'kind' => 'carousel',
                'label' => $title !== '' ? $title : __('Images de l’événement', 'optelya'),
                'previous' => __('Images précédentes', 'optelya'),
                'next' => __('Images suivantes', 'optelya'),
                'item' => 'components/carousel-item',
                'items' => array_map(static fn(int $id): array => ['image_id' => $id], $images),
            ]); ?>
        </div>
    </section>
<?php endif; ?>

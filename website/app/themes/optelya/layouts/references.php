<?php

/**
 * Logos of references, in a row that scrolls: by itself if the contributor
 * chose it, always by the visitor's hand (arrows, drag, swipe, keyboard).
 * Not links.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

if (optelya_sub_field('preview_only') && ! optelya_is_content_preview()) {
    return;
}

$title = optelya_sub_text('title');
$logos = array_values(array_filter(array_map(static fn(array $row): array => [
    'image_id' => optelya_attachment_id($row['image'] ?? null),
    'name' => optelya_text($row['name'] ?? ''),
], optelya_rows(optelya_sub_field('logos'))), static fn(array $logo): bool => $logo['image_id'] > 0));
?>
<?php if ($logos !== []) : ?>
    <section id="<?php echo esc_attr(OptelyaSection::References->value); ?>" class="section section--references">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, ['title' => $title, 'intro' => optelya_sub_text('intro')]); ?>
            <?php get_template_part('components/scroller', null, [
                'kind' => 'logos',
                'label' => $title,
                'previous' => __('Logos précédents', 'optelya'),
                'next' => __('Logos suivants', 'optelya'),
                'autoplay' => (bool) optelya_sub_field('autoplay'),
                'drag' => true,
                'item' => 'components/logo-item',
                'items' => $logos,
            ]); ?>
        </div>
    </section>
<?php endif; ?>

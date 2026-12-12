<?php
/**
 * Block « Image et texte »: two columns, the image on the side chosen.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);
$block = (array) $context['block'];
$text = optelya_text($block['text'] ?? '');
$imageId = optelya_attachment_id($block['image'] ?? null);
$sectionClass = $context['section_class'];
?>
<?php if ($text !== '') : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <div class="media-text<?php echo ($block['image_side'] ?? '') === 'left' ? ' media-text--image-left' : ''; ?>">
                <div class="media-text__text">
                    <?php get_template_part('components/section-heading', null, ['title' => optelya_text($block['title'] ?? '')]); ?>
                    <?php get_template_part('components/prose', null, ['text' => $text]); ?>
                </div>
                <?php if ($imageId > 0) : ?>
                    <div class="media-text__media">
                        <?php echo wp_get_attachment_image($imageId, 'large', false, ['class' => 'media-text__image', 'loading' => 'lazy']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

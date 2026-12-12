<?php
/**
 * Block « Texte »: an optional title and free text.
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
$sectionClass = $context['section_class'];
?>
<?php if ($text !== '') : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, ['title' => optelya_text($block['title'] ?? '')]); ?>
            <?php get_template_part('components/prose', null, ['text' => $text]); ?>
        </div>
    </section>
<?php endif; ?>

<?php

/**
 * The sector's figured studies; nothing without one.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$sectionClass = $context['section_class'];
?>
<?php if ($context['figured'] !== []) : ?>
    <section<?php echo $context['anchored'] === 'figures' ? ' id="' . esc_attr(OptelyaSection::Studies->value) . '"' : ''; ?> class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <div class="section__header">
                <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
                <?php if ($context['figures_link']) : ?>
                    <?php get_template_part('components/link', null, ['link' => optelya_all_studies_link($context['studies_label'], OptelyaStudyFilter::Industry, $context['post_id']), 'class' => 'text-link']); ?>
                <?php endif; ?>
            </div>
            <?php get_template_part('components/card-grid', null, ['cards' => optelya_study_cards($context['figured'], false), 'keep_width' => true]); ?>
        </div>
    </section>
<?php endif; ?>

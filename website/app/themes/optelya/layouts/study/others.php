<?php

/**
 * Other studies to read: those chosen on the page, else the closest ones;
 * nothing without any.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$chosen = array_values(array_filter(array_map('optelya_study', optelya_ids($context['block']['other_studies'] ?? []))));
$others = $chosen !== []
    ? $chosen
    : OptelyaCatalog::closestStudies(optelya_catalog()['studies'], $context['post_id'], $context['industry_id'], $context['solution_ids'], OPTELYA_ROW_OF_CARDS);
$sectionClass = $context['section_class'];

if ($others === []) {
    return;
}
?>
<section class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <div class="section__header">
            <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
            <?php get_template_part('components/link', null, ['link' => optelya_all_studies_link(optelya_label(OptelyaLabel::AllStudies)), 'class' => 'text-link']); ?>
        </div>
        <?php get_template_part('components/card-grid', null, ['cards' => array_map('optelya_study_reading_card', $others), 'keep_width' => true]); ?>
    </div>
</section>

<?php

/**
 * Proofs: the studies chosen on the solution, or without any, its
 * applications; then its industries, whatever stands above them.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$product = $context['name'];
$proofs = $context['proofs'];
$applications = $context['applications'];
$industries = $context['industries'];
$sectionClass = $context['section_class'];

if ($proofs === [] && $applications === [] && $industries === []) {
    return;
}

$heading = optelya_block_heading($context);
?>
<section id="<?php echo esc_attr($context['proof_section']->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <?php if ($proofs !== []) : ?>
            <?php $studiesLabel = OptelyaCatalog::studiesLabel(optelya_studies_count($context['post_id']), $product, count($proofs), optelya_label_text(OptelyaLabel::StudiesOne), optelya_label_text(OptelyaLabel::StudiesMany)); ?>
            <div class="section__header">
                <?php get_template_part('components/section-heading', null, $heading); ?>
                <?php get_template_part('components/link', null, ['link' => optelya_all_studies_link($studiesLabel, OptelyaStudyFilter::Solution, $context['post_id']), 'class' => 'text-link']); ?>
            </div>
        <?php else : ?>
            <?php get_template_part('components/section-heading', null, [
                'title' => $heading['title'],
                'intro' => $applications !== [] ? optelya_text($context['block']['applications_source'] ?? '') : '',
            ]); ?>
        <?php endif; ?>
        <?php if ($proofs !== [] || $applications !== []) : ?>
            <?php get_template_part('components/card-grid', null, ['cards' => $proofs !== [] ? $proofs : $applications]); ?>
        <?php endif; ?>
        <?php get_template_part('components/sectors-band', null, [
            'label' => optelya_text($context['block']['sectors_label'] ?? ''),
            'links' => $industries,
        ]); ?>
    </div>
</section>

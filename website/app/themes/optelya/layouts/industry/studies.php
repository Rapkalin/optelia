<?php

/**
 * The sector's other studies — or, without any study yet, the closest cases —
 * then its video.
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
<?php if ($context['shows_studies']) : ?>
    <section<?php echo $context['anchored'] === 'studies' ? ' id="' . esc_attr(OptelyaSection::Studies->value) . '"' : ''; ?> class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php if (! $context['has_studies']) : ?>
                <?php get_template_part('components/empty-state', null, $context['no_study']); ?>
                <?php get_template_part('components/card-grid', null, ['cards' => optelya_study_cards($context['near'])]); ?>
            <?php elseif ($context['others'] !== []) : ?>
                <div class="section__header">
                    <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
                    <?php get_template_part('components/link', null, ['link' => optelya_all_studies_link($context['studies_label'], OptelyaStudyFilter::Industry, $context['post_id']), 'class' => 'text-link']); ?>
                </div>
                <?php get_template_part('components/card-grid', null, ['cards' => optelya_study_cards($context['others'], false)]); ?>
            <?php endif; ?>
            <?php if ($context['video'] !== null) : ?>
                <?php get_template_part('components/video-card', null, $context['video']); ?>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

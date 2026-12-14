<?php

/**
 * Figured studies citing the vendor's tools; nothing without one.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$studies = optelya_studies_of(array_column($context['solutions'], 'id'));
$figured = optelya_split_studies($studies)['figured'];
$sectionClass = $context['section_class'];
?>
<?php if ($figured !== []) : ?>
    <section id="<?php echo esc_attr(OptelyaSection::Studies->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <div class="section__header">
                <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
                <?php get_template_part('components/link', null, ['link' => optelya_all_studies_link(OptelyaCatalog::studiesLabel(count($studies), $context['name'], count($figured), optelya_label_text(OptelyaLabel::StudiesOne), optelya_label_text(OptelyaLabel::StudiesMany))), 'class' => 'text-link']); ?>
            </div>
            <?php get_template_part('components/card-grid', null, ['cards' => optelya_study_cards($figured, false), 'keep_width' => true]); ?>
        </div>
    </section>
<?php endif; ?>

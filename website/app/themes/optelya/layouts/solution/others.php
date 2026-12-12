<?php

/**
 * The other published solutions of the same vendor; nothing when it has none.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$vendorId = $context['vendor_id'];
$others = optelya_other_solutions($context['post_id'], $vendorId);
$sectionClass = $context['section_class'];
?>
<?php if ($others['cards'] !== []) : ?>
    <?php $othersLabel = OptelyaCatalog::solutionsLabel($others['count'], $context['vendor'], count($others['cards'])); ?>
    <section id="<?php echo esc_attr(OptelyaSection::OtherSolutions->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <div class="section__header">
                <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::SolutionOthers, $context['name'], $context['vendor'])); ?>
                <?php get_template_part('components/link', null, ['link' => ['label' => $othersLabel, 'url' => optelya_built_url(OptelyaPostType::Vendor, (string) get_permalink($vendorId)), 'target' => ''], 'class' => 'text-link']); ?>
            </div>
            <?php get_template_part('components/card-grid', null, ['cards' => $others['cards'], 'keep_width' => true]); ?>
        </div>
    </section>
<?php endif; ?>

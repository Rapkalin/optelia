<?php

/**
 * Proofs: the studies chosen on the solution, or without any, its
 * applications and their sectors.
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
$proofSection = $context['proof_section'];
$sectionClass = $context['section_class'];
?>
<?php if ($proofs !== []) : ?>
    <?php $studiesLabel = OptelyaCatalog::studiesLabel(optelya_studies_count($context['post_id']), $product, count($proofs)); ?>
    <section id="<?php echo esc_attr($proofSection->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <div class="section__header">
                <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::ProofsHeading, $product)); ?>
                <?php get_template_part('components/link', null, ['link' => optelya_all_studies_link($studiesLabel), 'class' => 'text-link']); ?>
            </div>
            <?php get_template_part('components/card-grid', null, ['cards' => $proofs]); ?>
        </div>
    </section>
<?php elseif ($applications !== []) : ?>
    <section id="<?php echo esc_attr($proofSection->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, [
                'title' => optelya_heading(OptelyaCatalogSetting::ProofsHeading, $product)['title'],
                'intro' => optelya_text($context['block']['applications_source'] ?? ''),
            ]); ?>
            <?php get_template_part('components/card-grid', null, ['cards' => $applications]); ?>
            <?php get_template_part('components/sectors-band', null, [
                'label' => optelya_catalog_text(OptelyaCatalogSetting::SolutionSectorsLabel),
                'links' => optelya_industry_links(optelya_ids($context['block']['industries'] ?? [])),
            ]); ?>
        </div>
    </section>
<?php endif; ?>

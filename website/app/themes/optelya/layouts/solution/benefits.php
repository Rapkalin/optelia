<?php

/**
 * What the software solves: the benefits of the solution, as many as written;
 * none, no block.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$sectionClass = $context['section_class'];
$benefits = optelya_title_text_rows($context['block']['benefits'] ?? null);

if ($benefits === []) {
    return;
}
?>
<section class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::SolutionBenefits, $context['name'])); ?>
        <?php get_template_part('components/card-grid', null, ['cards' => $benefits]); ?>
    </div>
</section>

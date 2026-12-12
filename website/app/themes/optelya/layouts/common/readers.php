<?php

/**
 * What Optelya adds, one panel per reader: the shared panels of the
 * solution settings, the vendor's seniority added. The page's own title, or
 * the shared one.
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
<section class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <?php get_template_part('components/section-heading', null, ['title' => OptelyaCatalog::ownOrSharedTitle(
            optelya_text($context['block']['readers_title'] ?? ''),
            optelya_catalog_text(OptelyaCatalogSetting::ReadersTitle),
            $context['name'],
        )]); ?>
        <?php get_template_part('components/reader-panels', null, ['panels' => optelya_solution_readers($context['vendor_id'])]); ?>
    </div>
</section>

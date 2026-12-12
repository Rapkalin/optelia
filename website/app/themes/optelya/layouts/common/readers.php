<?php

/**
 * What Optelya adds, one panel per reader: the page's own panels, else its
 * vendor's (optelya_readers()). The page's own title, or the shared one.
 * Nothing without a panel.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$panels = optelya_readers((array) $context['block'], (int) $context['vendor_id']);
$sectionClass = $context['section_class'];

if ($panels === []) {
    return;
}
?>
<section class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <?php get_template_part('components/section-heading', null, ['title' => OptelyaCatalog::ownOrSharedTitle(
            optelya_text($context['block']['readers_title'] ?? ''),
            optelya_catalog_text(OptelyaCatalogSetting::ReadersTitle),
            $context['name'],
        )]); ?>
        <?php get_template_part('components/reader-panels', null, ['panels' => $panels]); ?>
    </div>
</section>

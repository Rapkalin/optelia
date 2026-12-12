<?php

/**
 * Technical details as disclosures, with the product sheet; nothing without
 * a detail.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$details = optelya_title_text_rows($context['block']['details'] ?? null);
$datasheetId = optelya_attachment_id($context['block']['datasheet'] ?? null);
$sectionClass = $context['section_class'];
?>
<?php if ($details !== []) : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <div class="section__header">
                <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::SolutionDetails, $context['name'])); ?>
                <?php if ($datasheetId > 0) : ?>
                    <?php $datasheetPath = (string) get_attached_file($datasheetId); ?>
                    <?php get_template_part('components/link', null, ['link' => [
                        /* translators: 1: link text, 2: file size */
                        'label' => sprintf(__('%1$s (PDF, %2$s)', 'optelya'), optelya_catalog_text_for(OptelyaCatalogSetting::SolutionDatasheetLink, $context['name']), is_file($datasheetPath) ? size_format((int) filesize($datasheetPath)) : ''),
                        'url' => (string) wp_get_attachment_url($datasheetId),
                        'target' => '',
                    ], 'class' => 'text-link']); ?>
                <?php endif; ?>
            </div>
            <?php get_template_part('components/disclosure-list', null, ['items' => $details]); ?>
        </div>
    </section>
<?php endif; ?>

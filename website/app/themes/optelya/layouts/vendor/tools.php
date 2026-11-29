<?php

/**
 * The vendor's published tools, compared by their card phrase; nothing
 * without a published tool.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$vendor = $context['name'];
$tools = optelya_heading(OptelyaCatalogSetting::VendorTools, $vendor);
$toolsIntro = optelya_text($context['block']['tools_intro'] ?? '');
$tools['intro'] = $toolsIntro !== '' ? $toolsIntro : $tools['intro'];
$sectionClass = $context['section_class'];
?>
<?php if ($context['solutions'] !== []) : ?>
    <section id="<?php echo esc_attr(OptelyaSection::Tools->value); ?>" class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, $tools); ?>
            <?php get_template_part('components/choice-list', null, ['items' => array_map(static fn(array $solution): array => [
                'name' => $solution['title'],
                'vendor' => $vendor,
                'usage' => $solution['card_text'],
                'url' => $solution['url'],
                'current' => false,
            ], $context['solutions'])]); ?>
        </div>
    </section>
<?php endif; ?>

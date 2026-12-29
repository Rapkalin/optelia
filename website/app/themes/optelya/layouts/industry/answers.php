<?php

/**
 * The sector's issues, each with the products that answer it and the figure
 * of a study; nothing without an issue.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$catalog = optelya_catalog();
$answers = array_values(array_filter(array_map(static function (array $row) use ($catalog): array {
    $solutions = array_values(array_filter(array_map(static fn(int $id): ?array => $catalog['solutions'][$id] ?? null, optelya_ids($row['solutions'] ?? []))));
    $products = implode(' · ', array_column($solutions, 'title'));

    return [
        'vendors' => optelya_vendors_named_in($products),
        'title' => optelya_text($row['title'] ?? ''),
        'text' => optelya_text($row['text'] ?? ''),
        'products' => $products,
        'proof' => optelya_study_proof(optelya_study((int) ($row['proof'] ?? 0))),
        'link' => $solutions !== [] ? optelya_view_link($solutions[0], OptelyaPostType::Solution) : [],
    ];
}, optelya_rows($context['block']['answers'] ?? null)), static fn(array $answer): bool => $answer['title'] !== '' || $answer['text'] !== '' || $answer['products'] !== ''));
$sectionClass = $context['section_class'];
?>
<?php if ($answers !== []) : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
            <?php get_template_part('components/card-grid', null, ['cards' => $answers, 'pairs' => count($answers) === 4]); ?>
        </div>
    </section>
<?php endif; ?>

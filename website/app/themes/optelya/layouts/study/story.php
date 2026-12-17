<?php

/**
 * The study in three cards: problem, solution, result with its figure. An
 * empty card is not shown; nothing without any.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$block = $context['block'];
$cards = array_values(array_filter([
    ['title' => optelya_label(OptelyaLabel::StoryProblem), 'text' => optelya_text($block['problem'] ?? '')],
    ['title' => optelya_label(OptelyaLabel::StorySolution), 'text' => optelya_text($block['solution'] ?? '')],
    [
        'title' => optelya_label(OptelyaLabel::StoryResult),
        'figure' => $context['figure'],
        'figure_label' => $context['result'],
        'text' => optelya_text($block['result_text'] ?? ''),
    ],
], static fn(array $card): bool => $card['text'] !== '' || ($card['figure'] ?? '') !== ''));
$sectionClass = $context['section_class'];

if ($cards === []) {
    return;
}
?>
<section class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
        <?php get_template_part('components/card-grid', null, ['cards' => $cards, 'keep_width' => true]); ?>
    </div>
</section>

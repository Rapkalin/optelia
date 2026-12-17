<?php

/**
 * What an Optelya expert keeps from the study, signed (decision 15); nothing
 * while it is not written.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$quote = optelya_text($context['block']['quote'] ?? '');
$author = optelya_text($context['block']['author'] ?? '');
$sectionClass = $context['section_class'];

if ($quote === '') {
    return;
}
?>
<section class="<?php echo esc_attr($sectionClass()); ?>">
    <div class="section__inner">
        <?php get_template_part('components/section-heading', null, optelya_block_heading($context)); ?>
        <figure class="card insight">
            <blockquote class="insight__quote"><?php /* translators: %s: quote, between French quotation marks */ echo nl2br(esc_html(sprintf(__('« %s »', 'optelya'), $quote))); ?></blockquote>
            <?php if ($author !== '') : ?>
                <figcaption class="insight__author"><?php echo esc_html($author); ?></figcaption>
            <?php endif; ?>
        </figure>
    </div>
</section>

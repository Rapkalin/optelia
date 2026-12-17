<?php

/**
 * The way to an expert, then the study's PDF when it has one: a blue frame,
 * hence always on the light background, out of the alternation.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

?>
<section class="section">
    <div class="section__inner">
        <?php get_template_part('components/sectors-band', null, [
            'id' => OptelyaSection::Document->value,
            'help_text' => optelya_text($context['block']['help_text'] ?? ''),
            'help_link' => optelya_contact_link(),
            'label' => optelya_text($context['block']['pdf_label'] ?? ''),
            'links' => [$context['pdf']],
        ]); ?>
    </div>
</section>

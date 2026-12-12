<?php

/**
 * Contact block, its title from the page, otherwise from the settings of its
 * list (`contact_title`, a OptelyaCatalogSetting).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

get_template_part('components/contact-block', null, optelya_contact_args(
    optelya_text($context['block']['contact_title'] ?? ''),
    optelya_catalog_text($context['contact_title']),
    $context['name'],
));

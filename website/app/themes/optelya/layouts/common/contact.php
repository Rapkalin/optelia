<?php

/**
 * Contact block of a page: its title, intro, steps and notice, written in the
 * block (part « bloc contact »).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

get_template_part('components/contact-block', null, optelya_contact_of($context['block']['contact'] ?? null, $context['name']));

<?php

/**
 * Blocks of a content's page: the layouts of its type's flexible content
 * field `sections`, dragged into place in the admin like the homepage's
 * sections. Each type has its own blocks; each block is rendered by
 * layouts/<type>/<name>.php, or by layouts/common/<name>.php when every type
 * shows it the same way. See readme/contribution.md.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_BLOCKS_FIELD = 'sections';

/**
 * Types of the catalogue whose page is made of blocks, each block once: a new
 * page starts with all of them. An event's blocks repeat and start empty.
 *
 * @return list<OptelyaPostType>
 */
function optelya_block_types(): array
{
    return [OptelyaPostType::Solution, OptelyaPostType::Vendor, OptelyaPostType::Industry, OptelyaPostType::Study];
}

/**
 * The flexible content field of a type, its layouts in their default order.
 *
 * @return array<string, mixed>|null
 */
function optelya_blocks_field(OptelyaPostType $type): ?array
{
    $field = function_exists('acf_get_field') ? acf_get_field($type->fieldKey(OPTELYA_BLOCKS_FIELD)) : false;

    return is_array($field) ? $field : null;
}

/**
 * The blocks of a content, in page order: one array per block, its layout
 * under `acf_fc_layout`, its fields under their names.
 *
 * @return list<array<string, mixed>>
 */
function optelya_blocks(int $postId): array
{
    $type = OptelyaPostType::tryFrom((string) get_post_type($postId));

    // By key: by name, ACF finds the field only once a value was saved, and a new content has none yet.
    return $type !== null ? optelya_rows(optelya_field($type->fieldKey(OPTELYA_BLOCKS_FIELD), $postId)) : [];
}

/**
 * The block of that layout, or null when the page does not have it.
 *
 * @param list<array<string, mixed>> $blocks
 * @return array<string, mixed>|null
 */
function optelya_block(array $blocks, string $layout): ?array
{
    foreach ($blocks as $block) {
        if (($block['acf_fc_layout'] ?? '') === $layout) {
            return $block;
        }
    }

    return null;
}

/**
 * Whether a page has a block, read from the stored list of layouts: no field
 * is loaded (the header asks it on every page).
 */
function optelya_has_block(int $postId, string $layout): bool
{
    return in_array($layout, (array) get_post_meta($postId, OPTELYA_BLOCKS_FIELD, true), true);
}

/**
 * Template of a block. The layout comes from the database: it only reaches a
 * path through the list of the files actually present.
 */
function optelya_block_template(OptelyaPostType $type, string $layout): string
{
    static $available = [];

    $dirs = [$type->fieldPrefix(), 'common'];
    $available[$type->value] ??= array_merge(...array_map(
        static fn(string $dir): array => array_map(
            static fn(string $path): string => $dir . '/' . basename($path, '.php'),
            (array) glob(get_template_directory() . '/layouts/' . $dir . '/*.php'),
        ),
        $dirs,
    ));

    foreach ($dirs as $dir) {
        if (in_array($dir . '/' . $layout, $available[$type->value], true)) {
            return 'layouts/' . $dir . '/' . $layout;
        }
    }

    return '';
}

/**
 * Renders the blocks of a page in their order, each with the values the page
 * computed for it (`$context`) and its own fields (`block`).
 *
 * @param list<array<string, mixed>> $blocks
 * @param array<string, mixed>       $context
 */
function optelya_render_blocks(OptelyaPostType $type, array $blocks, array $context): void
{
    foreach ($blocks as $block) {
        $template = optelya_block_template($type, (string) ($block['acf_fc_layout'] ?? ''));

        if ($template !== '') {
            get_template_part($template, null, ['block' => $block] + $context);
        }
    }
}

/**
 * A new content starts with every block of its type, in the default order:
 * the contributor removes or moves, never rebuilds a page from nothing. Only
 * when no list was ever saved — a page emptied on purpose stays empty.
 */
function optelya_default_blocks(mixed $value, int|string $postId, array $field): mixed
{
    if (! is_numeric($postId) || metadata_exists('post', (int) $postId, OPTELYA_BLOCKS_FIELD)) {
        return $value;
    }

    return array_map(static fn(array $layout): array => ['acf_fc_layout' => $layout['name']], $field['layouts'] ?? []);
}

function optelya_register_default_blocks(): void
{
    foreach (optelya_block_types() as $type) {
        add_filter('acf/load_value/key=' . $type->fieldKey(OPTELYA_BLOCKS_FIELD), 'optelya_default_blocks', 20, 3);
    }
}
add_action('acf/init', 'optelya_register_default_blocks');

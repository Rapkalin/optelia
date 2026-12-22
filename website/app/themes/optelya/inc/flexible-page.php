<?php

/**
 * Flexible page (template G7): every page of Pages but the homepage, the list
 * pages and the contact pages. Its head, an optional visual, then the blocks
 * the contributor picks among those of every other page (OptelyaFlexibleBlock),
 * none imposed. Their fields are read from the page they come from, so a
 * block is written the same way everywhere. See readme/contribution.md.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

function optelya_is_flexible_page(int $postId): bool
{
    return get_post_type($postId) === 'page'
        && $postId !== (int) get_option('page_on_front')
        && optelya_list_of_page($postId) === null
        && optelya_contact_page_of($postId) === null;
}

/**
 * @param array<string, string> $choices
 * @return array<string, string>
 */
function optelya_flexible_page_rule_values(array $choices): array
{
    $choices[OptelyaFlexibleBlock::RULE] = __('Page flexible', 'optelya');

    return $choices;
}
add_filter('acf/location/rule_values/page_type', 'optelya_flexible_page_rule_values');

/**
 * @param array<string, mixed> $rule
 * @param array<string, mixed> $screen
 */
function optelya_flexible_page_rule_match(bool $match, array $rule, array $screen): bool
{
    if (($rule['value'] ?? '') !== OptelyaFlexibleBlock::RULE) {
        return $match;
    }

    $is = optelya_is_flexible_page((int) ($screen['post_id'] ?? 0));

    return ($rule['operator'] ?? '==') === '==' ? $is : ! $is;
}
add_filter('acf/location/rule_match/page_type', 'optelya_flexible_page_rule_match', 10, 3);

/**
 * The menu of blocks: each block of the other pages, as its page defines it,
 * renamed after its category and, when it shows a content's data, given the
 * field to choose that content.
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>
 */
function optelya_flexible_layouts(array $field): array
{
    $layouts = [];

    foreach (OptelyaFlexibleBlock::cases() as $block) {
        $layout = optelya_flexible_layout($block);

        if ($layout !== null) {
            $layouts[$block->layoutKey()] = $layout;
        }
    }

    $field['layouts'] = $layouts;

    return $field;
}
add_filter('acf/load_field/key=' . OptelyaFlexibleBlock::FIELD_KEY, 'optelya_flexible_layouts');

/**
 * @return array<string, mixed>|null
 */
function optelya_flexible_layout(OptelyaFlexibleBlock $block): ?array
{
    $origin = function_exists('acf_get_field') ? acf_get_field($block->originFieldKey()) : false;

    foreach (is_array($origin) ? (array) ($origin['layouts'] ?? []) : [] as $layout) {
        if (($layout['name'] ?? '') !== $block->layout()) {
            continue;
        }

        $source = $block->source();
        $layout['key'] = $block->layoutKey();
        $layout['name'] = $block->value;
        $layout['label'] = $block->label((string) $layout['label']);

        if ($source !== null) {
            $sourceField = [
                'key' => $block->sourceKey(),
                /* translators: %s: type of content (Solution, Éditeur…) */
                'label' => sprintf(__('%s dont le bloc montre les données', 'optelya'), $source->singular()),
                'name' => OptelyaFlexibleBlock::SOURCE_FIELD,
                'type' => 'post_object',
                'post_type' => [$source->value],
                'post_status' => OptelyaPostType::LINKABLE_STATUSES,
                'return_format' => 'id',
                'required' => 1,
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 1,
                'parent' => OptelyaFlexibleBlock::FIELD_KEY,
                'parent_layout' => $block->layoutKey(),
            ];
            array_unshift($layout['sub_fields'], function_exists('acf_get_valid_field') ? acf_get_valid_field($sourceField) : $sourceField);
        }

        return $layout;
    }

    return null;
}

/**
 * Renders the blocks of a flexible page in their order. A block that shows a
 * content's data takes it from the content chosen, while it is shown
 * (optelya_is_shown()).
 */
function optelya_render_flexible_blocks(int $pageId): void
{
    if (! optelya_has_acf()) {
        return;
    }

    $blocks = optelya_rows(optelya_field(OptelyaFlexibleBlock::FIELD_KEY, $pageId));
    $sectionClass = optelya_section_classes();
    $page = ['post_id' => $pageId, 'name' => get_the_title($pageId), 'vendor_id' => 0];
    $anchors = [];

    while (have_rows(OptelyaFlexibleBlock::FIELD_KEY, $pageId)) {
        the_row();
        $block = OptelyaFlexibleBlock::tryFrom((string) get_row_layout());
        $fields = $blocks[get_row_index() - 1] ?? [];
        $origin = $block?->origin();

        if ($block === null) {
            continue;
        }

        ob_start();
        optelya_render_flexible_block($block, $origin, $fields, $page, $sectionClass);
        echo OptelyaCatalog::firstAnchors((string) ob_get_clean(), $anchors);
    }
}

/**
 * @param array<string, mixed> $fields
 * @param array<string, mixed> $page
 */
function optelya_render_flexible_block(OptelyaFlexibleBlock $block, ?OptelyaPostType $origin, array $fields, array $page, Closure $sectionClass): void
{
    if ($origin === null) {
        get_template_part('layouts/' . $block->layout());
        return;
    }

    $fields['acf_fc_layout'] = $block->layout();
    $source = $block->source();
    $sourceId = (int) ($fields[OptelyaFlexibleBlock::SOURCE_FIELD] ?? 0);

    if ($source !== null && (get_post_type($sourceId) !== $source->value || ! optelya_is_shown($sourceId))) {
        return;
    }

    $context = $source !== null ? optelya_block_context($source, $sourceId, [$fields]) : $page;
    $template = optelya_block_template($origin, $block->layout());

    if ($template !== '') {
        get_template_part($template, null, ['block' => $fields, 'section_class' => $sectionClass] + $context);
    }
}

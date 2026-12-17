<?php

/**
 * Interface labels written on each page since 5.0.0 (OptelyaLabel): read from
 * the page shown — the content itself, or a list's page — else their default.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_LABELS_SEEDED_OPTION = 'optelya_labels_seeded';

/**
 * The page whose labels the current request shows: a solution, vendor,
 * industry, study or event, or the page of the list shown. 0 elsewhere (homepage,
 * 404): the defaults.
 */
function optelya_label_page_id(): int
{
    $type = is_singular() ? OptelyaPostType::tryFrom((string) get_post_type()) : null;

    if ($type !== null && OptelyaLabel::of($type->fieldPrefix()) !== []) {
        return (int) get_queried_object_id();
    }

    return optelya_list_page_id(optelya_current_list());
}

/**
 * A label of the page shown, as written, tokens included: its default when
 * left empty.
 */
function optelya_label_text(OptelyaLabel $label): string
{
    static $labels = [];

    $pageId = optelya_label_page_id();
    $labels[$pageId] ??= $pageId > 0 ? (array) optelya_field('labels', $pageId) : [];
    $text = optelya_text($labels[$pageId][$label->value] ?? '');

    return $text !== '' ? $text : $label->default();
}

/**
 * A label of the page shown, its tokens filled: ['n' => 3] for « {n} ».
 *
 * @param array<string, string|int> $values
 */
function optelya_label(OptelyaLabel $label, array $values = []): string
{
    return OptelyaLabel::fill(optelya_label_text($label), $values);
}

/**
 * The field group suffix of a content's labels (group_optelya_<page>).
 */
function optelya_label_group(int $postId): string
{
    $list = optelya_list_of_page($postId);
    $type = OptelyaPostType::tryFrom((string) get_post_type($postId));

    return match (true) {
        $list !== null => 'list_' . $list->fieldPrefix(),
        $type !== null && OptelyaLabel::of($type->fieldPrefix()) !== [] => $type->fieldPrefix(),
        default => '',
    };
}

/**
 * Writes the default of each label a page has none of. 1 when written.
 */
function optelya_fill_labels(int $postId): int
{
    $group = optelya_label_group($postId);

    if ($group === '') {
        return 0;
    }

    $current = optelya_field('labels', $postId);
    $value = optelya_fill_empty($current, OptelyaLabel::defaults($group));

    if ($value === $current) {
        return 0;
    }

    update_field("field_optelya_{$group}_labels", $value, $postId);

    return 1;
}

/**
 * A new solution, vendor, industry, study or event arrives with its labels.
 */
function optelya_prefill_labels(int $postId, WP_Post $post, bool $update): void
{
    if (! $update && function_exists('update_field')) {
        optelya_fill_labels($postId);
    }
}
add_action('wp_insert_post', 'optelya_prefill_labels', 10, 3);

/**
 * Migration to 5.0.0, once per environment: every page with labels gets
 * their defaults, the words written in the code until then.
 */
function optelya_seed_labels(): string
{
    if (get_option(OPTELYA_LABELS_SEEDED_OPTION)) {
        return 'Libellés des pages déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : libellés des pages non posés, ils seront rejoués.';
    }

    $pages = array_values(array_map('intval', (array) get_option(OPTELYA_LIST_PAGES_OPTION, [])));

    foreach ([OptelyaPostType::Solution, OptelyaPostType::Vendor, OptelyaPostType::Industry, OptelyaPostType::Event] as $type) {
        $pages = [...$pages, ...optelya_seed_post_ids($type)];
    }

    $filled = array_sum(array_map('optelya_fill_labels', $pages));
    update_option(OPTELYA_LABELS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Libellés posés sur %d page(s).', $filled);
}

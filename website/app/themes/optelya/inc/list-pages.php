<?php

/**
 * The texts of each list (solutions, industries, events) are written on a
 * page of Pages since 5.0.0, like the homepage. The list keeps its address:
 * the page is never shown at its own, « Voir la page » opens the list.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_LIST_PAGES_OPTION = 'optelya_list_pages';
const OPTELYA_LIST_PAGES_SEEDED_OPTION = 'optelya_list_pages_seeded';
const OPTELYA_STUDY_LIST_SEEDED_OPTION = 'optelya_study_list_seeded';
const OPTELYA_LIST_PAGE_TYPE = 'optelya_list_';

/**
 * ID of the page carrying the texts of a list, 0 without one.
 */
function optelya_list_page_id(?OptelyaPostType $type): int
{
    return $type === null ? 0 : (int) (((array) get_option(OPTELYA_LIST_PAGES_OPTION, []))[$type->value] ?? 0);
}

/**
 * The list whose texts a page carries, if it is one.
 */
function optelya_list_of_page(int $postId): ?OptelyaPostType
{
    $type = array_search($postId, (array) get_option(OPTELYA_LIST_PAGES_OPTION, []), true);

    return $postId > 0 && is_string($type) ? OptelyaPostType::tryFrom($type) : null;
}

/**
 * The location rule « Type de page : page de la liste … » of the field groups
 * acf-json/group_optelya_list_*.json.
 *
 * @param array<string, string> $choices
 * @return array<string, string>
 */
function optelya_list_page_rule_values(array $choices): array
{
    foreach (OptelyaPageText::lists() as $type) {
        /* translators: %s: name of a list (Solutions, Industries, Événements) */
        $choices[OPTELYA_LIST_PAGE_TYPE . $type->value] = sprintf(__('Page de la liste %s', 'optelya'), $type->plural());
    }

    return $choices;
}
add_filter('acf/location/rule_values/page_type', 'optelya_list_page_rule_values');

/**
 * @param array<string, mixed> $rule
 * @param array<string, mixed> $screen
 */
function optelya_list_page_rule_match(bool $match, array $rule, array $screen): bool
{
    $value = (string) ($rule['value'] ?? '');

    if (! str_starts_with($value, OPTELYA_LIST_PAGE_TYPE)) {
        return $match;
    }

    $type = optelya_list_of_page((int) ($screen['post_id'] ?? 0));
    $is = $type !== null && OPTELYA_LIST_PAGE_TYPE . $type->value === $value;

    return ($rule['operator'] ?? '==') === '==' ? $is : ! $is;
}
add_filter('acf/location/rule_match/page_type', 'optelya_list_page_rule_match', 10, 3);

/**
 * « Voir la page », and every link to a list page, open the list.
 */
function optelya_list_page_link(string $link, int $postId): string
{
    $type = optelya_list_of_page($postId);
    $list = $type !== null ? (string) get_post_type_archive_link($type->value) : '';

    return $list !== '' ? $list : $link;
}
add_filter('page_link', 'optelya_list_page_link', 10, 2);

/**
 * The page at its own address: the list instead.
 */
function optelya_redirect_list_page(): void
{
    if (is_page() && optelya_list_of_page((int) get_queried_object_id()) !== null) {
        wp_safe_redirect(optelya_list_page_link('', (int) get_queried_object_id()), 301);
        exit;
    }
}
add_action('template_redirect', 'optelya_redirect_list_page');

/**
 * Tells the list pages apart in Pages.
 *
 * @param array<string, string> $states
 * @return array<string, string>
 */
function optelya_list_page_state(array $states, WP_Post $post): array
{
    $type = optelya_list_of_page($post->ID);

    if ($type !== null) {
        /* translators: %s: name of a list (Solutions, Industries, Événements) */
        $states['optelya_list'] = sprintf(__('Textes de la liste %s', 'optelya'), $type->plural());
    }

    return $states;
}
add_filter('display_post_states', 'optelya_list_page_state', 10, 2);

/**
 * A list page is never trashed nor deleted: its list would lose its texts.
 */
function optelya_keep_list_page(mixed $check, WP_Post $post): mixed
{
    return optelya_list_of_page($post->ID) !== null ? false : $check;
}
add_filter('pre_trash_post', 'optelya_keep_list_page', 10, 2);
add_filter('pre_delete_post', 'optelya_keep_list_page', 10, 2);

/**
 * Not in the sitemap: the list is, at its address.
 *
 * @param array<string, mixed> $args
 * @return array<string, mixed>
 */
function optelya_list_pages_out_of_sitemap(array $args, string $postType): array
{
    if ($postType === 'page') {
        $args['post__not_in'] = [...(array) ($args['post__not_in'] ?? []), ...array_values(array_map('intval', (array) get_option(OPTELYA_LIST_PAGES_OPTION, [])))];
    }

    return $args;
}
add_filter('wp_sitemaps_posts_query_args', 'optelya_list_pages_out_of_sitemap', 10, 2);

/**
 * « Textes de la liste » under each content type's menu: its page, owned by
 * the admin, so for whoever edits others' pages (editor, administrator).
 */
function optelya_list_page_menus(): void
{
    foreach (OptelyaPageText::lists() as $type) {
        $pageId = optelya_list_page_id($type);

        if ($pageId > 0) {
            add_submenu_page('edit.php?post_type=' . $type->value, __('Textes de la liste', 'optelya'), __('Textes de la liste', 'optelya'), 'edit_others_pages', 'post.php?post=' . $pageId . '&action=edit');
        }
    }
}
add_action('admin_menu', 'optelya_list_page_menus');

/**
 * Migration to 5.0.0, once per environment: a page for each list, given the
 * texts of the former settings (else their default) and the contact block of
 * the homepage. Then the former settings are deleted.
 */
function optelya_seed_list_pages(): string
{
    if (get_option(OPTELYA_LIST_PAGES_SEEDED_OPTION)) {
        return 'Pages des listes déjà créées sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : pages des listes non créées, elles seront rejouées.';
    }

    $homeContact = optelya_home_contact();
    $moved = [];

    foreach (OptelyaPageText::lists() as $type) {
        $moved = [...$moved, ...optelya_seed_list_page($type, $homeContact)];
    }

    optelya_delete_former_options($moved);
    update_option(OPTELYA_LIST_PAGES_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Textes des listes posés sur leur page (%d textes), réglages partagés supprimés.', count($moved));
}

/**
 * The page of a list's texts, created if missing, each empty text given its
 * former setting, else its default. The names of the texts written.
 *
 * @param array<string, mixed> $homeContact
 * @return list<string>
 */
function optelya_seed_list_page(OptelyaPostType $type, array $homeContact): array
{
    $pages = (array) get_option(OPTELYA_LIST_PAGES_OPTION, []);
    $pageId = (int) ($pages[$type->value] ?? 0);
    $moved = [];

    if (get_post($pageId) === null) {
        $pageId = (int) wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $type->plural(),
            'post_name' => 'textes-liste-' . $type->fieldPrefix(),
            'post_author' => (int) get_post_field('post_author', (int) get_option('page_on_front')),
        ]);
        $pages[$type->value] = $pageId;
        update_option(OPTELYA_LIST_PAGES_OPTION, $pages, false);
    }

    foreach (OptelyaPageText::ofList($type) as $text) {
        $default = optelya_seed_resolve_home(optelya_page_text_defaults()[$text->value] ?? '', home_url('/'));
        $field = $text->isContactTitle() ? 'contact' : $text->value;
        $current = optelya_field($field, $pageId);
        $value = optelya_fill_empty($current, optelya_page_text_value($text, optelya_seed_former_option('options_' . $text->value, $default), $homeContact));

        if ($value !== $current) {
            update_field('field_optelya_list_' . ($text->isContactTitle() ? $type->fieldPrefix() . '_contact' : $text->value), $value, $pageId);
        }

        $moved[] = $text->value;
    }

    return $moved;
}

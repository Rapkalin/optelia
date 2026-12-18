<?php

/**
 * Contact (/contact/) and the page reached once a request is sent
 * (/contact/demande-envoyee/), template G8: pages of Pages, created by the
 * theme, their texts written on them. Never trashed: the forms send there.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_CONTACT_PAGES_OPTION = 'optelya_contact_pages';
const OPTELYA_CONTACT_PAGES_SEEDED_OPTION = 'optelya_contact_pages_seeded';

/**
 * ID of the page, 0 without one.
 */
function optelya_contact_page_id(OptelyaContactPage $page): int
{
    return (int) (((array) get_option(OPTELYA_CONTACT_PAGES_OPTION, []))[$page->value] ?? 0);
}

function optelya_contact_page_of(int $postId): ?OptelyaContactPage
{
    $page = array_search($postId, (array) get_option(OPTELYA_CONTACT_PAGES_OPTION, []), true);

    return $postId > 0 && is_string($page) ? OptelyaContactPage::tryFrom($page) : null;
}

/**
 * The contact page being shown, if it is one.
 */
function optelya_current_contact_page(): ?OptelyaContactPage
{
    return is_page() ? optelya_contact_page_of((int) get_queried_object_id()) : null;
}

/**
 * Address of the page once a request is sent, '' while it is not published.
 */
function optelya_confirmation_url(): string
{
    $pageId = optelya_contact_page_id(OptelyaContactPage::Confirmation);

    return get_post_status($pageId) === 'publish' ? (string) get_permalink($pageId) : '';
}

/**
 * @param array<string, string> $choices
 * @return array<string, string>
 */
function optelya_contact_page_rule_values(array $choices): array
{
    foreach (OptelyaContactPage::cases() as $page) {
        /* translators: %s: page name (Contact, Demande envoyée) */
        $choices[$page->rule()] = sprintf(__('Page « %s »', 'optelya'), $page->title());
    }

    return $choices;
}
add_filter('acf/location/rule_values/page_type', 'optelya_contact_page_rule_values');

/**
 * @param array<string, mixed> $rule
 * @param array<string, mixed> $screen
 */
function optelya_contact_page_rule_match(bool $match, array $rule, array $screen): bool
{
    $value = (string) ($rule['value'] ?? '');
    $rules = array_map(static fn(OptelyaContactPage $page): string => $page->rule(), OptelyaContactPage::cases());

    if (! in_array($value, $rules, true)) {
        return $match;
    }

    $is = optelya_contact_page_of((int) ($screen['post_id'] ?? 0))?->rule() === $value;

    return ($rule['operator'] ?? '==') === '==' ? $is : ! $is;
}
add_filter('acf/location/rule_match/page_type', 'optelya_contact_page_rule_match', 10, 3);

function optelya_contact_page_template(string $template): string
{
    $page = optelya_current_contact_page();
    $own = $page !== null ? locate_template($page->template()) : '';

    return $own !== '' ? $own : $template;
}
add_filter('page_template', 'optelya_contact_page_template');

/**
 * @param array<string, string> $states
 * @return array<string, string>
 */
function optelya_contact_page_state(array $states, WP_Post $post): array
{
    if (optelya_contact_page_of($post->ID) !== null) {
        $states['optelya_contact'] = __('Page du formulaire de contact', 'optelya');
    }

    return $states;
}
add_filter('display_post_states', 'optelya_contact_page_state', 10, 2);

function optelya_keep_contact_page(mixed $check, WP_Post $post): mixed
{
    return optelya_contact_page_of($post->ID) !== null ? false : $check;
}
add_filter('pre_trash_post', 'optelya_keep_contact_page', 10, 2);
add_filter('pre_delete_post', 'optelya_keep_contact_page', 10, 2);

/**
 * The page reached after a request: neither indexed nor in the sitemap.
 *
 * @param array<string, bool|string> $robots
 * @return array<string, bool|string>
 */
function optelya_confirmation_robots(array $robots): array
{
    return optelya_current_contact_page() === OptelyaContactPage::Confirmation ? wp_robots_no_robots($robots) : $robots;
}
add_filter('wp_robots', 'optelya_confirmation_robots');

/**
 * @param array<string, mixed> $args
 * @return array<string, mixed>
 */
function optelya_confirmation_out_of_sitemap(array $args, string $postType): array
{
    if ($postType === 'page') {
        $args['post__not_in'] = [...(array) ($args['post__not_in'] ?? []), optelya_contact_page_id(OptelyaContactPage::Confirmation)];
    }

    return $args;
}
add_filter('wp_sitemaps_posts_query_args', 'optelya_confirmation_out_of_sitemap', 10, 2);

/**
 * Home › Contact › page: the trail of a contact page.
 *
 * @return list<array{label: string, url: string}>
 */
function optelya_contact_breadcrumb(OptelyaContactPage $page): array
{
    $parent = $page->parent();

    return [
        optelya_breadcrumb_home(),
        ...($parent !== null ? [['label' => get_the_title(optelya_contact_page_id($parent)), 'url' => (string) get_permalink(optelya_contact_page_id($parent))]] : []),
        ['label' => get_the_title(optelya_contact_page_id($page)), 'url' => ''],
    ];
}

/**
 * Migration to 5.4.0, once per environment: both pages, published, given
 * their default texts and the steps of the homepage's contact block.
 */
function optelya_seed_contact_pages(): string
{
    if (get_option(OPTELYA_CONTACT_PAGES_SEEDED_OPTION)) {
        return 'Pages de contact déjà posées sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : pages de contact non posées, elles seront rejouées.';
    }

    $pages = (array) get_option(OPTELYA_CONTACT_PAGES_OPTION, []);
    $defaults = optelya_seed_resolve_home(optelya_seed_contact_pages_data(), home_url('/'));
    $author = (int) get_post_field('post_author', (int) get_option('page_on_front'));

    foreach (OptelyaContactPage::cases() as $page) {
        $pageId = (int) ($pages[$page->value] ?? 0);

        if (get_post($pageId) === null) {
            $parent = $page->parent();
            $pageId = (int) wp_insert_post([
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_title' => $page->title(),
                'post_name' => $page->slug(),
                'post_parent' => $parent !== null ? (int) ($pages[$parent->value] ?? 0) : 0,
                'post_author' => $author,
            ]);
            $pages[$page->value] = $pageId;
            update_option(OPTELYA_CONTACT_PAGES_OPTION, $pages, false);
        }

        foreach ((array) $defaults[$page->value] as $name => $value) {
            $current = optelya_field($name, $pageId);
            $value = $name === 'contact' ? optelya_home_contact() + (array) $value : $value;
            $filled = optelya_fill_empty($current, $value);

            if ($filled !== $current) {
                update_field($page->fieldKey($name), $filled, $pageId);
            }
        }
    }

    update_option(OPTELYA_CONTACT_PAGES_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Pages de contact posées : %s.', implode(', ', array_map(static fn(OptelyaContactPage $page): string => (string) get_permalink(optelya_contact_page_id($page)), OptelyaContactPage::cases())));
}

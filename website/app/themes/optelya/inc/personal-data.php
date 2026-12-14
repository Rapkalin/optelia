<?php

/**
 * Contact → Données personnelles (decision of 14/12/2026): who left an
 * e-mail through a form, from which page, and until when the site keeps it.
 * Two sources: the contact requests, stored here (name, e-mail, page; the
 * message stays in the e-mail), and the registrations to the events
 * (inc/registrations.php). Rules: inc/enums/OptelyaPersonalData.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_CONTACT_PURGE_HOOK = 'optelya_purge_contact_requests';
const OPTELYA_ERASE_ACTION = 'optelya_erase_personal_data';
const OPTELYA_ERASED_QUERY = 'efface';

/**
 * Not public, no screen of its own: only Contact → Données personnelles
 * shows them.
 */
function optelya_register_contact_requests(): void
{
    register_post_type(OptelyaPersonalData::CONTACT_POST_TYPE, [
        'label' => __('Demandes de contact', 'optelya'),
        'public' => false,
        'show_ui' => false,
        'show_in_rest' => false,
        'rewrite' => false,
        'query_var' => false,
        'supports' => ['title'],
    ]);
}
add_action('init', 'optelya_register_contact_requests');

/**
 * @param array<string, string>               $values
 * @param array{title: string, url: string}   $page
 */
function optelya_store_contact_request(array $values, array $page): void
{
    wp_insert_post([
        'post_type' => OptelyaPersonalData::CONTACT_POST_TYPE,
        'post_status' => 'private',
        'post_title' => $values[OptelyaContactField::Name->value],
        'meta_input' => [
            OptelyaRegistration::meta(OptelyaContactField::Email->value) => strtolower($values[OptelyaContactField::Email->value]),
            OptelyaRegistration::meta('page_title') => $page['title'],
            OptelyaRegistration::meta('page_url') => $page['url'],
        ],
    ]);
}

/**
 * @return list<WP_Post>
 */
function optelya_contact_requests(string $email = ''): array
{
    $query = ['post_type' => OptelyaPersonalData::CONTACT_POST_TYPE, 'post_status' => 'private', 'numberposts' => -1];

    if ($email !== '') {
        $query += ['meta_key' => OptelyaRegistration::meta(OptelyaContactField::Email->value), 'meta_value' => strtolower($email)];
    }

    return get_posts($query);
}

/**
 * Erases the contact requests sent more than three months ago. Returns how many.
 */
function optelya_purge_contact_requests(): int
{
    $ids = get_posts([
        'post_type' => OptelyaPersonalData::CONTACT_POST_TYPE,
        'post_status' => 'private',
        'numberposts' => -1,
        'fields' => 'ids',
        'date_query' => [['before' => OptelyaPersonalData::MONTHS_KEPT . ' months ago', 'inclusive' => true]],
    ]);

    return count(array_filter(array_map(static fn(int $id): bool => (bool) wp_delete_post($id, true), array_map('intval', $ids))));
}
add_action(OPTELYA_CONTACT_PURGE_HOOK, static function (): void {
    optelya_purge_contact_requests();
});

function optelya_schedule_contact_purge(): void
{
    if (! wp_next_scheduled(OPTELYA_CONTACT_PURGE_HOOK)) {
        wp_schedule_event(time(), 'daily', OPTELYA_CONTACT_PURGE_HOOK);
    }
}
add_action('init', 'optelya_schedule_contact_purge');

/**
 * Every line of the screen, the latest first.
 *
 * @return list<array{id: int, form: string, name: string, email: string, page: string, url: string, received: DateTimeImmutable, erased: ?DateTimeImmutable}>
 */
function optelya_personal_data_rows(): array
{
    $zone = wp_timezone();
    $rows = [];

    foreach (optelya_contact_requests() as $post) {
        $received = new DateTimeImmutable($post->post_date, $zone);
        $rows[] = [
            'id' => $post->ID,
            'form' => __('Contact', 'optelya'),
            'name' => $post->post_title,
            'email' => (string) get_post_meta($post->ID, OptelyaRegistration::meta(OptelyaContactField::Email->value), true),
            'page' => (string) get_post_meta($post->ID, OptelyaRegistration::meta('page_title'), true),
            'url' => (string) get_post_meta($post->ID, OptelyaRegistration::meta('page_url'), true),
            'received' => $received,
            'erased' => OptelyaPersonalData::contactErasedAt($received),
        ];
    }

    $registrations = get_posts(['post_type' => OptelyaRegistration::POST_TYPE, 'post_status' => OPTELYA_REGISTRATION_STATUSES, 'numberposts' => -1]);

    foreach ($registrations as $post) {
        $rows[] = [
            'id' => $post->ID,
            'form' => __('Inscription', 'optelya'),
            'name' => $post->post_title,
            'email' => (string) get_post_meta($post->ID, OptelyaRegistration::meta(OptelyaContactField::Email->value), true),
            'page' => get_the_title($post->post_parent),
            'url' => (string) get_permalink($post->post_parent),
            'received' => new DateTimeImmutable($post->post_date, $zone),
            'erased' => OptelyaPersonalData::registrationErasedAt(OptelyaEvent::days(optelya_field('days', $post->post_parent))),
        ];
    }

    usort($rows, static fn(array $a, array $b): int => $b['received'] <=> $a['received']);

    return $rows;
}

/**
 * Contact → Données personnelles, after the settings.
 */
function optelya_register_personal_data_page(): void
{
    add_submenu_page(
        OptelyaAdminScreen::CONTACT_PAGE,
        __('Données personnelles', 'optelya'),
        __('Données personnelles', 'optelya'),
        OptelyaRole::CONTACT_CAPABILITY,
        OptelyaAdminScreen::PERSONAL_DATA_PAGE,
        'optelya_render_personal_data_page',
        20,
    );
}
add_action('admin_menu', 'optelya_register_personal_data_page', 20);

function optelya_render_personal_data_page(): void
{
    if (! current_user_can(OptelyaRole::CONTACT_CAPABILITY)) {
        return;
    }

    $search = sanitize_text_field(wp_unslash((string) ($_GET['s'] ?? '')));
    $rows = array_values(array_filter(optelya_personal_data_rows(), static fn(array $row): bool => OptelyaPersonalData::matches($row, $search)));
    $pages = max(1, (int) ceil(count($rows) / OptelyaPersonalData::PER_PAGE));
    $page = min($pages, max(1, absint($_GET['paged'] ?? 1)));

    get_template_part('admin/personal-data', null, [
        'rows' => array_slice($rows, ($page - 1) * OptelyaPersonalData::PER_PAGE, OptelyaPersonalData::PER_PAGE),
        'total' => count($rows),
        'search' => $search,
        'page' => $page,
        'pages' => $pages,
        'erased' => isset($_GET[OPTELYA_ERASED_QUERY]),
    ]);
}

/**
 * « Effacer »: one line, at the person's request. A registration erased this
 * way gives its place back.
 */
function optelya_handle_erase_personal_data(): void
{
    if (! current_user_can(OptelyaRole::CONTACT_CAPABILITY)) {
        wp_die(esc_html__('Vous ne pouvez pas effacer ces données.', 'optelya'), '', ['response' => 403]);
    }

    $id = absint($_POST['id'] ?? 0);
    check_admin_referer(OPTELYA_ERASE_ACTION . '_' . $id);

    if (in_array(get_post_type($id), [OptelyaPersonalData::CONTACT_POST_TYPE, OptelyaRegistration::POST_TYPE], true)) {
        wp_delete_post($id, true);
    }

    wp_safe_redirect(add_query_arg([OPTELYA_ERASED_QUERY => '1'], admin_url('admin.php?page=' . OptelyaAdminScreen::PERSONAL_DATA_PAGE)));
    exit;
}
add_action('admin_post_' . OPTELYA_ERASE_ACTION, 'optelya_handle_erase_personal_data');

/**
 * @param list<string> $args
 * @return list<string>
 */
function optelya_personal_data_removable_args(array $args): array
{
    $args[] = OPTELYA_ERASED_QUERY;

    return $args;
}
add_filter('removable_query_args', 'optelya_personal_data_removable_args');

/**
 * Tools → Export / Erase personal data find the contact requests by e-mail,
 * as they find the registrations.
 *
 * @param array<string, array<string, mixed>> $handlers
 * @return array<string, array<string, mixed>>
 */
function optelya_contact_privacy_exporters(array $handlers): array
{
    $handlers['optelya-contact'] = ['exporter_friendly_name' => __('Demandes de contact', 'optelya'), 'callback' => 'optelya_export_contact_requests'];

    return $handlers;
}
add_filter('wp_privacy_personal_data_exporters', 'optelya_contact_privacy_exporters');

/**
 * @param array<string, array<string, mixed>> $handlers
 * @return array<string, array<string, mixed>>
 */
function optelya_contact_privacy_erasers(array $handlers): array
{
    $handlers['optelya-contact'] = ['eraser_friendly_name' => __('Demandes de contact', 'optelya'), 'callback' => 'optelya_erase_contact_requests'];

    return $handlers;
}
add_filter('wp_privacy_personal_data_erasers', 'optelya_contact_privacy_erasers');

/**
 * @return array{data: list<array<string, mixed>>, done: bool}
 */
function optelya_export_contact_requests(string $email): array
{
    $data = array_map(static fn(WP_Post $post): array => [
        'group_id' => 'optelya-contact',
        'group_label' => __('Demandes de contact', 'optelya'),
        'item_id' => 'contact-' . $post->ID,
        'data' => [
            ['name' => __('Envoyée le', 'optelya'), 'value' => get_the_date('d/m/Y', $post)],
            ['name' => OptelyaContactField::Name->label(), 'value' => $post->post_title],
            ['name' => OptelyaContactField::Email->label(), 'value' => $email],
            ['name' => __('Page du formulaire', 'optelya'), 'value' => (string) get_post_meta($post->ID, OptelyaRegistration::meta('page_title'), true)],
            ['name' => __('Adresse du formulaire', 'optelya'), 'value' => (string) get_post_meta($post->ID, OptelyaRegistration::meta('page_url'), true)],
        ],
    ], optelya_contact_requests($email));

    return ['data' => $data, 'done' => true];
}

/**
 * @return array{items_removed: int, items_retained: bool, messages: list<string>, done: bool}
 */
function optelya_erase_contact_requests(string $email): array
{
    $removed = 0;

    foreach (optelya_contact_requests($email) as $post) {
        $removed += wp_delete_post($post->ID, true) ? 1 : 0;
    }

    return ['items_removed' => $removed, 'items_retained' => false, 'messages' => [], 'done' => true];
}

<?php

/**
 * Page of the personal link of each registration e-mail (mockup
 * « desinscription »): the event's page with the registration's ID and key.
 * No account, no password: the key is checked, then the person cancels
 * the place, asks for no more e-mail, or both. Never indexed, never cached.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * The link's registration, if its key is right and it belongs to the event
 * of the page; null otherwise — a guessed or broken link opens nothing.
 */
function optelya_cancel_registration(): ?WP_Post
{
    $id = absint($_GET[OPTELYA_CANCEL_ID_QUERY] ?? 0);
    $key = $_GET[OPTELYA_CANCEL_KEY_QUERY] ?? '';
    $post = $id > 0 ? get_post($id) : null;

    if (! $post instanceof WP_Post || ! is_string($key) || $post->post_type !== OptelyaRegistration::POST_TYPE || $post->post_parent !== (int) get_queried_object_id()) {
        return null;
    }

    return hash_equals(OptelyaRegistration::key($id, optelya_registration_email($id), optelya_contact_secret()), $key) ? $post : null;
}

function optelya_is_cancel_page(): bool
{
    return is_singular(OptelyaPostType::Event->value) && isset($_GET[OPTELYA_CANCEL_ID_QUERY]);
}

function optelya_is_cancelled(WP_Post $registration): bool
{
    return OptelyaRegistrationStatus::of(get_post_meta($registration->ID, OptelyaRegistration::meta(OptelyaRegistration::STATUS), true)) === OptelyaRegistrationStatus::Cancelled;
}

/**
 * What the page shows: the form, or the heading that replaces it.
 *
 * @return array{registration: ?WP_Post, heading: ?OptelyaCatalogSetting}
 */
function optelya_cancel_state(): array
{
    $registration = optelya_cancel_registration();
    $done = isset($_GET[OPTELYA_CANCEL_DONE_QUERY]);

    $heading = match (true) {
        $registration === null => OptelyaCatalogSetting::CancelInvalid,
        optelya_is_cancelled($registration) => OptelyaCatalogSetting::CancelDone,
        // Put in the trash by Optelya: nothing left to cancel.
        $registration->post_status !== 'publish' => OptelyaCatalogSetting::CancelInvalid,
        $done => OptelyaCatalogSetting::CancelMuted,
        default => null,
    };

    return ['registration' => $registration, 'heading' => $heading];
}

/**
 * The form posted: the key is the proof, as for opening the page.
 */
function optelya_cancel_handle(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_POST[OptelyaContactForm::ACTION_FIELD] ?? '') !== OPTELYA_CANCEL_ACTION || ! optelya_is_cancel_page()) {
        return;
    }

    $registration = optelya_cancel_registration();
    $cancel = ! empty($_POST[OPTELYA_CANCEL_EVENT_FIELD]);
    $mute = ! empty($_POST[OPTELYA_CANCEL_ALL_FIELD]);

    if ($registration === null || $registration->post_status !== 'publish' || (! $cancel && ! $mute)) {
        // Nothing ticked: the form again, with its message.
        return;
    }

    if ($cancel) {
        optelya_registration_cancel($registration->ID);
    }

    if ($mute) {
        optelya_registration_mute(optelya_registration_email($registration->ID));
    }

    wp_safe_redirect(add_query_arg(OPTELYA_CANCEL_DONE_QUERY, '1', optelya_registration_cancel_url($registration->ID)), 303);
    exit;
}
add_action('template_redirect', 'optelya_cancel_handle');

/**
 * The place goes back to the others first — a mail that never ends keeps
 * no place — then the person and the event's recipient are told.
 */
function optelya_registration_cancel(int $registrationId): void
{
    update_post_meta($registrationId, OptelyaRegistration::meta(OptelyaRegistration::STATUS), OptelyaRegistrationStatus::Cancelled->value);
    wp_trash_post($registrationId);
    optelya_registration_mail(OptelyaRegistrationMail::Cancelled, $registrationId);
    optelya_registration_notify_cancel($registrationId);
}

/**
 * No more e-mail about the events, nor consent to be contacted again, on
 * every registration of the address.
 */
function optelya_registration_mute(string $email): void
{
    foreach (optelya_registrations_of($email) as $post) {
        update_post_meta($post->ID, OptelyaRegistration::meta(OptelyaRegistration::MUTED), '1');
        update_post_meta($post->ID, OptelyaRegistration::meta('consent'), '');
    }
}

function optelya_registration_notify_cancel(int $registrationId): bool
{
    $event = optelya_event((int) wp_get_post_parent_id($registrationId));
    $title = wp_specialchars_decode((string) $event['title'], ENT_QUOTES);
    $name = optelya_registration_name($registrationId);

    $lines = [
        OptelyaContactField::Name->label() . ' : ' . $name,
        OptelyaContactField::Email->label() . ' : ' . optelya_registration_email($registrationId),
        '',
        __('Événement', 'optelya') . ' : ' . $title . ' — ' . optelya_registration_date($event),
        __('Les inscrits', 'optelya') . ' : ' . optelya_registrations_url((int) $event['id']),
    ];

    $subject = sprintf(
        /* translators: 1: site name, 2: event, 3: person */
        __('[%1$s] Annulation — %2$s — %3$s', 'optelya'),
        wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES),
        $title,
        $name,
    );

    return wp_mail(optelya_event_recipient((int) $event['id']), $subject, implode("\n", $lines));
}

/**
 * The event renamed: WordPress sends its old address to the new one, the
 * personal link keeps its two parameters.
 */
function optelya_cancel_old_slug(string $url): string
{
    $id = absint($_GET[OPTELYA_CANCEL_ID_QUERY] ?? 0);
    $key = $_GET[OPTELYA_CANCEL_KEY_QUERY] ?? '';

    return $id > 0 && is_string($key) ? add_query_arg([OPTELYA_CANCEL_ID_QUERY => $id, OPTELYA_CANCEL_KEY_QUERY => rawurlencode($key)], $url) : $url;
}
add_filter('old_slug_redirect_url', 'optelya_cancel_old_slug');

function optelya_cancel_template(string $template): string
{
    return optelya_is_cancel_page() ? (string) locate_template('registration-cancel.php') : $template;
}
add_filter('template_include', 'optelya_cancel_template');

/**
 * @param array<string, bool|string> $robots
 * @return array<string, bool|string>
 */
function optelya_cancel_robots(array $robots): array
{
    return optelya_is_cancel_page() ? wp_robots_no_robots($robots) : $robots;
}
add_filter('wp_robots', 'optelya_cancel_robots', 20);

/**
 * @param array<string, string> $parts
 * @return array<string, string>
 */
function optelya_cancel_title(array $parts): array
{
    if (optelya_is_cancel_page()) {
        $parts['title'] = __('Annuler mon inscription', 'optelya');
    }

    return $parts;
}
add_filter('document_title_parts', 'optelya_cancel_title', 20);

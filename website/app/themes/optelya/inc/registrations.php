<?php

/**
 * Registrations to an event, through the form of its page: kept per event,
 * seen and confirmed in Événements → Inscriptions by the editor and the
 * administrator, reminded two days before, cancelled by the person from the
 * link of each e-mail, erased three months after the event. The rules without
 * WordPress live in inc/enums/OptelyaRegistration.php — see
 * readme/contact.md.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/** Field of acf-json/group_optelya_event.json: the addresses an event can send its registrations to. */
const OPTELYA_EVENT_RECIPIENT_FIELD = 'field_optelya_event_recipient';
const OPTELYA_EVENT_RECIPIENT_CHANGE_META = '_optelya_recipient_change';
const OPTELYA_REGISTRATION_PURGE_HOOK = 'optelya_purge_registrations';
const OPTELYA_REGISTRATION_REMINDER_HOOK = 'optelya_remind_registrations';
/** Filter of the registrations list: one event. Not « optelya_event », the events' own query var. */
const OPTELYA_REGISTRATION_EVENT_QUERY = 'registrations_of';
/** Back from a bulk action: how many it changed. */
const OPTELYA_REGISTRATION_CHANGED_QUERY = 'optelya_changed';
const OPTELYA_REGISTRATION_STATUSES = ['publish', 'trash'];
/** The personal link: the event's page, with these two parameters. */
const OPTELYA_CANCEL_ID_QUERY = 'inscription';
const OPTELYA_CANCEL_KEY_QUERY = 'cle';
/** Back from the cancel form. */
const OPTELYA_CANCEL_DONE_QUERY = 'fait';
const OPTELYA_CANCEL_ACTION = 'optelya_cancel';
const OPTELYA_CANCEL_EVENT_FIELD = 'cancel_event';
const OPTELYA_CANCEL_ALL_FIELD = 'cancel_all';

/**
 * Not public: no URL, no search, no REST, no sitemap. Only the Contact
 * capability opens the list (editor and administrator, decision of
 * 27/11/2026); nobody creates one by hand.
 */
function optelya_register_registrations(): void
{
    $capability = OptelyaRole::CONTACT_CAPABILITY;

    register_post_type(OptelyaRegistration::POST_TYPE, [
        'labels' => [
            'name' => __('Inscriptions', 'optelya'),
            'singular_name' => __('Inscription', 'optelya'),
            'all_items' => __('Inscriptions', 'optelya'),
            'search_items' => __('Chercher un nom', 'optelya'),
            'not_found' => __('Aucune inscription.', 'optelya'),
            'not_found_in_trash' => __('Aucune inscription dans la corbeille.', 'optelya'),
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => 'edit.php?post_type=' . OptelyaPostType::Event->value,
        'show_in_rest' => false,
        'rewrite' => false,
        'query_var' => false,
        'supports' => ['title'],
        'map_meta_cap' => true,
        'capabilities' => [
            'create_posts' => 'do_not_allow',
            'edit_posts' => $capability,
            'edit_others_posts' => $capability,
            'edit_published_posts' => $capability,
            'publish_posts' => $capability,
            'read_private_posts' => $capability,
            'delete_posts' => $capability,
            'delete_others_posts' => $capability,
            'delete_published_posts' => $capability,
        ],
    ]);
}
add_action('init', 'optelya_register_registrations');

/**
 * Restored from the trash, a registration is published again — WordPress
 * would make it a draft, out of the places, the list's actions and the purge.
 */
function optelya_registration_untrash_status(string $status, int $postId, string $previous): string
{
    return get_post_type($postId) === OptelyaRegistration::POST_TYPE ? $previous : $status;
}
add_filter('wp_untrash_post_status', 'optelya_registration_untrash_status', 10, 3);

/**
 * Cancelled by the person, then restored by Optelya: to confirm again.
 */
function optelya_registration_untrashed(int $postId): void
{
    $key = OptelyaRegistration::meta(OptelyaRegistration::STATUS);

    if (get_post_type($postId) === OptelyaRegistration::POST_TYPE && OptelyaRegistrationStatus::of(get_post_meta($postId, $key, true)) === OptelyaRegistrationStatus::Cancelled) {
        update_post_meta($postId, $key, OptelyaRegistrationStatus::Pending->value);
    }
}
add_action('untrashed_post', 'optelya_registration_untrashed');

/**
 * The notice « N inscriptions mises à jour » is not carried to the next action.
 *
 * @param list<string> $args
 * @return list<string>
 */
function optelya_registration_removable_args(array $args): array
{
    $args[] = OPTELYA_REGISTRATION_CHANGED_QUERY;

    return $args;
}
add_filter('removable_query_args', 'optelya_registration_removable_args');

/**
 * Places taken per event: one query per page, whatever the number of cards.
 * A registration in the trash gives its place back.
 *
 * @return array<int, int>
 */
function optelya_registrations_taken(): array
{
    static $taken = null;

    if ($taken === null) {
        global $wpdb;

        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT post_parent, COUNT(*) AS taken FROM {$wpdb->posts} WHERE post_type = %s AND post_status = 'publish' GROUP BY post_parent",
            OptelyaRegistration::POST_TYPE,
        ), ARRAY_A);

        $taken = [];

        foreach ((array) $rows as $row) {
            $taken[(int) $row['post_parent']] = (int) $row['taken'];
        }
    }

    return $taken;
}

/**
 * The address typed on the event (decided on 14/12/2026: free, on the page),
 * else the contact form's.
 */
function optelya_event_recipient(int $eventId): string
{
    $typed = sanitize_email(optelya_text(optelya_field('recipient', $eventId)));

    return is_email($typed) ? $typed : optelya_contact_recipient();
}

/**
 * Anyone who edits an event may send its registrations elsewhere: each change
 * is kept on the event and told to the contact form's address.
 */
function optelya_event_recipient_changed(mixed $value, int|string $postId): mixed
{
    $after = sanitize_email((string) $value);
    $before = is_int($postId) || ctype_digit((string) $postId) ? (string) get_post_meta((int) $postId, 'recipient', true) : '';

    if ($before === '' || $after === $before || get_post_type((int) $postId) !== OptelyaPostType::Event->value) {
        return $after;
    }

    $user = wp_get_current_user();
    $who = $user->exists() ? $user->display_name : __('Système', 'optelya');
    update_post_meta((int) $postId, OPTELYA_EVENT_RECIPIENT_CHANGE_META, ['who' => $who, 'time' => time(), 'before' => $before]);

    $title = get_the_title((int) $postId);
    wp_mail(optelya_contact_recipient(), sprintf(
        /* translators: %s: event title */
        __('Adresse des inscriptions modifiée – %s', 'optelya'),
        $title,
    ), implode("\n", [
        /* translators: %s: event title */
        sprintf(__('Les inscriptions à « %s » partent désormais vers une autre adresse.', 'optelya'), $title),
        '',
        /* translators: %s: e-mail address */
        sprintf(__('Avant : %s', 'optelya'), $before),
        /* translators: %s: e-mail address */
        sprintf(__('Après : %s', 'optelya'), $after !== '' ? $after : optelya_contact_recipient()),
        /* translators: %s: name of the person */
        sprintf(__('Par : %s', 'optelya'), $who),
        '',
        (string) get_edit_post_link((int) $postId, 'raw'),
    ]));

    return $after;
}
add_filter('acf/update_value/key=' . OPTELYA_EVENT_RECIPIENT_FIELD, 'optelya_event_recipient_changed', 10, 2);

/**
 * The last change, under the field.
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>
 */
function optelya_event_recipient_history(array $field): array
{
    $change = get_post_meta((int) get_the_ID(), OPTELYA_EVENT_RECIPIENT_CHANGE_META, true);

    if (is_array($change) && isset($change['who'], $change['time'], $change['before'])) {
        $field['instructions'] .= ' ' . sprintf(
            /* translators: 1: name, 2: date, 3: former address */
            __('Dernier changement : %1$s, le %2$s (avant : %3$s).', 'optelya'),
            (string) $change['who'],
            wp_date(__('j/m/Y à H:i', 'optelya'), (int) $change['time']),
            (string) $change['before'],
        );
    }

    return $field;
}
add_filter('acf/prepare_field/key=' . OPTELYA_EVENT_RECIPIENT_FIELD, 'optelya_event_recipient_history');

/**
 * @return list<WP_Post>
 */
function optelya_registrations_of(string $email, int $eventId = 0, array $statuses = OPTELYA_REGISTRATION_STATUSES): array
{
    $query = [
        'post_type' => OptelyaRegistration::POST_TYPE,
        'post_status' => $statuses,
        'meta_key' => OptelyaRegistration::meta(OptelyaContactField::Email->value),
        'meta_value' => strtolower($email),
        'numberposts' => -1,
    ];

    // post_parent 0 would mean « without an event »: every event, then.
    return get_posts($eventId > 0 ? $query + ['post_parent' => $eventId] : $query);
}

/**
 * Posted to the event's page, while registration is open.
 */
function optelya_registration_handle(): void
{
    if (! optelya_form_is_posted(OptelyaForm::Registration) || ! is_singular(OptelyaPostType::Event->value)) {
        return;
    }

    $input = wp_unslash($_POST);
    $checked = OptelyaContactForm::validate($input, OptelyaForm::Registration);
    $checked['values']['consent'] = empty($input[OptelyaContactForm::CONSENT]) ? '' : '1';
    $event = optelya_current_event();
    $deliver = static fn(array $values): OptelyaContactOutcome => optelya_register($event, $values);

    optelya_form_finish(OptelyaForm::Registration, optelya_contact_outcome($input, $checked, $deliver), $checked);
}
add_action('template_redirect', 'optelya_registration_handle');

/**
 * Checked again on sending: the page may have been opened before the
 * deadline or the last place. Someone registered twice gets one place, and
 * the same answer — nothing tells whether an address is already registered.
 *
 * @param array<string, mixed>  $event
 * @param array<string, string> $values
 */
function optelya_register(array $event, array $values): OptelyaContactOutcome
{
    if (optelya_event_state($event) !== OptelyaEventState::Open) {
        return OptelyaContactOutcome::Closed;
    }

    $email = strtolower($values[OptelyaContactField::Email->value]);

    // Not the trash: a registration put there gave its place back, the person may ask again.
    if (optelya_registrations_of($email, $event['id'], ['publish']) !== []) {
        return OptelyaContactOutcome::Registered;
    }

    $meta = [
        OptelyaRegistration::meta(OptelyaRegistration::STATUS) => OptelyaRegistrationStatus::Pending->value,
        OptelyaRegistration::meta('consent') => $values['consent'],
    ];

    foreach (OptelyaRegistration::storedFields() as $field) {
        $meta[OptelyaRegistration::meta($field->value)] = $field === OptelyaContactField::Email ? $email : $values[$field->value];
    }

    $id = wp_insert_post([
        'post_type' => OptelyaRegistration::POST_TYPE,
        'post_status' => 'publish',
        'post_parent' => $event['id'],
        'post_title' => $values[OptelyaContactField::Name->value],
        'meta_input' => $meta,
    ], true);

    if (is_wp_error($id)) {
        return OptelyaContactOutcome::MailFailed;
    }

    optelya_registration_notify($event, $values);
    optelya_registration_mail(OptelyaRegistrationMail::Received, $id);

    return OptelyaContactOutcome::Registered;
}

/**
 * « jeudi 10 décembre 2026, 11 h – 11 h 45 », for the e-mails.
 *
 * @param array<string, mixed> $event
 */
function optelya_registration_date(array $event): string
{
    return implode(', ', array_filter([mb_lcfirst(OptelyaEvent::dateText($event['days'])), OptelyaEvent::hours($event['days'])]));
}

/**
 * To the event's recipient. The registration is stored whatever happens to
 * the e-mail: the list in the admin is the reference.
 *
 * @param array<string, mixed>  $event
 * @param array<string, string> $values
 */
function optelya_registration_notify(array $event, array $values): bool
{
    $title = wp_specialchars_decode((string) $event['title'], ENT_QUOTES);
    $lines = [];

    foreach (OptelyaForm::Registration->fields() as $field) {
        $lines[] = $field->label() . ' : ' . ($values[$field->value] !== '' ? $values[$field->value] : '—');
    }

    $lines[] = __('Accepte d’être recontacté', 'optelya') . ' : ' . ($values['consent'] === '1' ? __('oui', 'optelya') : __('non', 'optelya'));
    $lines[] = '';
    $lines[] = __('Événement', 'optelya') . ' : ' . $title . ' — ' . optelya_registration_date($event);
    $lines[] = (string) $event['url'];
    $lines[] = __('Les inscrits, à confirmer', 'optelya') . ' : ' . optelya_registrations_url((int) $event['id']);

    $subject = sprintf(
        /* translators: 1: site name, 2: event, 3: company */
        __('[%1$s] Inscription — %2$s — %3$s', 'optelya'),
        wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES),
        $title,
        $values[OptelyaContactField::Company->value],
    );

    // Validated address, and clean() strips line breaks: no header injected through Reply-To.
    return wp_mail(optelya_event_recipient((int) $event['id']), $subject, implode("\n", $lines), ['Reply-To: ' . $values[OptelyaContactField::Email->value]]);
}

function optelya_registration_email(int $registrationId): string
{
    return (string) get_post_meta($registrationId, OptelyaRegistration::meta(OptelyaContactField::Email->value), true);
}

function optelya_registration_name(int $registrationId): string
{
    return wp_specialchars_decode((string) get_post_field('post_title', $registrationId), ENT_QUOTES);
}

/**
 * Where to join the event, for the confirmed: written on the event, never
 * shown on its page; else its place.
 *
 * @param array<string, mixed> $event
 */
function optelya_event_access(array $event): string
{
    $access = optelya_text(optelya_field('access', (int) $event['id']));

    return $access !== '' ? $access : implode(' · ', array_filter([$event['place'], $event['place_details']]));
}

/**
 * The personal link of a registration, on its event's page: cancel, no more
 * e-mail. Its key stands for a password (OptelyaRegistration::key()).
 */
function optelya_registration_cancel_url(int $registrationId): string
{
    return add_query_arg([
        OPTELYA_CANCEL_ID_QUERY => $registrationId,
        OPTELYA_CANCEL_KEY_QUERY => OptelyaRegistration::key($registrationId, optelya_registration_email($registrationId), optelya_contact_secret()),
    ], (string) get_permalink((int) wp_get_post_parent_id($registrationId)));
}

/**
 * One of the e-mails to the person, written in Événements → Réglages, its
 * footer added. Nothing to whoever asked for no more e-mail, nor without a
 * text.
 */
function optelya_registration_mail(OptelyaRegistrationMail $mail, int $registrationId): bool
{
    $email = optelya_registration_email($registrationId);
    $muted = get_post_meta($registrationId, OptelyaRegistration::meta(OptelyaRegistration::MUTED), true) === '1';

    if (is_email($email) === false || $muted) {
        return false;
    }

    $event = optelya_event((int) wp_get_post_parent_id($registrationId));

    return optelya_send_registration_mail($mail, $email, [
        'participant' => optelya_registration_name($registrationId),
        'événement' => wp_specialchars_decode((string) $event['title'], ENT_QUOTES),
        'date' => optelya_registration_date($event),
        'accès' => optelya_event_access($event),
        'annulation' => optelya_registration_cancel_url($registrationId),
    ], optelya_event_recipient((int) $event['id']));
}

/**
 * An e-mail as written in the settings, its « {…} » filled with $values, its
 * footer added. The real ones and the tests (inc/registration-test-mail.php)
 * go through here: a test shows exactly what a person receives.
 *
 * @param array<string, string> $values Keys of OptelyaRegistrationMail::PLACEHOLDERS.
 */
function optelya_send_registration_mail(OptelyaRegistrationMail $mail, string $to, array $values, string $replyTo, string $subjectPrefix = ''): bool
{
    $body = optelya_catalog_text($mail->body());

    if ($body === '') {
        return false;
    }

    $subject = optelya_catalog_text($mail->subject());
    $text = implode("\n\n", array_filter([$body, optelya_catalog_text(OptelyaCatalogSetting::RegistrationMailFooter)]));

    return wp_mail(
        $to,
        $subjectPrefix . OptelyaLabel::fill($subject !== '' ? $subject : $values['événement'], $values),
        OptelyaLabel::fill($text, $values),
        ['Reply-To: ' . $replyTo],
    );
}

/**
 * Steps beside the registration form.
 *
 * @return list<string>
 */
function optelya_registration_steps(int $eventId): array
{
    return array_values(array_filter(array_map(
        static fn(array $step): string => optelya_text($step['text'] ?? ''),
        optelya_rows(optelya_field(OptelyaEventText::RegistrationSteps->value, $eventId)),
    )));
}

/**
 * The registrations list, of one event when given.
 */
function optelya_registrations_url(int $eventId = 0): string
{
    $query = ['post_type' => OptelyaRegistration::POST_TYPE];

    if ($eventId > 0) {
        $query[OPTELYA_REGISTRATION_EVENT_QUERY] = $eventId;
    }

    return add_query_arg($query, admin_url('edit.php'));
}

function optelya_is_registrations_screen(): bool
{
    return function_exists('get_current_screen') && get_current_screen()?->id === 'edit-' . OptelyaRegistration::POST_TYPE;
}

/**
 * The person's name, without the link to an edit screen: a registration is
 * read, confirmed or put in the trash, never rewritten.
 *
 * @param array<string, string> $columns
 * @return array<string, string>
 */
function optelya_registration_columns(array $columns): array
{
    return [
        'cb' => $columns['cb'] ?? '',
        'person' => OptelyaContactField::Name->label(),
        'email' => OptelyaContactField::Email->label(),
        'company' => OptelyaContactField::Company->label(),
        'role' => OptelyaContactField::Role->label(),
        'consent' => __('Recontact accepté', 'optelya'),
        'event' => __('Événement', 'optelya'),
        'status' => __('Place', 'optelya'),
        'requested' => __('Demandée le', 'optelya'),
    ];
}
add_filter('manage_' . OptelyaRegistration::POST_TYPE . '_posts_columns', 'optelya_registration_columns');

function optelya_registration_column(string $column, int $postId): void
{
    $meta = static fn(string $key): string => (string) get_post_meta($postId, OptelyaRegistration::meta($key), true);
    $eventId = (int) wp_get_post_parent_id($postId);

    $text = match ($column) {
        'person' => get_the_title($postId),
        'consent' => $meta('consent') === '1' ? __('Oui', 'optelya') : __('Non', 'optelya'),
        'status' => OptelyaRegistrationStatus::of($meta(OptelyaRegistration::STATUS))->label(),
        'email', 'company', 'role' => $meta($column),
        'requested' => get_the_date('d/m/Y', $postId) . ' ' . get_the_time('H:i', $postId),
        default => null,
    };

    if ($column === 'event' && $eventId > 0) {
        printf('<a href="%s">%s</a>', esc_url(optelya_registrations_url($eventId)), esc_html(get_the_title($eventId)));
    } elseif ($column === 'person') {
        printf('<strong>%s</strong>', esc_html((string) $text));
    } elseif ($text !== null) {
        echo esc_html($text);
    }
}
add_action('manage_' . OptelyaRegistration::POST_TYPE . '_posts_custom_column', 'optelya_registration_column', 10, 2);

function optelya_registration_primary_column(string $column, string $screen): string
{
    return $screen === 'edit-' . OptelyaRegistration::POST_TYPE ? 'person' : $column;
}
add_filter('list_table_primary_column', 'optelya_registration_primary_column', 10, 2);

/**
 * Under the name: change the status, or the trash. No edit, no quick edit.
 *
 * @param array<string, string> $actions
 * @return array<string, string>
 */
function optelya_registration_row_actions(array $actions, WP_Post $post): array
{
    if ($post->post_type !== OptelyaRegistration::POST_TYPE) {
        return $actions;
    }

    $kept = array_intersect_key($actions, array_flip(['trash', 'untrash', 'delete']));

    if ($post->post_status !== 'publish') {
        return $kept;
    }

    $current = OptelyaRegistrationStatus::of(get_post_meta($post->ID, OptelyaRegistration::meta(OptelyaRegistration::STATUS), true));
    $next = $current === OptelyaRegistrationStatus::Pending ? OptelyaRegistrationStatus::Confirmed : OptelyaRegistrationStatus::Pending;
    // The list's own bulk action, for one line: same nonce, same handler.
    $url = wp_nonce_url(add_query_arg(['action' => $next->action(), 'post' => [$post->ID]], optelya_registrations_url()), 'bulk-posts');

    return [$next->action() => sprintf('<a href="%s">%s</a>', esc_url($url), esc_html($next->actionLabel()))] + $kept;
}
add_filter('post_row_actions', 'optelya_registration_row_actions', 10, 2);

/**
 * @param array<string, string> $actions
 * @return array<string, string>
 */
function optelya_registration_bulk_actions(array $actions): array
{
    foreach (OptelyaRegistrationStatus::settable() as $status) {
        $actions = [$status->action() => $status->actionLabel()] + $actions;
    }

    unset($actions['edit']);

    return $actions;
}
add_filter('bulk_actions-edit-' . OptelyaRegistration::POST_TYPE, 'optelya_registration_bulk_actions');

/**
 * edit.php has checked the nonce; each registration is checked again. A
 * place newly confirmed sends its e-mail.
 *
 * @param list<int|string> $postIds
 */
function optelya_registration_handle_bulk(string $sendback, string $action, array $postIds): string
{
    $status = array_values(array_filter(OptelyaRegistrationStatus::settable(), static fn(OptelyaRegistrationStatus $status): bool => $status->action() === $action))[0] ?? null;

    if ($status === null) {
        return $sendback;
    }

    $changed = 0;

    $key = OptelyaRegistration::meta(OptelyaRegistration::STATUS);

    foreach (array_map('intval', $postIds) as $postId) {
        // Not in the trash: a cancelled place is not confirmed by mistake.
        if (get_post_type($postId) !== OptelyaRegistration::POST_TYPE || get_post_status($postId) !== 'publish' || ! current_user_can('edit_post', $postId)) {
            continue;
        }

        $previous = OptelyaRegistrationStatus::of(get_post_meta($postId, $key, true));
        update_post_meta($postId, $key, $status->value);
        $changed++;

        if ($status === OptelyaRegistrationStatus::Confirmed && $previous !== $status) {
            optelya_registration_confirmed($postId);
        }
    }

    return add_query_arg(OPTELYA_REGISTRATION_CHANGED_QUERY, $changed, $sendback);
}
add_filter('handle_bulk_actions-edit-' . OptelyaRegistration::POST_TYPE, 'optelya_registration_handle_bulk', 10, 3);

function optelya_registration_changed_notice(): void
{
    $changed = isset($_GET[OPTELYA_REGISTRATION_CHANGED_QUERY]) ? absint($_GET[OPTELYA_REGISTRATION_CHANGED_QUERY]) : null;

    if ($changed === null || ! optelya_is_registrations_screen()) {
        return;
    }

    /* translators: %d: number of registrations */
    $message = sprintf(_n('%d inscription mise à jour.', '%d inscriptions mises à jour.', $changed, 'optelya'), $changed);
    printf('<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html($message));
}
add_action('admin_notices', 'optelya_registration_changed_notice');

/**
 * A registration has no edit screen: its line in the list says everything.
 * Only `action=edit`: post.php also puts in the trash and restores.
 */
function optelya_registration_no_edit_screen(): void
{
    global $typenow;

    if ($typenow === OptelyaRegistration::POST_TYPE && ($_GET['action'] ?? '') === 'edit') {
        wp_safe_redirect(optelya_registrations_url());
        exit;
    }
}
add_action('load-post.php', 'optelya_registration_no_edit_screen');

/**
 * Above the list: the registrations of one event.
 */
function optelya_registration_event_filter(string $postType): void
{
    if ($postType !== OptelyaRegistration::POST_TYPE) {
        return;
    }

    $current = absint($_GET[OPTELYA_REGISTRATION_EVENT_QUERY] ?? 0);
    $label = __('Événement', 'optelya');
    ?>
    <label class="screen-reader-text" for="optelya-registration-event"><?php echo esc_html($label); ?></label>
    <select id="optelya-registration-event" name="<?php echo esc_attr(OPTELYA_REGISTRATION_EVENT_QUERY); ?>">
        <option value="0"><?php esc_html_e('Tous les événements', 'optelya'); ?></option>
        <?php foreach (array_keys(optelya_registrations_taken()) as $eventId) : ?>
            <option value="<?php echo esc_attr((string) $eventId); ?>" <?php selected($current, $eventId); ?>><?php echo esc_html(get_the_title($eventId)); ?></option>
        <?php endforeach; ?>
    </select>
    <?php
}
add_action('restrict_manage_posts', 'optelya_registration_event_filter');

function optelya_registration_filter_query(WP_Query $query): void
{
    $eventId = absint($_GET[OPTELYA_REGISTRATION_EVENT_QUERY] ?? 0);

    if (is_admin() && $query->is_main_query() && $eventId > 0 && $query->get('post_type') === OptelyaRegistration::POST_TYPE) {
        $query->set('post_parent', $eventId);
    }
}
add_action('pre_get_posts', 'optelya_registration_filter_query');

/**
 * In the events list, to whoever sees the registrations: how many, and the
 * link to them.
 *
 * @param array<string, string> $columns
 * @return array<string, string>
 */
function optelya_event_registrations_column(array $columns): array
{
    return current_user_can(OptelyaRole::CONTACT_CAPABILITY) ? $columns + ['registrations' => __('Inscriptions', 'optelya')] : $columns;
}
add_filter('manage_' . OptelyaPostType::Event->value . '_posts_columns', 'optelya_event_registrations_column');

function optelya_event_registrations_cell(string $column, int $postId): void
{
    if ($column !== 'registrations') {
        return;
    }

    $taken = optelya_registrations_taken()[$postId] ?? 0;
    $places = (int) optelya_field('places', $postId);
    $text = $places > 0 ? sprintf('%d / %d', $taken, $places) : (string) $taken;

    printf('<a href="%s">%s</a>', esc_url(optelya_registrations_url($postId)), esc_html($text));
}
add_action('manage_' . OptelyaPostType::Event->value . '_posts_custom_column', 'optelya_event_registrations_cell', 10, 2);

/**
 * Erases the registrations of the events over for three months, and of the
 * events deleted. Returns how many.
 */
function optelya_purge_registrations(): int
{
    global $wpdb;

    $now = optelya_now();
    $erased = 0;
    $eventIds = $wpdb->get_col($wpdb->prepare("SELECT DISTINCT post_parent FROM {$wpdb->posts} WHERE post_type = %s", OptelyaRegistration::POST_TYPE));

    foreach (array_map('intval', (array) $eventIds) as $eventId) {
        $expired = get_post($eventId) === null || OptelyaRegistration::isExpired(OptelyaEvent::days(optelya_field('days', $eventId)), $now);

        if (! $expired) {
            continue;
        }

        $ids = get_posts(['post_type' => OptelyaRegistration::POST_TYPE, 'post_status' => OPTELYA_REGISTRATION_STATUSES, 'post_parent' => $eventId, 'numberposts' => -1, 'fields' => 'ids']);

        foreach ($ids as $id) {
            $erased += wp_delete_post((int) $id, true) ? 1 : 0;
        }
    }

    return $erased;
}
add_action(OPTELYA_REGISTRATION_PURGE_HOOK, static function (): void {
    optelya_purge_registrations();
});

/**
 * « Place confirmée », once whatever the clicks. Confirmed on the day of the
 * reminder: that e-mail stands for it.
 */
function optelya_registration_confirmed(int $registrationId): void
{
    $mailed = OptelyaRegistration::meta(OptelyaRegistration::CONFIRMED_MAILED);

    if (get_post_meta($registrationId, $mailed, true) === '1') {
        return;
    }

    update_post_meta($registrationId, $mailed, '1');
    optelya_registration_mail(OptelyaRegistrationMail::Confirmed, $registrationId);

    if (OptelyaRegistration::isReminderDue(optelya_event((int) wp_get_post_parent_id($registrationId))['days'], optelya_now())) {
        update_post_meta($registrationId, OptelyaRegistration::meta(OptelyaRegistration::REMINDED), '1');
    }
}

/**
 * The reminders of the events two days ahead, to the confirmed places, once.
 * Returns how many left.
 */
function optelya_remind_registrations(): int
{
    $now = optelya_now();
    $sent = 0;

    foreach (optelya_upcoming_events() as $event) {
        if ($event['registration'] !== OptelyaEvent::REGISTRATION_SITE || ! OptelyaRegistration::isReminderDue($event['days'], $now)) {
            continue;
        }

        $ids = get_posts([
            'post_type' => OptelyaRegistration::POST_TYPE,
            'post_status' => 'publish',
            'post_parent' => $event['id'],
            'numberposts' => -1,
            'fields' => 'ids',
            'meta_query' => [
                ['key' => OptelyaRegistration::meta(OptelyaRegistration::STATUS), 'value' => OptelyaRegistrationStatus::Confirmed->value],
                ['key' => OptelyaRegistration::meta(OptelyaRegistration::REMINDED), 'compare' => 'NOT EXISTS'],
            ],
        ]);

        foreach (array_map('intval', $ids) as $id) {
            // Marked first: a run started meanwhile (WP-Cron locks, mostly)
            // skips it. A failed e-mail is not sent again.
            update_post_meta($id, OptelyaRegistration::meta(OptelyaRegistration::REMINDED), '1');
            $sent += optelya_registration_mail(OptelyaRegistrationMail::Reminder, $id) ? 1 : 0;
        }
    }

    return $sent;
}
add_action(OPTELYA_REGISTRATION_REMINDER_HOOK, static function (): void {
    optelya_remind_registrations();
});

/**
 * WP-Cron, run by the visits — or by the server's cron when DISABLE_WP_CRON
 * (readme/contact.md).
 */
function optelya_schedule_registration_tasks(): void
{
    foreach ([OPTELYA_REGISTRATION_PURGE_HOOK => 'daily', OPTELYA_REGISTRATION_REMINDER_HOOK => 'hourly'] as $hook => $recurrence) {
        if (! wp_next_scheduled($hook)) {
            wp_schedule_event(time(), $recurrence, $hook);
        }
    }
}
add_action('init', 'optelya_schedule_registration_tasks');

/**
 * Tools → Export / Erase personal data find the registrations by e-mail.
 *
 * @param array<string, array<string, mixed>> $handlers
 * @return array<string, array<string, mixed>>
 */
function optelya_registration_privacy_exporters(array $handlers): array
{
    $handlers['optelya-registrations'] = ['exporter_friendly_name' => __('Inscriptions aux événements', 'optelya'), 'callback' => 'optelya_export_registrations'];

    return $handlers;
}
add_filter('wp_privacy_personal_data_exporters', 'optelya_registration_privacy_exporters');

/**
 * @param array<string, array<string, mixed>> $handlers
 * @return array<string, array<string, mixed>>
 */
function optelya_registration_privacy_erasers(array $handlers): array
{
    $handlers['optelya-registrations'] = ['eraser_friendly_name' => __('Inscriptions aux événements', 'optelya'), 'callback' => 'optelya_erase_registrations'];

    return $handlers;
}
add_filter('wp_privacy_personal_data_erasers', 'optelya_registration_privacy_erasers');

/**
 * @return array{data: list<array<string, mixed>>, done: bool}
 */
function optelya_export_registrations(string $email): array
{
    $data = [];

    foreach (optelya_registrations_of($email) as $post) {
        $fields = [
            ['name' => __('Événement', 'optelya'), 'value' => get_the_title($post->post_parent)],
            ['name' => __('Demandée le', 'optelya'), 'value' => get_the_date('d/m/Y', $post)],
            ['name' => OptelyaContactField::Name->label(), 'value' => $post->post_title],
        ];

        foreach (OptelyaRegistration::storedFields() as $field) {
            $fields[] = ['name' => $field->label(), 'value' => (string) get_post_meta($post->ID, OptelyaRegistration::meta($field->value), true)];
        }

        $fields[] = ['name' => __('Recontact accepté', 'optelya'), 'value' => get_post_meta($post->ID, OptelyaRegistration::meta('consent'), true) === '1' ? __('Oui', 'optelya') : __('Non', 'optelya')];

        $data[] = ['group_id' => 'optelya-registrations', 'group_label' => __('Inscriptions aux événements', 'optelya'), 'item_id' => 'registration-' . $post->ID, 'data' => $fields];
    }

    return ['data' => $data, 'done' => true];
}

/**
 * @return array{items_removed: int, items_retained: bool, messages: list<string>, done: bool}
 */
function optelya_erase_registrations(string $email): array
{
    $removed = 0;

    foreach (optelya_registrations_of($email) as $post) {
        $removed += wp_delete_post($post->ID, true) ? 1 : 0;
    }

    return ['items_removed' => $removed, 'items_retained' => false, 'messages' => [], 'done' => true];
}

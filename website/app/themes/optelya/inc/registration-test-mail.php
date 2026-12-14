<?php

/**
 * A test of each registration e-mail, from Événements → Réglages, tab
 * « E-mails », to the address of one's choice: the saved texts and footer,
 * through the same sending as the real ones (optelya_send_registration_mail()).
 * Editor and administrator only, like the registrations: the contributor
 * reaches the settings, not a way to send e-mails anywhere.
 *
 * The fields sit in the tab but belong to a form of their own, printed after
 * the ACF one (attribute `form`): a test neither validates nor saves the
 * settings.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_TEST_MAIL_ACTION = 'optelya_event_test_mail';
const OPTELYA_TEST_MAIL_FORM = 'optelya-test-mail';
/** Back on the settings: sent, failed or invalid. */
const OPTELYA_TEST_MAIL_QUERY = 'optelya_test_mail';
/** The message field of acf-json/group_optelya_event_settings.json that holds the fields. */
const OPTELYA_TEST_MAIL_FIELD = 'field_optelya_event_settings_test_mail';

function optelya_is_event_settings_screen(): bool
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;

    return $screen !== null && str_ends_with($screen->id, OPTELYA_EVENT_SETTINGS_PAGE);
}

/**
 * What fills the « {…} » of a test: the latest event written in the admin,
 * else an example. The person is the one who sends the test.
 *
 * @return array<string, string>
 */
function optelya_test_mail_values(): array
{
    $ids = get_posts(['post_type' => OptelyaPostType::Event->value, 'post_status' => ['publish', 'future', 'draft', 'pending', 'private'], 'numberposts' => 1, 'fields' => 'ids']);
    $event = $ids !== [] ? optelya_event((int) $ids[0]) : null;
    $user = wp_get_current_user();

    return [
        'participant' => $user->display_name,
        'événement' => $event !== null ? wp_specialchars_decode((string) $event['title'], ENT_QUOTES) : __('Événement d’exemple', 'optelya'),
        'date' => $event !== null && $event['days'] !== [] ? optelya_registration_date($event) : __('jeudi 14 janvier 2027, 10 h – 11 h 30', 'optelya'),
        'accès' => $event !== null ? optelya_event_access($event) : __('Lien de connexion ou adresse précise', 'optelya'),
        // No registration behind a test: the link leads to the event, never to a cancel form.
        'annulation' => $event !== null ? (string) $event['url'] : home_url('/'),
    ];
}

/**
 * @return 'sent'|'failed'|'invalid'
 */
function optelya_send_test_mail(?OptelyaRegistrationMail $mail, string $to): string
{
    if ($mail === null || is_email($to) === false) {
        return 'invalid';
    }

    $values = optelya_test_mail_values();
    $sent = optelya_send_registration_mail($mail, $to, $values, $to, __('[Test] ', 'optelya'));

    return $sent ? 'sent' : 'failed';
}

function optelya_handle_test_mail(): void
{
    if (! current_user_can(OptelyaRole::CONTACT_CAPABILITY)) {
        wp_die(esc_html__('Désolé, vous n’avez pas l’autorisation d’envoyer un e-mail de test.', 'optelya'), '', ['response' => 403]);
    }

    check_admin_referer(OPTELYA_TEST_MAIL_ACTION);
    $mail = OptelyaRegistrationMail::tryFrom(sanitize_key(wp_unslash((string) ($_POST['mail'] ?? ''))));
    $to = sanitize_email(wp_unslash((string) ($_POST['to'] ?? '')));
    // The address of the menu (under Événements): admin.php?page=… refuses the editor.
    $back = admin_url('edit.php?post_type=' . OptelyaPostType::Event->value . '&page=' . OPTELYA_EVENT_SETTINGS_PAGE);

    wp_safe_redirect(add_query_arg(OPTELYA_TEST_MAIL_QUERY, optelya_send_test_mail($mail, $to), $back));
    exit;
}
add_action('admin_post_' . OPTELYA_TEST_MAIL_ACTION, 'optelya_handle_test_mail');

/**
 * The explanation, in the tab « E-mails »; the whole field hidden from whoever
 * may not send.
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>|false
 */
function optelya_test_mail_field(array $field): array|false
{
    if (! current_user_can(OptelyaRole::CONTACT_CAPABILITY)) {
        return false;
    }

    $field['message'] = esc_html__('Envoie l’e-mail choisi tel qu’il est enregistré, pied compris, objet précédé de « [Test] ». Les repères sont remplis avec le dernier événement créé (ou un exemple) et votre nom. Enregistrez d’abord vos modifications.', 'optelya');

    return $field;
}
add_filter('acf/prepare_field/key=' . OPTELYA_TEST_MAIL_FIELD, 'optelya_test_mail_field');

/**
 * The controls, under the explanation. Printed here, not in the message: ACF
 * filters a message's HTML and drops <select> and <input>.
 */
function optelya_test_mail_controls(): void
{
    $form = OPTELYA_TEST_MAIL_FORM;
    ?>
    <p>
        <label for="optelya-test-mail-type"><?php esc_html_e('E-mail', 'optelya'); ?></label><br>
        <select id="optelya-test-mail-type" name="mail" form="<?php echo esc_attr($form); ?>">
            <?php foreach (OptelyaRegistrationMail::cases() as $mail) : ?>
                <option value="<?php echo esc_attr($mail->value); ?>"><?php echo esc_html($mail->label()); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="optelya-test-mail-to"><?php esc_html_e('Envoyer à', 'optelya'); ?></label><br>
        <input id="optelya-test-mail-to" class="regular-text" type="email" name="to" required value="<?php echo esc_attr(wp_get_current_user()->user_email); ?>" form="<?php echo esc_attr($form); ?>">
    </p>
    <p><button type="submit" class="button" form="<?php echo esc_attr($form); ?>"><?php esc_html_e('Envoyer le test', 'optelya'); ?></button></p>
    <?php
}
add_action('acf/render_field/key=' . OPTELYA_TEST_MAIL_FIELD, 'optelya_test_mail_controls');

/** The form the fields belong to, outside the ACF one (forms cannot nest). */
function optelya_test_mail_form(): void
{
    if (! optelya_is_event_settings_screen() || ! current_user_can(OptelyaRole::CONTACT_CAPABILITY)) {
        return;
    }

    printf('<form id="%s" method="post" action="%s" hidden>', esc_attr(OPTELYA_TEST_MAIL_FORM), esc_url(admin_url('admin-post.php')));
    printf('<input type="hidden" name="action" value="%s">', esc_attr(OPTELYA_TEST_MAIL_ACTION));
    wp_nonce_field(OPTELYA_TEST_MAIL_ACTION);
    echo '</form>';
}
add_action('admin_footer', 'optelya_test_mail_form');

function optelya_test_mail_notice(): void
{
    $result = sanitize_key(wp_unslash((string) ($_GET[OPTELYA_TEST_MAIL_QUERY] ?? '')));

    if ($result === '' || ! optelya_is_event_settings_screen()) {
        return;
    }

    [$class, $message] = match ($result) {
        'sent' => ['success', __('E-mail de test envoyé.', 'optelya')],
        'invalid' => ['error', __('E-mail de test non envoyé : choisissez un e-mail et une adresse valide.', 'optelya')],
        default => ['error', __('E-mail de test non envoyé : son texte est vide, ou le serveur d’envoi a refusé.', 'optelya')],
    };
    printf('<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr($class), esc_html($message));
}
add_action('admin_notices', 'optelya_test_mail_notice');

/**
 * @param list<string> $args
 * @return list<string>
 */
function optelya_test_mail_removable_arg(array $args): array
{
    return [...$args, OPTELYA_TEST_MAIL_QUERY];
}
add_filter('removable_query_args', 'optelya_test_mail_removable_arg');

<?php

/**
 * Contact form: handling, e-mail, anti-robot guards and the Contact menu.
 *
 * The request leaves by e-mail; the site keeps monthly counters, and who wrote
 * from which page for three months (inc/personal-data.php). See
 * readme/contact.md.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_CONTACT_STATS_OPTION = 'optelya_contact_stats';
const OPTELYA_CONTACT_QUERY = 'contact';
/** Field of acf-json/group_optelya_contact_settings.json (Contact → Configuration). */
const OPTELYA_CONTACT_RECIPIENT_FIELD = 'contact_recipient';

function optelya_contact_secret(): string
{
    return wp_salt('nonce');
}

function optelya_contact_token(): string
{
    return OptelyaContactForm::token(time(), optelya_contact_secret());
}

/**
 * Set in Contact → Configuration, by administrators and editors (decision of
 * 09/11/2026), never displayed on the site. Empty or invalid: the admin e-mail.
 */
function optelya_contact_recipient(): string
{
    $recipient = optelya_text(optelya_field(OPTELYA_CONTACT_RECIPIENT_FIELD, 'option'));

    return is_email($recipient) ? $recipient : (string) get_option('admin_email');
}

/**
 * Outcome of the current request (a POST, or the redirect after one), and
 * what the visitor typed when it must be shown again.
 *
 * @param array{outcome: OptelyaContactOutcome, values: array<string, string>, invalid: list<OptelyaContactField>}|null $set
 *
 * @return array{outcome: ?OptelyaContactOutcome, values: array<string, string>, invalid: list<OptelyaContactField>}
 */
function optelya_contact_state(?array $set = null): array
{
    static $state = null;

    if ($set !== null) {
        $state = $set;
    }

    if ($state !== null) {
        return $state;
    }

    $redirected = $_GET[OPTELYA_CONTACT_QUERY] ?? '';
    $outcome = is_string($redirected) ? OptelyaContactOutcome::tryFrom($redirected) : null;

    // Only a success travels in the URL: anything else is rendered on the POST.
    return ['outcome' => $outcome?->isSuccess() ? $outcome : null, 'values' => [], 'invalid' => []];
}

function optelya_contact_record(OptelyaContactOutcome $outcome): void
{
    $stats = get_option(OPTELYA_CONTACT_STATS_OPTION, []);
    $stats = OptelyaContactForm::record(is_array($stats) ? $stats : [], $outcome, wp_date('Y-m'));

    update_option(OPTELYA_CONTACT_STATS_OPTION, $stats, false);
}

/**
 * Attempts per visitor and hour. The address is hashed with the site's salt
 * and forgotten after the hour. REMOTE_ADDR only: X-Forwarded-For is typed by
 * the client.
 */
function optelya_contact_is_rate_limited(): bool
{
    $address = $_SERVER['REMOTE_ADDR'] ?? '';
    $key = 'optelya_contact_' . substr(wp_hash(is_string($address) ? $address : ''), 0, 20);
    $attempts = (int) get_transient($key);

    if ($attempts >= OptelyaContactForm::MAX_PER_HOUR) {
        return true;
    }

    set_transient($key, $attempts + 1, HOUR_IN_SECONDS);

    return false;
}

/**
 * @param array<string, string> $values
 */
function optelya_contact_send(array $values): bool
{
    $lines = [];

    foreach (OptelyaForm::Contact->fields() as $field) {
        $lines[] = $field->label() . ' : ' . ($values[$field->value] !== '' ? $values[$field->value] : '—');
    }

    $page = optelya_form_page();
    $lines[] = __('Page', 'optelya') . ' : ' . ($page['title'] !== '' ? $page['title'] . ' — ' : '') . $page['url'];

    $subject = sprintf(
        /* translators: 1: site name, 2: company */
        __('[%1$s] Demande de contact — %2$s', 'optelya'),
        wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES),
        $values[OptelyaContactField::Company->value],
    );

    // The address is validated, and clean() strips line breaks: no header
    // can be injected through Reply-To.
    $headers = ['Reply-To: ' . $values[OptelyaContactField::Email->value]];

    if (! wp_mail(optelya_contact_recipient(), $subject, implode("\n", $lines), $headers)) {
        return false;
    }

    optelya_store_contact_request($values, $page);

    return true;
}

/**
 * The page that showed the form: its title, and its address.
 *
 * @return array{title: string, url: string}
 */
function optelya_form_page(): array
{
    $pageId = is_singular() ? (int) get_queried_object_id() : 0;

    return $pageId > 0
        ? ['title' => wp_specialchars_decode(get_the_title($pageId), ENT_QUOTES), 'url' => (string) get_permalink($pageId)]
        : ['title' => '', 'url' => home_url('/')];
}

/**
 * The guards both forms share, then $deliver: what the form does with a valid
 * submission.
 *
 * @param array{values: array<string, string>, invalid: list<OptelyaContactField>} $checked
 * @param callable(array<string, string>): OptelyaContactOutcome $deliver
 */
function optelya_contact_outcome(array $input, array $checked, callable $deliver): OptelyaContactOutcome
{
    if (($input[OptelyaContactForm::HONEYPOT] ?? '') !== '') {
        return OptelyaContactOutcome::Honeypot;
    }

    if (optelya_contact_is_rate_limited()) {
        return OptelyaContactOutcome::RateLimited;
    }

    $token = $input[OptelyaContactForm::TOKEN] ?? '';
    $refused = OptelyaContactForm::tokenOutcome(is_string($token) ? $token : '', time(), optelya_contact_secret());

    if ($refused !== null) {
        return $refused;
    }

    if ($checked['invalid'] !== []) {
        return OptelyaContactOutcome::Invalid;
    }

    return $deliver($checked['values']);
}

function optelya_form_is_posted(OptelyaForm $form): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST[OptelyaContactForm::ACTION_FIELD] ?? '') === $form->value;
}

/**
 * A success redirects (refreshing does not send twice): a contact request to
 * the page « Demande envoyée » (decision 16), a registration back to its
 * event with its message. A failure renders the page again with what was
 * typed.
 *
 * @param array{values: array<string, string>, invalid: list<OptelyaContactField>} $checked
 */
function optelya_form_finish(OptelyaForm $form, OptelyaContactOutcome $outcome, array $checked): void
{
    optelya_contact_record($outcome);

    if (! $outcome->isSuccess()) {
        optelya_contact_state(['outcome' => $outcome] + $checked);

        return;
    }

    $confirmation = $form === OptelyaForm::Contact ? optelya_confirmation_url() : '';

    if ($confirmation !== '') {
        wp_safe_redirect($confirmation, 303);
        exit;
    }

    $page = get_permalink();
    $target = add_query_arg(OPTELYA_CONTACT_QUERY, $form->success()->value, $page !== false ? $page : home_url('/'));
    wp_safe_redirect($target . '#' . OptelyaContactForm::STATUS_ANCHOR, 303);
    exit;
}

/**
 * Posted to the page that shows the form.
 */
function optelya_contact_handle(): void
{
    if (! optelya_form_is_posted(OptelyaForm::Contact)) {
        return;
    }

    $input = wp_unslash($_POST);
    $checked = OptelyaContactForm::validate($input);
    $deliver = static fn(array $values): OptelyaContactOutcome => optelya_contact_send($values) ? OptelyaContactOutcome::Sent : OptelyaContactOutcome::MailFailed;

    optelya_form_finish(OptelyaForm::Contact, optelya_contact_outcome($input, $checked, $deliver), $checked);
}
add_action('template_redirect', 'optelya_contact_handle');

/**
 * The page title says how the submission went: it is the first thing a screen
 * reader announces when the page comes back.
 */
function optelya_contact_document_title(array $parts): array
{
    $outcome = optelya_contact_state()['outcome'];

    if ($outcome !== null) {
        $parts['title'] = sprintf(
            $outcome->isSuccess()
                /* translators: %s: page title */
                ? __('Demande envoyée : %s', 'optelya')
                /* translators: %s: page title */
                : __('Erreur : %s', 'optelya'),
            (string) ($parts['title'] ?? ''),
        );
    }

    return $parts;
}
// After the home page title (inc/seo.php): the prefix goes in front of it.
add_filter('document_title_parts', 'optelya_contact_document_title', 20);

/**
 * The page reached after a submission must not be indexed on its own.
 */
function optelya_contact_robots(array $robots): array
{
    if (isset($_GET[OPTELYA_CONTACT_QUERY])) {
        $robots['noindex'] = true;
    }

    return $robots;
}
add_filter('wp_robots', 'optelya_contact_robots');

/**
 * Contact menu: the dashboard first (the parent's own page), then the
 * settings, added by ACF (optelya_contact_register_settings_page()).
 */
function optelya_contact_register_admin_page(): void
{
    $title = __('Formulaire de contact', 'optelya');

    add_menu_page($title, __('Contact', 'optelya'), OptelyaRole::CONTACT_CAPABILITY, OptelyaAdminScreen::CONTACT_PAGE, 'optelya_contact_render_admin_page', 'dashicons-email-alt', 26);
    add_submenu_page(OptelyaAdminScreen::CONTACT_PAGE, $title, __('Tableau de bord', 'optelya'), OptelyaRole::CONTACT_CAPABILITY, OptelyaAdminScreen::CONTACT_PAGE, 'optelya_contact_render_admin_page');
}
add_action('admin_menu', 'optelya_contact_register_admin_page');

function optelya_contact_register_settings_page(): void
{
    if (! function_exists('acf_add_options_sub_page')) {
        return;
    }

    acf_add_options_sub_page([
        'page_title' => __('Configuration du formulaire de contact', 'optelya'),
        'menu_title' => __('Configuration', 'optelya'),
        'menu_slug' => OptelyaAdminScreen::CONTACT_SETTINGS_PAGE,
        'parent_slug' => OptelyaAdminScreen::CONTACT_PAGE,
        'capability' => OptelyaRole::CONTACT_CAPABILITY,
        'redirect' => false,
        'update_button' => __('Enregistrer', 'optelya'),
        'updated_message' => __('Configuration enregistrée.', 'optelya'),
    ]);
}
add_action('acf/init', 'optelya_contact_register_settings_page');

function optelya_contact_render_admin_page(): void
{
    if (! current_user_can(OptelyaRole::CONTACT_CAPABILITY)) {
        return;
    }

    $stats = get_option(OPTELYA_CONTACT_STATS_OPTION, []);
    get_template_part('admin/contact-stats', null, [
        'stats' => is_array($stats) ? $stats : [],
        'recipient' => optelya_contact_recipient(),
    ]);
}

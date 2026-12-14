<?php

/**
 * Seeds the catalogue once per environment (own guard: a site seeded before
 * the catalogue existed gets it at the next deployment). Content in
 * inc/seed-catalog-data.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_CATALOG_SEEDED_OPTION = 'optelya_catalog_seeded';
const OPTELYA_CARD_TEXTS_SEEDED_OPTION = 'optelya_card_texts_seeded';
const OPTELYA_CATALOG_PAGES_SEEDED_OPTION = 'optelya_catalog_pages_seeded';
const OPTELYA_PAGE_HEADINGS_SEEDED_OPTION = 'optelya_page_headings_seeded';
const OPTELYA_EVENT_SETTINGS_SEEDED_OPTION = 'optelya_event_settings_seeded';
const OPTELYA_REGISTRATION_SETTINGS_SEEDED_OPTION = 'optelya_registration_settings_seeded';
const OPTELYA_REGISTRATION_MAILS_SEEDED_OPTION = 'optelya_registration_mails_seeded';
const OPTELYA_VENDOR_READERS_SEEDED_OPTION = 'optelya_vendor_readers_seeded';
const OPTELYA_SYSTEM_PAGES_SEEDED_OPTION = 'optelya_system_pages_seeded';
const OPTELYA_EVENT_TEXTS_SEEDED_OPTION = 'optelya_event_texts_seeded';
const OPTELYA_EVENT_RECIPIENTS_SEEDED_OPTION = 'optelya_event_recipients_seeded';

/** Settings of the vendor page until 2.2.0, now shared with the solution page. */
const OPTELYA_MOVED_SETTINGS = [
    'vendor_proofs' => OptelyaPageText::ProofsHeading,
    'vendor_demo' => OptelyaPageText::DemoHeading,
];

function optelya_seed_catalog(): string
{
    if (get_option(OPTELYA_CATALOG_SEEDED_OPTION)) {
        return 'Catalogue déjà posé sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : catalogue non posé, il sera rejoué.';
    }

    $data = optelya_seed_catalog_data();
    $postIds = [];

    foreach ($data['issues'] as $issue) {
        $term = term_exists($issue['slug'], OptelyaTaxonomy::Issue->value) ?: wp_insert_term($issue['name'], OptelyaTaxonomy::Issue->value, ['slug' => $issue['slug']]);
        $postIds['issue'][$issue['slug']] = is_array($term) ? (int) $term['term_id'] : 0;
    }

    foreach ($data['vendors'] as $vendor) {
        $postIds['vendor'][$vendor['slug']] = $postId = optelya_seed_post(OptelyaPostType::Vendor, $vendor['slug'], $vendor['title']);
        update_field('tagline', $vendor['tagline'], $postId);
        update_field('since', $vendor['since'], $postId);
    }

    foreach ($data['industries'] as $industry) {
        $postIds['industry'][$industry['slug']] = $postId = optelya_seed_post(OptelyaPostType::Industry, $industry['slug'], $industry['title']);
        update_field('summary', $industry['summary'], $postId);
    }

    // Solutions first, empty: the studies point to them.
    foreach ($data['solutions'] as $solution) {
        $postIds['solution'][$solution['slug']] = optelya_seed_post(OptelyaPostType::Solution, $solution['slug'], $solution['title']);
    }

    foreach ($data['studies'] as $study) {
        $postIds['study'][$study['slug']] = $postId = optelya_seed_post(OptelyaPostType::Study, $study['slug'], $study['title']);
        update_field('summary', $study['summary'], $postId);
        update_field('figure', $study['figure'], $postId);
        update_field('result', $study['result'], $postId);
        update_field('client', $study['client'], $postId);
        update_field('source', 'étude Noesis Solutions', $postId);
        update_field('solutions', array_map(static fn(string $slug): int => $postIds['solution'][$slug], $study['solutions']), $postId);
        update_field('industry', $study['industry'] !== '' ? $postIds['industry'][$study['industry']] : '', $postId);
    }

    foreach ($data['solutions'] as $solution) {
        $postId = $postIds['solution'][$solution['slug']];
        wp_set_object_terms($postId, [$postIds['issue'][$solution['issue']]], OptelyaTaxonomy::Issue->value);
        update_field('vendor', $postIds['vendor'][$solution['vendor']], $postId);
        update_field('promise', $solution['promise'], $postId);
        update_field('card_text', $solution['card_text'], $postId);
        optelya_seed_write('benefits', $solution['benefits'], $postId);
        update_field('proofs', array_map(static fn(string $slug): int => $postIds['study'][$slug], $solution['proofs']), $postId);
        optelya_seed_write('applications', $solution['applications'], $postId);
        optelya_seed_write('applications_source', $solution['applications_source'], $postId);
        optelya_seed_write('industries', array_map(static fn(string $slug): int => $postIds['industry'][$slug], $solution['industries']), $postId);
        optelya_seed_write('details', $solution['details'], $postId);
    }

    update_field(OptelyaPageText::ReadersTitle->value, $data['readers']['title'], 'option');
    // The panels go to each vendor's page once its blocks exist: optelya_seed_vendor_readers().

    update_option(OPTELYA_CATALOG_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf(
        'Catalogue posé : %d éditeurs, %d enjeux, %d industries, %d solutions, %d études.',
        count($data['vendors']),
        count($data['issues']),
        count($data['industries']),
        count($data['solutions']),
        count($data['studies']),
    );
}

/**
 * The card phrase arrived after the catalogue (2.0.0): a site seeded before
 * gets it once, only where it is still empty — a phrase written in the admin
 * is never overruled.
 */
function optelya_seed_card_texts(): string
{
    if (get_option(OPTELYA_CARD_TEXTS_SEEDED_OPTION)) {
        return 'Phrases de carte déjà posées sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : phrases de carte non posées, elles seront rejouées.';
    }

    $filled = 0;

    foreach (optelya_seed_catalog_data()['solutions'] as $solution) {
        $existing = get_page_by_path($solution['slug'], OBJECT, OptelyaPostType::Solution->value);

        if ($existing instanceof WP_Post && optelya_text(optelya_field('card_text', $existing->ID)) === '') {
            update_field('card_text', $solution['card_text'], $existing->ID);
            $filled++;
        }
    }

    update_option(OPTELYA_CARD_TEXTS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Phrases de carte posées : %d solution(s).', $filled);
}

/**
 * The lists and the industry and vendor pages arrived after the catalogue
 * (2.1.0): their texts are seeded once, only into empty fields — nothing
 * written in the admin is overruled. Content in inc/seed-catalog-pages-data.php.
 */
function optelya_seed_catalog_pages(): string
{
    if (get_option(OPTELYA_CATALOG_PAGES_SEEDED_OPTION)) {
        return 'Textes des listes et des fiches déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : textes des listes et des fiches non posés, ils seront rejoués.';
    }

    $data = optelya_seed_resolve_home(optelya_seed_catalog_pages_data(), home_url('/'));
    $filled = optelya_seed_fill_options($data['options']);
    $fill = static function (string $selector, mixed $value, int|string $target) use (&$filled): void {
        $filled += (int) optelya_seed_fill($selector, $value, $target);
    };
    $postIdOf = static fn(OptelyaPostType $type, string $slug): int => (($post = get_page_by_path($slug, OBJECT, $type->value)) instanceof WP_Post) ? $post->ID : 0;
    $postIdsOf = static fn(OptelyaPostType $type, array $slugs): array => array_values(array_filter(array_map(static fn(string $slug): int => $postIdOf($type, $slug), $slugs)));

    $order = 0;

    foreach ($data['issues'] as $slug => $description) {
        $term = get_term_by('slug', $slug, OptelyaTaxonomy::Issue->value);
        $order++;

        if (! $term instanceof WP_Term) {
            continue;
        }

        if (trim($term->description) === '') {
            wp_update_term($term->term_id, OptelyaTaxonomy::Issue->value, ['description' => $description]);
            $filled++;
        }

        $fill('order', $order, 'term_' . $term->term_id);
    }

    foreach ($data['vendors'] as $slug => $fields) {
        $vendorId = $postIdOf(OptelyaPostType::Vendor, $slug);

        foreach ($vendorId > 0 ? $fields : [] as $selector => $value) {
            $fill($selector, $value, $vendorId);
        }
    }

    foreach ($data['industries'] as $slug => $fields) {
        $industryId = $postIdOf(OptelyaPostType::Industry, $slug);

        if ($industryId <= 0) {
            continue;
        }

        $fields['card_proof'] = $postIdOf(OptelyaPostType::Study, (string) ($fields['card_proof'] ?? ''));
        $fields['near_studies'] = $postIdsOf(OptelyaPostType::Study, $fields['near_studies'] ?? []);
        $fields['answers'] = array_map(static fn(array $answer): array => [
            'solutions' => $postIdsOf(OptelyaPostType::Solution, $answer['solutions']),
            'proof' => $postIdOf(OptelyaPostType::Study, $answer['proof']),
        ] + $answer, $fields['answers'] ?? []);

        foreach ($fields as $selector => $value) {
            $fill($selector, $value, $industryId);
        }
    }

    update_option(OPTELYA_CATALOG_PAGES_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Textes des listes et des fiches posés : %d champ(s).', $filled);
}

/**
 * The section titles of the solution page arrived in the settings in 2.2.0:
 * the two the vendor page already had move to the shared settings (what was
 * written there is kept), then the empty ones get the words the page showed.
 */
/**
 * Texts of Événements → Réglages (3.2.0), from the mockups G11–G13. Only into
 * empty fields, once per environment.
 */
function optelya_seed_event_settings(): string
{
    if (get_option(OPTELYA_EVENT_SETTINGS_SEEDED_OPTION)) {
        return 'Réglages des événements déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : réglages des événements non posés, ils seront rejoués.';
    }

    $filled = optelya_seed_fill_options(optelya_seed_resolve_home(optelya_seed_event_settings_data(), home_url('/')));
    update_option(OPTELYA_EVENT_SETTINGS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Réglages des événements posés : %d réglage(s).', $filled);
}

/**
 * Texts of the registration on the site (3.4.0), on a site seeded before it
 * too; once per environment, never over what was typed.
 */
function optelya_seed_registration_settings(): string
{
    if (get_option(OPTELYA_REGISTRATION_SETTINGS_SEEDED_OPTION)) {
        return 'Textes de l’inscription aux événements déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : textes de l’inscription non posés, ils seront rejoués.';
    }

    $filled = optelya_seed_fill_options(optelya_seed_registration_settings_data());
    update_option(OPTELYA_REGISTRATION_SETTINGS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Textes de l’inscription aux événements posés : %d réglage(s).', $filled);
}

/**
 * Texts of the error and maintenance pages (3.6.0); once per environment,
 * never over what was typed. update_field() does not run ACF's save: the
 * copies of the 500 and maintenance pages are rewritten here.
 */
function optelya_seed_system_pages(): string
{
    if (get_option(OPTELYA_SYSTEM_PAGES_SEEDED_OPTION)) {
        return 'Textes des pages d’erreur déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : textes des pages d’erreur non posés, ils seront rejoués.';
    }

    $filled = optelya_seed_fill_options(optelya_seed_resolve_home(optelya_seed_system_pages_data(), home_url('/')));
    update_option(OPTELYA_SYSTEM_PAGES_SEEDED_OPTION, optelya_site_version(), false);
    optelya_write_system_pages();

    return sprintf('Textes des pages d’erreur posés : %d réglage(s).', $filled);
}

/**
 * 3.5.0: the e-mails, the page of the personal link, the step of the
 * reminder. A text still as 3.4.0 wrote it gets its new version; one edited
 * since is left. Then the settings still empty are filled.
 */
function optelya_seed_registration_mails(): string
{
    if (get_option(OPTELYA_REGISTRATION_MAILS_SEEDED_OPTION)) {
        return 'E-mails et annulation des inscriptions déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : e-mails des inscriptions non posés, ils seront rejoués.';
    }

    $data = optelya_seed_registration_settings_data();
    $updated = 0;

    acf_update_setting('autoload', true);

    foreach (optelya_seed_registration_texts_3_4() as $name => $old) {
        // Saved from the admin, a textarea's lines end with \r\n.
        if (optelya_seed_unix_lines(optelya_field($name, 'option')) === $old) {
            update_field($name, $data[$name], 'option');
            $updated++;
        }
    }

    acf_update_setting('autoload', false);

    $filled = optelya_seed_fill_options($data);
    update_option(OPTELYA_REGISTRATION_MAILS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('E-mails et annulation des inscriptions : %d réglage(s) posé(s), %d texte(s) de la 3.4.0 mis à jour.', $filled, $updated);
}

/**
 * 4.0.0: the texts of the event page leave Événements → Réglages for each
 * event. Every event gets what the settings said (the start texts where they
 * were empty), never over what it has; then the settings are deleted.
 */
function optelya_seed_event_texts(): string
{
    if (get_option(OPTELYA_EVENT_TEXTS_SEEDED_OPTION)) {
        return 'Textes des fiches événement déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : textes des fiches événement non posés, ils seront rejoués.';
    }

    global $wpdb;

    $shared = [];

    foreach (optelya_event_text_defaults() as $name => $default) {
        $setting = optelya_seed_former_option('options_' . $name, $default);
        $shared[$name] = optelya_seed_is_empty($setting) ? $default : $setting;
    }

    $eventIds = get_posts([
        'post_type' => OptelyaPostType::Event->value,
        'post_status' => ['publish', 'future', 'draft', 'pending', 'private'],
        'posts_per_page' => -1,
        'fields' => 'ids',
    ]);
    $filled = 0;

    foreach ($eventIds as $eventId) {
        foreach ($shared as $name => $value) {
            $filled += (int) optelya_seed_fill($name, $value, (int) $eventId);
        }
    }

    foreach (array_keys($shared) as $name) {
        foreach (['options_', '_options_'] as $prefix) {
            $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like($prefix . $name) . '%'));
        }
    }

    wp_cache_flush();
    update_option(OPTELYA_EVENT_TEXTS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Textes des fiches événement : %d champ(s) posé(s) sur %d événement(s), réglages communs retirés.', $filled, count($eventIds));
}

/**
 * 4.1.0: the address of an event's registrations is typed on the event; the
 * list of Contact → Configuration goes. An address chosen before but since
 * removed from the list was ignored: it is cleared, so that nothing starts
 * leaving for it.
 */
function optelya_seed_event_recipients(): string
{
    if (get_option(OPTELYA_EVENT_RECIPIENTS_SEEDED_OPTION)) {
        return 'Adresses des inscriptions déjà posées sur cet environnement.';
    }

    global $wpdb;

    $listed = array_column(optelya_seed_former_option('options_event_recipients', [['name' => '', 'email' => '']]), 'email');
    $cleared = 0;

    foreach (get_posts(['post_type' => OptelyaPostType::Event->value, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids']) as $eventId) {
        $chosen = (string) get_post_meta((int) $eventId, 'recipient', true);

        if ($chosen !== '' && ! in_array($chosen, $listed, true)) {
            update_post_meta((int) $eventId, 'recipient', '');
            $cleared++;
        }
    }

    foreach (['options_', '_options_'] as $prefix) {
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like($prefix . 'event_recipients') . '%'));
    }

    wp_cache_flush();
    update_option(OPTELYA_EVENT_RECIPIENTS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Adresses des inscriptions : liste de Contact → Configuration retirée, %d adresse(s) hors liste effacée(s).', $cleared);
}

/**
 * A setting whose field is gone from the settings, read from its options in
 * the shape of $like: ACF no longer knows its field. Rows, a group (title,
 * intro…) or a text.
 */
function optelya_seed_former_option(string $option, mixed $like): mixed
{
    if (! is_array($like)) {
        return (string) get_option($option, '');
    }

    // A link is stored whole, in one row.
    $stored = get_option($option, '');

    if (is_array($stored)) {
        return $stored;
    }

    if (array_is_list($like)) {
        $row = (array) ($like[0] ?? []);

        return array_map(
            static fn(int $index): array => optelya_seed_former_option("{$option}_{$index}", $row),
            range(0, max(-1, (int) get_option($option, 0) - 1)),
        );
    }

    $group = [];

    foreach ($like as $key => $value) {
        $group[$key] = optelya_seed_former_option("{$option}_{$key}", $value);
    }

    return $group;
}

function optelya_seed_unix_lines(mixed $value): mixed
{
    return match (true) {
        is_array($value) => array_map('optelya_seed_unix_lines', $value),
        is_string($value) => str_replace("\r\n", "\n", $value),
        default => $value,
    };
}

/**
 * Until 3.3.0 the « Ce qu'Optelya ajoute » panels were written once, in
 * Solutions → Réglages. Each vendor's page now has its own: the shared ones
 * are copied into every vendor's block still without panels, and into a
 * solution's only when it has no vendor to take them from — no page changes.
 * On a new site, the panels of the mockups. The shared copy is left in place,
 * unused.
 */
function optelya_seed_vendor_readers(): string
{
    if (get_option(OPTELYA_VENDOR_READERS_SEEDED_OPTION)) {
        return 'Panneaux « Ce qu’Optelya ajoute » des fiches déjà posés sur cet environnement.';
    }

    $part = function_exists('acf_get_field') ? acf_get_field(OPTELYA_READERS_PART_FIELD) : false;

    if (! is_array($part)) {
        return 'ACF absent : panneaux des fiches non posés, ils seront rejoués.';
    }

    // Same field name (readers) on the settings page as in the part: ACF reads the shared rows with it.
    $panels = acf_get_value('options', $part);

    if (optelya_seed_is_empty($panels)) {
        update_field(OPTELYA_READERS_PART_FIELD, optelya_seed_catalog_data()['readers']['panels'], 'options');
        $panels = acf_get_value('options', $part);
    }

    $filled = 0;

    foreach ([OptelyaPostType::Vendor, OptelyaPostType::Solution] as $type) {
        $sections = optelya_blocks_field($type);
        $panelsKey = $type->fieldKey('readers_panels') . '_' . OPTELYA_READERS_PART_FIELD;

        foreach ($sections !== null ? get_posts(['post_type' => $type->value, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids']) : [] as $postId) {
            $postId = (int) $postId;
            $vendorId = $type === OptelyaPostType::Solution ? (int) optelya_field('vendor', $postId) : 0;
            $rows = (array) acf_get_value($postId, $sections);

            foreach ($rows as $index => $row) {
                $empty = ($row['acf_fc_layout'] ?? '') === 'readers' && optelya_seed_is_empty($row[$panelsKey] ?? null);

                // A solution shows its vendor's panels: it gets its own only without them.
                if ($empty && ($type === OptelyaPostType::Vendor || optelya_readers([], $vendorId) === [])) {
                    $rows[$index][$panelsKey] = $panels;
                    acf_update_value($rows, $postId, $sections);
                    $filled++;
                    break;
                }
            }
        }
    }

    update_option(OPTELYA_VENDOR_READERS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Panneaux « Ce qu’Optelya ajoute » recopiés sur %d fiche(s).', $filled);
}

function optelya_seed_page_headings(): string
{
    if (get_option(OPTELYA_PAGE_HEADINGS_SEEDED_OPTION)) {
        return 'Titres des fiches déjà posés sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : titres des fiches non posés, ils seront rejoués.';
    }

    $filled = 0;

    foreach (OPTELYA_MOVED_SETTINGS as $oldName => $setting) {
        $written = ['title' => (string) get_option("options_{$oldName}_title"), 'intro' => (string) get_option("options_{$oldName}_intro")];
        $filled += optelya_seed_fill_options([$setting->value => $written]);

        foreach (['', '_title', '_intro'] as $part) {
            delete_option("options_{$oldName}{$part}");
            delete_option("_options_{$oldName}{$part}");
        }
    }

    $filled += optelya_seed_fill_options(optelya_seed_page_headings_data());
    update_option(OPTELYA_PAGE_HEADINGS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Titres des fiches posés : %d réglage(s).', $filled);
}

/**
 * Writes a value only into an empty field, and only a value with something in it.
 */
function optelya_seed_fill(string $selector, mixed $value, int|string $target): bool
{
    $blockField = optelya_seed_block_field($selector, $target);
    $current = $blockField !== null ? acf_get_value($target, $blockField) : optelya_field($selector, $target);

    if (! optelya_seed_is_empty($current) || optelya_seed_is_empty($value)) {
        return false;
    }

    optelya_seed_write($selector, $value, $target);

    return true;
}

/**
 * A field of a block, written as it was before 3.0.0 (flat on the content):
 * optelya_seed_blocks() then moves it into its block, like the content of a
 * site seeded earlier.
 */
function optelya_seed_write(string $selector, mixed $value, int|string $target): void
{
    $blockField = optelya_seed_block_field($selector, $target);

    if ($blockField !== null) {
        acf_update_value($value, $target, $blockField);

        return;
    }

    update_field($selector, $value, $target);
}

/**
 * The field of that name among the blocks of the content's type, or null.
 *
 * @return array<string, mixed>|null
 */
function optelya_seed_block_field(string $selector, int|string $target): ?array
{
    $type = is_int($target) ? OptelyaPostType::tryFrom((string) get_post_type($target)) : null;
    $field = $type !== null ? optelya_blocks_field($type) : null;

    foreach ($field !== null ? optelya_block_fields($field) : [] as $subField) {
        if ($subField['name'] === $selector) {
            return $subField;
        }
    }

    return null;
}

/**
 * Fields of a block, the automatic text (message) left out.
 *
 * @param array<string, mixed> $layout
 * @return list<array<string, mixed>>
 */
function optelya_layout_fields(array $layout): array
{
    return array_values(array_filter($layout['sub_fields'], static fn(array $subField): bool => $subField['name'] !== ''));
}

/**
 * Fields of every block of a type.
 *
 * @param array<string, mixed> $field
 * @return list<array<string, mixed>>
 */
function optelya_block_fields(array $field): array
{
    return array_merge(...array_map('optelya_layout_fields', $field['layouts']));
}

/**
 * Until 3.0.0 the fields of a page lay flat, in tabs. Each content gets its
 * blocks in the default order — its page looks the same — its fields moved
 * into them, then the flat copies are removed. A content whose blocks were
 * already saved is never touched: rerunning changes nothing.
 */
function optelya_seed_blocks(): string
{
    if (! function_exists('acf_get_value')) {
        return 'ACF absent : blocs des fiches non posés, ils seront rejoués.';
    }

    $moved = 0;

    foreach (optelya_block_types() as $type) {
        $field = optelya_blocks_field($type);
        $postIds = $field !== null ? get_posts(['post_type' => $type->value, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids']) : [];

        foreach ($postIds as $postId) {
            $postId = (int) $postId;

            if (metadata_exists('post', $postId, OPTELYA_BLOCKS_FIELD)) {
                continue;
            }

            acf_update_value(array_map(static fn(array $layout): array => array_reduce(
                optelya_layout_fields($layout),
                static fn(array $row, array $subField): array => $row + [$subField['key'] => acf_get_value($postId, $subField)],
                ['acf_fc_layout' => $layout['name']],
            ), $field['layouts']), $postId, $field);

            foreach (optelya_block_fields($field) as $subField) {
                optelya_delete_flat_field($postId, $subField['name']);
            }

            $moved++;
        }
    }

    return sprintf('Blocs des fiches : %d fiche(s) passée(s) en blocs.', $moved);
}

/**
 * The flat copy of a field: its value, its rows (`name_0_title`) and the
 * references ACF keeps beside them (`_name`). Never `name_source`: only
 * numbered rows belong to the field.
 */
function optelya_delete_flat_field(int $postId, string $name): void
{
    $pattern = '/^_?' . preg_quote($name, '/') . '(_\d+_.+)?$/';

    foreach (array_keys((array) get_post_meta($postId)) as $metaKey) {
        if (preg_match($pattern, (string) $metaKey) === 1) {
            delete_post_meta($postId, (string) $metaKey);
        }
    }
}

/**
 * Settings of the catalogue, into empty fields only. Read on every page of
 * their list: autoloaded, as the settings screen saves them (inc/catalog.php).
 *
 * @param array<string, mixed> $options
 */
function optelya_seed_fill_options(array $options): int
{
    acf_update_setting('autoload', true);
    $filled = count(array_filter(array_map(static fn(string $selector, mixed $value): bool => optelya_seed_fill($selector, $value, 'option'), array_keys($options), $options)));
    acf_update_setting('autoload', false);

    return $filled;
}

/**
 * Nothing written: '', 0, null, false, or only empty values.
 */
function optelya_seed_is_empty(mixed $value): bool
{
    if (is_array($value)) {
        return array_filter($value, static fn(mixed $item): bool => ! optelya_seed_is_empty($item)) === [];
    }

    return $value === null || $value === false || $value === '' || $value === 0 || $value === '0';
}

/**
 * The seeded links to the site, written `{home}…`, made absolute.
 */
function optelya_seed_resolve_home(mixed $value, string $home): mixed
{
    if (is_array($value)) {
        return array_map(static fn(mixed $item): mixed => optelya_seed_resolve_home($item, $home), $value);
    }

    return is_string($value) ? str_replace('{home}', $home, $value) : $value;
}

/**
 * The published post of that type and slug, created when missing: a rerun
 * after a partial failure does not duplicate anything.
 */
function optelya_seed_post(OptelyaPostType $type, string $slug, string $title): int
{
    $existing = get_page_by_path($slug, OBJECT, $type->value);

    if ($existing instanceof WP_Post) {
        return $existing->ID;
    }

    return (int) wp_insert_post([
        'post_type' => $type->value,
        'post_status' => 'publish',
        'post_name' => $slug,
        'post_title' => $title,
    ]);
}

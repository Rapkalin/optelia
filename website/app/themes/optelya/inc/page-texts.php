<?php

/**
 * Texts written on each page since 5.0.0: the title of each block, the links
 * of the head and the contact block of solution, vendor and industry pages,
 * the contact block of an event. A new page arrives filled with the default
 * texts; the migration gave every page the texts shared until then, then
 * removed the shared ones. No page reads another's text.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

const OPTELYA_PAGE_TEXTS_SEEDED_OPTION = 'optelya_page_texts_seeded';
const OPTELYA_STUDIES_SEEDED_OPTION = 'optelya_studies_seeded';
const OPTELYA_HEADING_PART = 'group_optelya_part_heading';
const OPTELYA_CONTACT_PART = 'group_optelya_part_contact';

/**
 * Default text of each OptelyaPageText: the first content of the site.
 *
 * @return array<string, mixed>
 */
function optelya_page_text_defaults(): array
{
    return optelya_seed_page_headings_data()
        + optelya_seed_catalog_pages_data()['options']
        + optelya_seed_event_settings_data()
        + optelya_seed_study_texts_data()
        + [OptelyaPageText::ReadersTitle->value => optelya_seed_catalog_data()['readers']['title']];
}


/**
 * Value of a text on a new page, or on a page migrating from the shared
 * settings ($contact: intro, steps and notice of its contact block).
 *
 * @param array<string, mixed> $contact
 */
function optelya_page_text_value(OptelyaPageText $text, mixed $shared, array $contact): mixed
{
    $value = optelya_seed_is_empty($shared) ? (optelya_page_text_defaults()[$text->value] ?? '') : $shared;

    return $text->isContactTitle() ? ['title' => (string) $value] + $contact : $value;
}

/**
 * A value as ACF stores it: sub-fields by key, rows of repeaters too.
 *
 * @param list<array<string, mixed>> $fields
 * @param array<string, mixed>       $value
 * @return array<string, mixed>
 */
function optelya_raw_value(array $fields, array $value): array
{
    $raw = [];

    foreach ($fields as $field) {
        $item = $value[$field['name']] ?? '';
        $raw[$field['key']] = ($field['type'] === 'repeater')
            ? array_map(static fn(mixed $row): array => optelya_raw_value($field['sub_fields'], (array) $row), (array) $item)
            : $item;
    }

    return $raw;
}

/**
 * $current, its empty parts given those of $value: a text typed on a page is
 * never replaced.
 */
function optelya_fill_empty(mixed $current, mixed $value): mixed
{
    if (is_array($current) && is_array($value) && ! array_is_list($value) && ! optelya_seed_is_empty($current)) {
        foreach ($value as $key => $item) {
            $current[$key] = optelya_fill_empty($current[$key] ?? null, $item);
        }

        return $current;
    }

    return optelya_seed_is_empty($current) ? $value : $current;
}

/**
 * Raw value of a block field (a cloned part, or a text) from its value by
 * names.
 */
function optelya_block_raw(string $field, mixed $value): mixed
{
    $part = match ($field) {
        'heading' => OPTELYA_HEADING_PART,
        'contact' => OPTELYA_CONTACT_PART,
        default => '',
    };

    return $part === '' ? $value : optelya_raw_value(acf_get_fields($part), (array) $value);
}

/**
 * Key of a field of a block, found by its name in the block's definition.
 *
 * @param array<string, mixed>|null $sections
 */
function optelya_block_field_key(?array $sections, string $block, string $name): string
{
    foreach ($sections['layouts'] ?? [] as $layout) {
        foreach ($layout['name'] === $block ? $layout['sub_fields'] : [] as $field) {
            if ($field['name'] === $name) {
                return (string) $field['key'];
            }
        }
    }

    return '';
}

/**
 * Writes the texts of a page where it has none: in each block (`sections`
 * rows, by key) and on the page. $valueOf gives a target's value, from the
 * block's row when it has one.
 *
 * @param callable(array{block: string, field: string, text: OptelyaPageText}, array<string, mixed>): mixed $valueOf
 */
function optelya_fill_page_texts(int $postId, OptelyaPostType $type, callable $valueOf): int
{
    $sections = optelya_blocks_field($type);
    $rows = $sections !== null ? (array) acf_get_value($postId, $sections) : [];
    $filled = 0;

    foreach (OptelyaPageText::targets($type) as $target) {
        if ($target['block'] === '') {
            $current = optelya_field($target['field'], $postId);
            $value = optelya_fill_empty($current, $valueOf($target, []));

            if ($value !== $current) {
                update_field($type->fieldKey($target['field']), $value, $postId);
                $filled++;
            }

            continue;
        }

        $key = optelya_block_field_key($sections, $target['block'], $target['field']);

        foreach ($rows as $index => $row) {
            if (($row['acf_fc_layout'] ?? '') !== $target['block'] || $key === '') {
                continue;
            }

            $current = $row[$key] ?? null;
            $value = optelya_fill_empty($current, optelya_block_raw($target['field'], $valueOf($target, (array) $row)));

            if ($value !== $current) {
                $rows[$index][$key] = $value;
                $filled++;
            }
        }
    }

    if ($filled > 0 && $sections !== null) {
        acf_update_value($rows, $postId, $sections);
    }

    return $filled;
}

/**
 * A page without blocks gets every block of its type, in the default order,
 * and every text its default.
 *
 * @param array<string, mixed> $contact Intro, steps and notice of its contact block.
 */
function optelya_start_page(int $postId, OptelyaPostType $type, array $contact): void
{
    $sections = optelya_blocks_field($type);

    if ($sections !== null && ! metadata_exists('post', $postId, OPTELYA_BLOCKS_FIELD)) {
        acf_update_value(array_map(static fn(array $layout): array => ['acf_fc_layout' => $layout['name']], $sections['layouts'] ?? []), $postId, $sections);
    }

    optelya_fill_page_texts($postId, $type, static fn(array $target): mixed => optelya_page_text_value($target['text'], null, $contact));
}

/**
 * A new solution, vendor, industry or study page starts filled.
 */
function optelya_prefill_page_texts(int $postId, WP_Post $post, bool $update): void
{
    $type = OptelyaPostType::tryFrom($post->post_type);

    if (! $update && $type !== null && OptelyaPageText::targets($type) !== [] && function_exists('acf_get_value')) {
        optelya_start_page($postId, $type, optelya_seed_contact_texts());
    }
}
add_action('wp_insert_post', 'optelya_prefill_page_texts', 10, 3);

/**
 * Migration to 5.0.0, once per environment: every solution, vendor and
 * industry page gets the texts of the shared settings (else their default)
 * and the contact block of the homepage; an event, that contact block; a
 * solution without « Ce qu'Optelya ajoute » panels, its vendor's. Then the
 * shared texts are deleted.
 */
function optelya_seed_page_texts(): string
{
    if (get_option(OPTELYA_PAGE_TEXTS_SEEDED_OPTION)) {
        return 'Textes des fiches déjà posés sur cet environnement.';
    }

    if (! function_exists('acf_get_value')) {
        return 'ACF absent : textes des fiches non posés, ils seront rejoués.';
    }

    $homeContact = optelya_home_contact();
    $filled = 0;

    foreach ([OptelyaPostType::Solution, OptelyaPostType::Vendor, OptelyaPostType::Industry] as $type) {
        foreach (optelya_seed_post_ids($type) as $postId) {
            $filled += optelya_fill_page_texts($postId, $type, static function (array $target, array $row) use ($type, $homeContact, $postId): mixed {
                $default = optelya_page_text_defaults()[$target['text']->value] ?? '';
                $value = optelya_page_text_value($target['text'], optelya_seed_former_option('options_' . $target['text']->value, $default), $homeContact);
                // The vendor's tools had their own intro until 5.0.0, flat on a fresh seed.
                $toolsIntro = (string) ($row[$type->fieldKey('tools_intro')] ?? get_post_meta($postId, 'tools_intro', true));

                return $target['text'] === OptelyaPageText::VendorTools && $toolsIntro !== '' ? ['intro' => $toolsIntro] + (array) $value : $value;
            });
        }
    }

    foreach (optelya_seed_post_ids(OptelyaPostType::Event) as $eventId) {
        $current = optelya_field(OptelyaEventText::Contact->value, $eventId);
        $value = optelya_fill_empty($current, ['title' => optelya_event_text_defaults()[OptelyaEventText::Contact->value]['title']] + $homeContact);

        if ($value !== $current) {
            update_field(OptelyaEventText::Contact->value, $value, $eventId);
            $filled++;
        }
    }

    $filled += optelya_seed_own_readers();
    // The shared panels were only the source of the vendors' (optelya_seed_vendor_readers()).
    optelya_delete_former_options([...array_map(static fn(OptelyaPageText $text): string => $text->value, OptelyaPageText::fiches()), 'readers']);
    update_option(OPTELYA_PAGE_TEXTS_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Textes des fiches posés sur chaque fiche (%d champs), réglages partagés supprimés.', $filled);
}

/**
 * Migration to 5.2.0, once per environment: the studies written before their
 * page existed (template G6) get its blocks, its texts, the contact block of
 * the homepage and its labels.
 */
function optelya_seed_studies(): string
{
    if (get_option(OPTELYA_STUDIES_SEEDED_OPTION)) {
        return 'Pages des études déjà posées sur cet environnement.';
    }

    if (! function_exists('acf_get_value')) {
        return 'ACF absent : pages des études non posées, elles seront rejouées.';
    }

    $studyIds = optelya_seed_post_ids(OptelyaPostType::Study);
    $contact = optelya_home_contact();

    foreach ($studyIds as $studyId) {
        optelya_start_page($studyId, OptelyaPostType::Study, $contact);
        optelya_fill_labels($studyId);
    }

    update_option(OPTELYA_STUDIES_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Pages des études posées : %d.', count($studyIds));
}

/**
 * The contact block of the homepage, as fiches and events showed it until
 * 5.0.0.
 *
 * @return array{lead: string, steps: list<array{text: string}>, notice: string}
 */
function optelya_home_contact(): array
{
    $home = optelya_rows(optelya_field(OPTELYA_BLOCKS_FIELD, (int) get_option('page_on_front')));
    $texts = optelya_contact_of(optelya_block($home, 'contact') ?? [], '');

    return ['lead' => $texts['lead'], 'steps' => array_map(static fn(string $step): array => ['text' => $step], $texts['steps']), 'notice' => $texts['notice']];
}

/**
 * Every content of a type, whatever its status.
 *
 * @return list<int>
 */
function optelya_seed_post_ids(OptelyaPostType $type): array
{
    return array_map('intval', get_posts([
        'post_type' => $type->value,
        'post_status' => OptelyaPostType::ADMIN_STATUSES,
        'numberposts' => -1,
        'fields' => 'ids',
    ]));
}

/**
 * A solution without « Ce qu'Optelya ajoute » panels showed its vendor's
 * until 5.0.0: it gets a copy of them.
 */
function optelya_seed_own_readers(): int
{
    $solutions = optelya_blocks_field(OptelyaPostType::Solution);
    $vendors = optelya_blocks_field(OptelyaPostType::Vendor);

    if ($solutions === null || $vendors === null) {
        return 0;
    }

    $panelsKey = static fn(OptelyaPostType $type): string => $type->fieldKey('readers_panels') . '_' . OPTELYA_READERS_PART_FIELD;
    $readersOf = static function (array $rows, string $key): mixed {
        foreach ($rows as $row) {
            if (($row['acf_fc_layout'] ?? '') === 'readers') {
                return $row[$key] ?? null;
            }
        }

        return null;
    };
    $copied = 0;

    foreach (optelya_seed_post_ids(OptelyaPostType::Solution) as $solutionId) {
        $vendorId = (int) optelya_field('vendor', $solutionId);
        $vendorPanels = $vendorId > 0 ? $readersOf((array) acf_get_value($vendorId, $vendors), $panelsKey(OptelyaPostType::Vendor)) : null;
        $rows = (array) acf_get_value($solutionId, $solutions);

        foreach ($rows as $index => $row) {
            if (($row['acf_fc_layout'] ?? '') === 'readers' && optelya_seed_is_empty($row[$panelsKey(OptelyaPostType::Solution)] ?? null) && ! optelya_seed_is_empty($vendorPanels)) {
                $rows[$index][$panelsKey(OptelyaPostType::Solution)] = $vendorPanels;
                acf_update_value($rows, $solutionId, $solutions);
                $copied++;
                break;
            }
        }
    }

    return $copied;
}

/**
 * Deletes the rows of former settings: each name, its sub-fields (a heading's
 * title, a head's links, a band's rows) and ACF's references to them.
 *
 * @param list<string> $names
 */
function optelya_delete_former_options(array $names): int
{
    global $wpdb;

    if ($names === []) {
        return 0;
    }

    $pattern = '^_?options_(' . implode('|', array_map(static fn(string $name): string => preg_quote($name, '/'), $names)) . ')(_.+)?$';

    return (int) $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name REGEXP %s", $pattern));
}

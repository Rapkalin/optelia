<?php

/**
 * Since 5.0.0 every text of a page is written on it (inc/page-texts.php,
 * inc/list-pages.php). OptelyaPageText names where: a target without field
 * would read nothing, a text without default would arrive empty on a new page.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPostType.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPageText.php';
require_once OPTELYA_THEME_DIR . 'inc/seed-catalog-pages-data.php';
require_once OPTELYA_THEME_DIR . 'inc/seed-catalog-data.php';

/** @return array<string, mixed> */
function optelya_test_json(string $group): array
{
    return json_decode((string) file_get_contents(OPTELYA_THEME_DIR . "acf-json/group_optelya_{$group}.json"), true);
}

/**
 * Names of the fields of a block of a type, or of the type itself ($block '').
 *
 * @return list<string>
 */
function optelya_test_field_names(OptelyaPostType $type, string $block): array
{
    $fields = optelya_test_json($type->fieldPrefix())['fields'];

    if ($block === '') {
        return array_column($fields, 'name');
    }

    $sections = array_values(array_filter($fields, static fn(array $field): bool => $field['name'] === 'sections'))[0];
    $layout = array_values(array_filter($sections['layouts'], static fn(array $layout): bool => $layout['name'] === $block))[0] ?? ['sub_fields' => []];

    return array_column($layout['sub_fields'], 'name');
}

dataset('fiche types', [
    'solution' => [OptelyaPostType::Solution],
    'vendor' => [OptelyaPostType::Vendor],
    'industry' => [OptelyaPostType::Industry],
    'study' => [OptelyaPostType::Study],
]);

it('writes each text of a page in a field of its block or of the page', function (OptelyaPostType $type): void {
    $targets = OptelyaPageText::targets($type);

    expect($targets)->not->toBe([]);

    foreach ($targets as $target) {
        expect(optelya_test_field_names($type, $target['block']))->toContain($target['field']);
    }
})->with('fiche types');

it('gives every page its contact block and a title to each block that had a shared one', function (OptelyaPostType $type): void {
    $blocks = array_column(array_filter(OptelyaPageText::targets($type), static fn(array $target): bool => $target['field'] === 'contact'), 'block');

    expect($blocks)->toBe(['contact']);
})->with('fiche types');

it('puts every text either on the pages of a type or on the page of a list', function (): void {
    foreach (OptelyaPageText::cases() as $text) {
        expect(in_array($text, OptelyaPageText::fiches(), true) xor $text->list() !== null)->toBeTrue($text->value);
    }
});

it('writes each text of a list on its page, the contact title in its contact block', function (OptelyaPostType $type): void {
    $json = optelya_test_json('list_' . $type->fieldPrefix());
    $names = array_column($json['fields'], 'name');

    expect($json['location'])->toBe([[['param' => 'page_type', 'operator' => '==', 'value' => 'optelya_list_' . $type->value]]]);

    foreach (OptelyaPageText::ofList($type) as $text) {
        expect($names)->toContain($text->isContactTitle() ? 'contact' : $text->value);
    }
})->with([
    'solutions' => [OptelyaPostType::Solution],
    'industries' => [OptelyaPostType::Industry],
    'studies' => [OptelyaPostType::Study],
    'events' => [OptelyaPostType::Event],
]);

it('knows the lists that have a page, and the head of each', function (): void {
    expect(OptelyaPageText::lists())->toBe([OptelyaPostType::Solution, OptelyaPostType::Industry, OptelyaPostType::Study, OptelyaPostType::Event])
        ->and(OptelyaPageText::listHead(OptelyaPostType::Solution))->toBe(OptelyaPageText::SolutionsHead)
        ->and(OptelyaPageText::listHead(OptelyaPostType::Industry))->toBe(OptelyaPageText::IndustriesHead)
        ->and(OptelyaPageText::listHead(OptelyaPostType::Event))->toBe(OptelyaPageText::EventsHead)
        ->and(OptelyaPageText::listHead(OptelyaPostType::Study))->toBe(OptelyaPageText::StudiesHead)
        ->and(OptelyaPageText::listHead(OptelyaPostType::Vendor))->toBeNull();
});

it('starts every text of a new page with a default', function (): void {
    $defaults = optelya_seed_page_headings_data() + optelya_seed_catalog_pages_data()['options'] + optelya_seed_event_settings_data() + optelya_seed_study_texts_data()
        + [OptelyaPageText::ReadersTitle->value => optelya_seed_catalog_data()['readers']['title']];

    foreach (OptelyaPageText::cases() as $text) {
        expect($defaults)->toHaveKey($text->value);
    }
});

it('reads the title of a contact block with its intro, steps and notice', function (): void {
    $titles = array_filter(OptelyaPageText::cases(), static fn(OptelyaPageText $text): bool => $text->isContactTitle());

    expect(array_map(static fn(OptelyaPageText $text): string => $text->value, array_values($titles)))->toEqualCanonicalizing([
        'solution_contact_title', 'solutions_contact_title', 'vendor_contact_title', 'industries_contact_title', 'industry_contact_title', 'study_contact_title', 'studies_contact_title', 'events_contact_title',
    ])->and(array_keys(optelya_seed_contact_texts()))->toBe(['lead', 'steps', 'notice']);
});

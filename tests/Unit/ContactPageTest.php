<?php

/**
 * The contact pages (template G8): each has its address, its template and a
 * field group shown on it only, and starts with a text for every field.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaContactPage.php';
require_once OPTELYA_THEME_DIR . 'inc/seed-catalog-pages-data.php';

dataset('contact pages', array_map(static fn(OptelyaContactPage $page): array => [$page], OptelyaContactPage::cases()));

it('puts the confirmation under the contact page, each at its own address', function (): void {
    expect(OptelyaContactPage::Confirmation->parent())->toBe(OptelyaContactPage::Contact)
        ->and(OptelyaContactPage::Contact->parent())->toBeNull()
        ->and(OptelyaContactPage::Contact->slug())->toBe('contact')
        ->and(OptelyaContactPage::Confirmation->slug())->toBe('demande-envoyee');
});

it('has its template and its field group, shown on it only', function (OptelyaContactPage $page): void {
    $group = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_page_' . $page->value . '.json'), true);

    expect(file_exists(OPTELYA_THEME_DIR . $page->template()))->toBeTrue()
        ->and($group['location'])->toBe([[['param' => 'page_type', 'operator' => '==', 'value' => $page->rule()]]]);

    foreach (array_filter($group['fields'], static fn(array $field): bool => $field['name'] !== '') as $field) {
        expect($field['key'])->toBe($page->fieldKey($field['name']));
    }
})->with('contact pages');

it('starts each field of a contact page with a default', function (OptelyaContactPage $page): void {
    $group = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_page_' . $page->value . '.json'), true);
    $names = array_values(array_filter(array_column($group['fields'], 'name')));

    expect(array_keys(optelya_seed_contact_pages_data()[$page->value]))->toBe($names);
})->with('contact pages');

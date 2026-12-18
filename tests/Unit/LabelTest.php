<?php

/**
 * OptelyaLabel names the labels written on each page (accordion « Libellés »):
 * a label without field could not be written, a field without label would
 * show nothing.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaLabel.php';

/** @return list<string> */
function optelya_test_label_fields(string $page): array
{
    $json = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . "acf-json/group_optelya_{$page}.json"), true);
    $group = array_values(array_filter($json['fields'], static fn(array $field): bool => $field['name'] === 'labels'))[0] ?? ['sub_fields' => []];

    return array_column($group['sub_fields'], 'name');
}

it('gives each page exactly the labels it shows', function (string $page): void {
    $names = array_map(static fn(OptelyaLabel $label): string => $label->value, OptelyaLabel::of($page));

    expect($names)->not->toBe([])
        ->and(optelya_test_label_fields($page))->toBe($names);
})->with(['solution', 'vendor', 'industry', 'study', 'event', 'list_solution', 'list_industry', 'list_study', 'list_event']);

it('shows every label on some page, with a default', function (): void {
    foreach (OptelyaLabel::cases() as $label) {
        expect($label->pages())->not->toBe([])
            ->and($label->default())->not->toBe('')
            ->and($label->label())->not->toBe('');
    }
});

it('fills the tokens of a label', function (): void {
    expect(OptelyaLabel::fill(OptelyaLabel::StudiesMany->default(), ['n' => 31, 'nom' => 'Optimus']))->toBe('Voir les 31 études Optimus')
        ->and(OptelyaLabel::fill(OptelyaLabel::PlaceOne->default(), ['n' => 1]))->toBe('1 place restante')
        ->and(OptelyaLabel::fill('Sans repère', ['n' => 2]))->toBe('Sans repère');
});

it('starts a page with the default of each of its labels', function (): void {
    expect(OptelyaLabel::defaults('list_industry'))->toBe(['view' => 'Voir {nom}']);
});

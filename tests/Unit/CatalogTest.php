<?php

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaLabel.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaCatalog.php';

it('never shows « 0 étude » and agrees the label with the count', function (): void {
    expect(OptelyaCatalog::studiesLabel(0, 'Optimus'))->toBe('')
        ->and(OptelyaCatalog::studiesLabel(1, 'Optimus'))->toBe('Voir l’étude Optimus')
        ->and(OptelyaCatalog::studiesLabel(31, 'Optimus'))->toBe('Voir les 31 études Optimus');
});

it('offers no « see all » when the cards shown are all the studies', function (): void {
    expect(OptelyaCatalog::studiesLabel(1, 'Sigmetrix', 1))->toBe('')
        ->and(OptelyaCatalog::studiesLabel(3, 'Optimus', 3))->toBe('')
        ->and(OptelyaCatalog::studiesLabel(31, 'Optimus', 3))->toBe('Voir les 31 études Optimus');
});

it('keeps the header button on the page when the page has the section', function (): void {
    $url = 'https://optelya.test/#expert';

    expect(OptelyaCatalog::localAnchor($url, 'expert', true))->toBe('#expert')
        ->and(OptelyaCatalog::localAnchor($url, 'expert', false))->toBe($url)
        ->and(OptelyaCatalog::localAnchor('https://optelya.test/contact/', 'expert', true))->toBe('https://optelya.test/contact/');
});

it('puts the vendor seniority second in the first dark panel only', function (): void {
    $item = static fn(string $title): array => ['title' => $title, 'text' => ''];
    $panels = [
        ['reader' => 'Ingénieur', 'is_dark' => false, 'items' => [$item('A'), $item('B')]],
        ['reader' => 'Directeur', 'is_dark' => true, 'items' => [$item('C'), $item('D')]],
        ['reader' => 'Autre', 'is_dark' => true, 'items' => [$item('E')]],
    ];

    $result = OptelyaCatalog::readersWithVendor($panels, 'Depuis 1996.');

    expect(array_column($result[1]['items'], 'title'))->toBe(['C', 'Un éditeur établi', 'D'])
        ->and($result[1]['items'][1]['text'])->toBe('Depuis 1996.')
        ->and($result[0])->toBe($panels[0])
        ->and($result[2])->toBe($panels[2])
        ->and(OptelyaCatalog::readersWithVendor($panels, ''))->toBe($panels);
});

it('finds the vendors of the products a card names, in order and once', function (): void {
    $vendors = ['Optimus' => 'Noesis Solutions', 'id8' => 'Noesis Solutions', 'CETOL 6σ' => 'Sigmetrix', 'RecurDyn' => 'FunctionBay'];

    expect(OptelyaCatalog::vendorsNamedIn('CETOL 6σ + Optimus · id8', $vendors))->toBe(['Sigmetrix', 'Noesis Solutions'])
        ->and(OptelyaCatalog::vendorsNamedIn('RecurDyn', $vendors))->toBe(['FunctionBay'])
        ->and(OptelyaCatalog::vendorsNamedIn('Automobile & Mobilité', $vendors))->toBe([])
        ->and(OptelyaCatalog::vendorsNamedIn('', ['' => 'Personne']))->toBe([]);
});

it('links to all the solutions of a vendor only beyond the cards shown', function (): void {
    expect(OptelyaCatalog::solutionsLabel(2, 'Noesis Solutions', 2))->toBe('')
        ->and(OptelyaCatalog::solutionsLabel(3, 'Sigmetrix', 3))->toBe('')
        ->and(OptelyaCatalog::solutionsLabel(5, 'Sigmetrix', 3))->toBe('Voir les 5 solutions Sigmetrix');
});

it('puts the name of the page in a heading written for every page', function (): void {
    expect(OptelyaCatalog::withName('{nom} en situation', 'Sigmetrix'))->toBe('Sigmetrix en situation')
        ->and(OptelyaCatalog::withName('Après {nom}, les solutions {éditeur}', 'Optimus', 'Noesis Solutions'))->toBe('Après Optimus, les solutions Noesis Solutions')
        ->and(OptelyaCatalog::withName('Vos enjeux, nos réponses', 'Sigmetrix'))->toBe('Vos enjeux, nos réponses');
});

it('proves a product by its first figure, else by its number of studies from 3 on', function (): void {
    $figure = ['figure' => '−17 %', 'label' => 'de masse'];

    expect(OptelyaCatalog::proofLine([$figure, ['figure' => 'x', 'label' => 'y']], 9))->toBe($figure)
        ->and(OptelyaCatalog::proofLine([], 3))->toBe(['figure' => '3 études', 'label' => 'de cas publiées'])
        ->and(OptelyaCatalog::proofLine([], 2))->toBeNull()
        ->and(OptelyaCatalog::proofLine([], 0))->toBeNull();
});

it('offers to compare the tools of an issue only when one vendor makes them all', function (): void {
    expect(OptelyaCatalog::compareLabel(['Sigmetrix', 'Sigmetrix', 'Sigmetrix', 'Sigmetrix']))->toBe('Comparer les 4 outils Sigmetrix')
        ->and(OptelyaCatalog::compareLabel(['Sigmetrix']))->toBe('')
        ->and(OptelyaCatalog::compareLabel(['Sigmetrix', 'FunctionBay']))->toBe('')
        ->and(OptelyaCatalog::compareLabel(['', '']))->toBe('')
        ->and(OptelyaCatalog::compareLabel([]))->toBe('');
});

it('counts the solutions with the French plural', function (): void {
    expect(OptelyaCatalog::solutionsCount(1))->toBe('1 solution')
        ->and(OptelyaCatalog::solutionsCount(0))->toBe('0 solution')
        ->and(OptelyaCatalog::solutionsCount(8))->toBe('8 solutions');
});

it('orders the issues as chosen in the admin, then by name', function (): void {
    $issue = static fn(string $name, int $order): array => ['slug' => $name, 'name' => $name, 'order' => $order];

    expect(array_column(OptelyaCatalog::sortIssues([$issue('C', 2), $issue('B', 1), $issue('A', 2)]), 'name'))->toBe(['B', 'A', 'C']);
});

it('shows only the filled parts of the reader panels, every field being optional', function (): void {
    $panels = [
        ['reader' => 'Pour l’ingénieur', 'is_dark' => false, 'items' => [
            ['title' => 'Un choix guidé', 'text' => ''],
            ['title' => '', 'text' => ''],
            ['title' => '', 'text' => 'Sans titre'],
        ]],
        ['reader' => '', 'is_dark' => true, 'items' => [['title' => '', 'text' => '']]],
        ['reader' => '', 'is_dark' => false, 'items' => [['title' => 'Sans lecteur', 'text' => '']]],
    ];

    expect(OptelyaCatalog::filledPanels($panels))->toBe([
        ['reader' => 'Pour l’ingénieur', 'is_dark' => false, 'items' => [['title' => 'Un choix guidé', 'text' => ''], ['title' => '', 'text' => 'Sans titre']]],
        ['reader' => '', 'is_dark' => false, 'items' => [['title' => 'Sans lecteur', 'text' => '']]],
    ]);
});

it('suggests the studies of the same industry, then of the same solutions, never the study itself', function () {
    $study = static fn(int $id, int $industry, array $solutions): array => ['id' => $id, 'industry' => $industry, 'solutions' => $solutions];
    $studies = [1 => $study(1, 7, [10]), 2 => $study(2, 0, [10]), 3 => $study(3, 7, [20]), 4 => $study(4, 8, [30]), 5 => $study(5, 7, [10])];
    $ids = static fn(array $found): array => array_column($found, 'id');

    expect($ids(OptelyaCatalog::closestStudies($studies, 1, 7, [10], 3)))->toBe([3, 5, 2])
        ->and($ids(OptelyaCatalog::closestStudies($studies, 1, 7, [10], 2)))->toBe([3, 5])
        ->and($ids(OptelyaCatalog::closestStudies($studies, 4, 8, [30], 3)))->toBe([])
        ->and($ids(OptelyaCatalog::closestStudies($studies, 99, 0, [], 3)))->toBe([]);
});

/**
 * @return array<int, array{id: int, figure: string, industry: int, solutions: list<int>, issues: list<string>, search: string}>
 */
function optelya_test_studies(): array
{
    $study = static fn(int $id, string $figure, int $industry, array $solutions, array $issues, string $search): array => compact('id', 'figure', 'industry', 'solutions', 'issues', 'search');

    return [
        1 => $study(1, '', 7, [10], ['optimiser'], 'chassis de bus en acier'),
        2 => $study(2, '−8 %', 8, [10, 20], ['simuler'], 'structure offshore'),
        3 => $study(3, '+4 %', 7, [20], [], 'moteur electrique de vehicule'),
        4 => $study(4, '', 0, [30], ['optimiser'], 'moteur thermique'),
    ];
}

it('keeps the studies that pass every filter, figured ones first', function () {
    $ids = static fn(array $found): array => array_column($found, 'id');
    $studies = optelya_test_studies();

    expect($ids(OptelyaCatalog::matchingStudies($studies, 0, 0, '', '')))->toBe([2, 3, 1, 4])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 7, 0, '', '')))->toBe([3, 1])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 0, 10, '', '')))->toBe([2, 1])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 0, 0, 'optimiser', '')))->toBe([1, 4])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 0, 0, '', 'moteur')))->toBe([3, 4])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 0, 0, '', '  moteur   electrique ')))->toBe([3])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 7, 20, 'optimiser', '')))->toBe([])
        ->and($ids(OptelyaCatalog::matchingStudies($studies, 0, 0, '', 'cobot')))->toBe([]);
});

it('counts the studies citing each industry or solution, the most cited first', function () {
    expect(OptelyaCatalog::citations(optelya_test_studies(), 'industry'))->toBe([7 => 2, 8 => 1])
        ->and(OptelyaCatalog::citations(optelya_test_studies(), 'solutions'))->toBe([10 => 2, 20 => 2, 30 => 1])
        ->and(OptelyaCatalog::citations(optelya_test_studies(), 'issues'))->toBe(['optimiser' => 2, 'simuler' => 1])
        ->and(OptelyaCatalog::citations([['industry' => 8], ['industry' => 7], ['industry' => 7]], 'industry'))->toBe([7 => 2, 8 => 1]);
});

it('splits the studies 12 a page, one page at least', function () {
    expect(OptelyaCatalog::studyPages(0))->toBe(1)
        ->and(OptelyaCatalog::studyPages(12))->toBe(1)
        ->and(OptelyaCatalog::studyPages(13))->toBe(2)
        ->and(OptelyaCatalog::studyPages(39))->toBe(4);
});

it('tells a figure from a sentence typed in its place', function (): void {
    expect(OptelyaCatalog::isShortFigure('−25 à −35 %'))->toBeTrue()
        ->and(OptelyaCatalog::isShortFigure('7,5 λ → 3 λ'))->toBeTrue()
        ->and(OptelyaCatalog::isShortFigure('Réduction de 5 % de la consommation de carburant'))->toBeFalse();
});

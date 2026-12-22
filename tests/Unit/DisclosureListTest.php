<?php

/**
 * A technical detail opens only when it has a text to show.
 */

if (! function_exists('esc_html')) {
    function esc_html(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES);
    }
}

/**
 * @param list<array{title: string, text: string}> $items
 */
function disclosureListOutput(array $items): string
{
    ob_start();
    (static function (array $args): void {
        require OPTELYA_THEME_DIR . 'components/disclosure-list.php';
    })(['items' => $items]);

    return (string) ob_get_clean();
}

it('shows an item without text as a plain row', function (): void {
    expect(disclosureListOutput([['title' => 'Optimisation', 'text' => '']]))
        ->toContain('Optimisation')
        ->not->toContain('<details>')
        ->not->toContain('<summary')
        ->not->toContain('disclosure__title--toggle');
});

it('opens only the items with a text in a mixed list', function (): void {
    $html = disclosureListOutput([
        ['title' => 'Interfaces', 'text' => ''],
        ['title' => 'Robustesse', 'text' => 'Analyses de sensibilité.'],
    ]);

    expect(substr_count($html, '<li'))->toBe(2)
        ->and(substr_count($html, '<details>'))->toBe(1)
        ->and($html)->toMatch('/<summary[^>]*>Robustesse<\/summary>/')
        ->and($html)->toContain('Analyses de sensibilité.');
});

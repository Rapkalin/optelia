<?php

/**
 * The industries linked to a solution show whatever the block has above them:
 * they used to need applications, and vanished without a word otherwise.
 */

if (! function_exists('esc_attr')) {
    function esc_attr(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES);
    }
}

if (! function_exists('get_template_part')) {
    /**
     * @param array<string, mixed> $args
     */
    function get_template_part(string $slug, ?string $name = null, array $args = []): void
    {
        echo '[' . basename($slug) . ':' . count($args['links'] ?? $args['cards'] ?? []) . ']';
    }
}

foreach (['add_action', 'add_filter'] as $hook) {
    if (! function_exists($hook)) {
        eval("function {$hook}(string \$hook, callable \$callback, int \$priority = 10, int \$arguments = 1): void {}");
    }
}

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaSection.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaCatalog.php';
require_once OPTELYA_THEME_DIR . 'inc/acf.php';
require_once OPTELYA_THEME_DIR . 'inc/catalog.php';

/**
 * @param list<array<string, mixed>> $applications
 * @param list<array<string, mixed>> $industries
 */
function optelya_test_proofs_block(array $applications, array $industries): string
{
    ob_start();
    (static function (array $args): void {
        require OPTELYA_THEME_DIR . 'layouts/solution/proofs.php';
    })([
        'name' => 'Optimus',
        'proofs' => [],
        'applications' => $applications,
        'industries' => $industries,
        'proof_section' => OptelyaSection::Applications,
        'section_class' => static fn(): string => 'section',
        'block' => [],
    ]);

    return (string) ob_get_clean();
}

it('shows the linked industries without any study nor application', function (): void {
    expect(optelya_test_proofs_block([], [['label' => 'Automobile']]))->toContain('[sectors-band:1]')->not->toContain('card-grid');
});

it('shows the linked industries under the applications', function (): void {
    expect(optelya_test_proofs_block([['title' => 'Pompes']], [['label' => 'Automobile']]))->toContain('[card-grid:1]')->toContain('[sectors-band:1]');
});

it('shows nothing for an empty block', function (): void {
    expect(trim(optelya_test_proofs_block([], [])))->toBe('');
});

<?php

/**
 * The flexible page (template G7) offers every block of the other pages, each
 * once, grouped by category, and asks for the content a block shows.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPostType.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaFlexibleCategory.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaFlexibleBlock.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaCatalog.php';

/**
 * Layouts of each page made of blocks, by origin (`home` for the homepage).
 *
 * @return array<string, list<string>>
 */
function optelya_origin_layouts(): array
{
    $groups = ['home' => 'homepage', 'solution' => 'solution', 'vendor' => 'vendor', 'industry' => 'industry', 'study' => 'study', 'event' => 'event'];
    $layouts = [];

    foreach ($groups as $origin => $group) {
        $fields = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_' . $group . '.json'), true)['fields'];
        $sections = array_values(array_filter($fields, static fn(array $field): bool => $field['name'] === 'sections'))[0];
        $layouts[$origin] = array_values(array_column($sections['layouts'], 'name'));
    }

    return $layouts;
}

it('offers every block of every page, once, the homepage head excepted', function (): void {
    $offered = array_map(static fn(OptelyaFlexibleBlock $block): string => $block->layout(), OptelyaFlexibleBlock::cases());

    foreach (optelya_origin_layouts() as $origin => $layouts) {
        foreach (array_diff($layouts, ['hero']) as $layout) {
            expect(in_array($layout, $offered, true))->toBeTrue($origin . ' / ' . $layout . ' is not offered');
        }
    }

    // A block shown the same way everywhere (layouts/common) is offered once.
    expect(array_count_values(array_map(static fn(OptelyaFlexibleBlock $block): string => $block->value, OptelyaFlexibleBlock::cases())))->each->toBe(1);
});

it('takes each block from a page that has it, rendered by a template of that page or common', function (OptelyaFlexibleBlock $block): void {
    $origin = explode('__', $block->value)[0];
    $dir = $block->origin() === null ? '' : $block->origin()->fieldPrefix() . '/';

    expect(optelya_origin_layouts()[$origin])->toContain($block->layout())
        ->and(file_exists(OPTELYA_THEME_DIR . 'layouts/' . $dir . $block->layout() . '.php') || file_exists(OPTELYA_THEME_DIR . 'layouts/common/' . $block->layout() . '.php'))->toBeTrue()
        ->and($block->originFieldKey())->toBe('field_optelya_' . $origin . '_sections');
})->with(OptelyaFlexibleBlock::cases());

it('lists the blocks of a category together, in the order of the categories', function (): void {
    $categories = array_map(static fn(OptelyaFlexibleBlock $block): string => $block->category()->value, OptelyaFlexibleBlock::cases());
    $runs = array_values(array_filter($categories, static fn(string $category, int $i): bool => $i === 0 || $categories[$i - 1] !== $category, ARRAY_FILTER_USE_BOTH));

    expect($runs)->toBe(array_map(static fn(OptelyaFlexibleCategory $category): string => $category->value, OptelyaFlexibleCategory::cases()));
});

it('asks for a content exactly on the blocks whose template reads one', function (OptelyaFlexibleBlock $block): void {
    $dir = $block->origin() === null ? '' : $block->origin()->fieldPrefix() . '/';
    $path = OPTELYA_THEME_DIR . 'layouts/' . $dir . $block->layout() . '.php';
    $code = (string) file_get_contents(file_exists($path) ? $path : OPTELYA_THEME_DIR . 'layouts/common/' . $block->layout() . '.php');
    $pageData = ['post_id', 'figured', 'solutions', 'figure', 'pdf', 'industry_id', 'proofs', 'others', 'has_studies'];
    $reads = array_filter($pageData, static fn(string $key): bool => str_contains($code, "\$context['" . $key . "']"));

    expect($block->source() !== null)->toBe($reads !== []);
})->with(array_values(array_filter(OptelyaFlexibleBlock::cases(), static fn(OptelyaFlexibleBlock $block): bool => $block->origin() !== null)));

it('names a block after its category, and the content it needs', function (): void {
    expect(OptelyaFlexibleBlock::Proofs->label('Preuves'))->toBe('Preuves · Preuves (solution)')
        ->and(OptelyaFlexibleBlock::Text->label('Texte'))->toBe('Textes et médias · Texte')
        ->and(OptelyaFlexibleBlock::Answers->label('Vos enjeux, nos réponses'))->toBe('Arguments · Cartes titre et texte (comme les enjeux d’une industrie)');
});

it('shows its field group on flexible pages only, without the editor', function (): void {
    $group = json_decode((string) file_get_contents(OPTELYA_THEME_DIR . 'acf-json/group_optelya_page_flexible.json'), true);
    $sections = array_values(array_filter($group['fields'], static fn(array $field): bool => $field['name'] === 'sections'))[0];

    expect($group['location'])->toBe([[['param' => 'page_type', 'operator' => '==', 'value' => OptelyaFlexibleBlock::RULE]]])
        ->and($group['hide_on_screen'])->toContain('the_content')
        ->and($sections['key'])->toBe(OptelyaFlexibleBlock::FIELD_KEY)
        // Filled at load time from the other pages (optelya_flexible_layouts()).
        ->and($sections['layouts'])->toBe([]);
});

it('keeps a section anchor on its first block only', function (): void {
    $seen = ['expert'];
    $html = '<section id="etudes" class="section"></section><section class="section" id="etudes"></section><section id="expert"></section><div id="etudes"></div>';

    expect(OptelyaCatalog::firstAnchors($html, $seen))
        ->toBe('<section id="etudes" class="section"></section><section class="section"></section><section></section><div id="etudes"></div>')
        ->and($seen)->toBe(['expert', 'etudes']);
});

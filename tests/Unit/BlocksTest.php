<?php

/**
 * The blocks of each content type's page (inc/blocks.php): the layouts of its
 * flexible content field `sections`, each rendered by layouts/<type>/<name>.php
 * or layouts/common/<name>.php. A layout without template renders nothing,
 * silently; a template without layout is dead code.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPostType.php';

/**
 * @return array<string, mixed>
 */
function optelya_test_group(string $name): array
{
    return json_decode((string) file_get_contents(OPTELYA_THEME_DIR . "acf-json/group_optelya_{$name}.json"), true);
}

/**
 * @return array<string, mixed>
 */
function optelya_test_blocks_field(OptelyaPostType $type): array
{
    foreach (optelya_test_group($type->fieldPrefix())['fields'] as $field) {
        if ($field['key'] === $type->fieldKey('sections')) {
            return $field;
        }
    }

    return ['name' => '', 'type' => '', 'layouts' => []];
}

/**
 * @return list<string>
 */
function optelya_test_block_templates(string $dir): array
{
    return array_map(static fn(string $path): string => basename($path, '.php'), glob(OPTELYA_THEME_DIR . "layouts/{$dir}/*.php") ?: []);
}

dataset('block types', [
    'solution' => [OptelyaPostType::Solution],
    'vendor' => [OptelyaPostType::Vendor],
    'industry' => [OptelyaPostType::Industry],
    'event' => [OptelyaPostType::Event],
]);

dataset('catalogue types', [
    'solution' => [OptelyaPostType::Solution],
    'vendor' => [OptelyaPostType::Vendor],
    'industry' => [OptelyaPostType::Industry],
]);

it('gives each type a flexible content field named sections', function (OptelyaPostType $type) {
    $field = optelya_test_blocks_field($type);

    expect($field['name'])->toBe('sections')
        ->and($field['type'])->toBe('flexible_content')
        ->and($field['layouts'])->not->toBeEmpty();
})->with('block types');

it('gives every block a template, of its type or common', function (OptelyaPostType $type) {
    $templates = [...optelya_test_block_templates($type->fieldPrefix()), ...optelya_test_block_templates('common')];

    foreach (optelya_test_blocks_field($type)['layouts'] as $layout) {
        expect($templates)->toContain($layout['name']);
    }
})->with('block types');

it('has no template of a type without its block', function (OptelyaPostType $type) {
    $layouts = array_column(optelya_test_blocks_field($type)['layouts'], 'name');

    expect(array_values(array_diff(optelya_test_block_templates($type->fieldPrefix()), $layouts)))->toBe([]);
})->with('block types');

it('uses every common template in some type', function () {
    $layouts = array_merge(...array_map(
        static fn(OptelyaPostType $type): array => array_column(optelya_test_blocks_field($type)['layouts'], 'name'),
        [OptelyaPostType::Solution, OptelyaPostType::Vendor, OptelyaPostType::Industry],
    ));

    expect(array_values(array_diff(optelya_test_block_templates('common'), $layouts)))->toBe([]);
});

it('allows each block once, since some carry an anchor', function (OptelyaPostType $type) {
    foreach (optelya_test_blocks_field($type)['layouts'] as $layout) {
        expect($layout['max'])->toBe('1');
    }
})->with('catalogue types');

it('lets an event repeat its blocks, none carrying an anchor', function () {
    foreach (optelya_test_blocks_field(OptelyaPostType::Event)['layouts'] as $layout) {
        expect($layout['max'])->toBe('')
            ->and((string) file_get_contents(OPTELYA_THEME_DIR . "layouts/event/{$layout['name']}.php"))->not->toContain(' id=');
    }
});

it('keeps the page in one form, without tabs', function (OptelyaPostType $type) {
    expect(array_column(optelya_test_group($type->fieldPrefix())['fields'], 'type'))->not->toContain('tab');
})->with('block types');

it('offers the share box on every page made of blocks', function (OptelyaPostType $type) {
    expect(optelya_test_group('share')['location'])
        ->toContain([['param' => 'post_type', 'operator' => '==', 'value' => $type->value]]);
})->with('block types');

it('lets each vendor and solution page write its own « Ce qu’Optelya ajoute » panels', function (OptelyaPostType $type) {
    $readers = array_values(array_filter(optelya_test_blocks_field($type)['layouts'], static fn(array $layout): bool => $layout['name'] === 'readers'))[0];

    expect(array_merge(...array_column($readers['sub_fields'], 'clone')))->toContain('group_optelya_part_readers')
        ->and(array_column(optelya_test_group('part_readers')['fields'], 'name'))->toBe(['readers'])
        ->and(array_column(optelya_test_group('solution_settings')['fields'], 'name'))->not->toContain('readers');
})->with([
    'solution' => [OptelyaPostType::Solution],
    'vendor' => [OptelyaPostType::Vendor],
]);

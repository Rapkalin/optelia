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
    'study' => [OptelyaPostType::Study],
    'event' => [OptelyaPostType::Event],
]);

dataset('catalogue types', [
    'solution' => [OptelyaPostType::Solution],
    'vendor' => [OptelyaPostType::Vendor],
    'industry' => [OptelyaPostType::Industry],
    'study' => [OptelyaPostType::Study],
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
        ->and(file_exists(OPTELYA_THEME_DIR . 'acf-json/group_optelya_solution_settings.json'))->toBeFalse();
})->with([
    'solution' => [OptelyaPostType::Solution],
    'vendor' => [OptelyaPostType::Vendor],
]);

/**
 * @return array<string, mixed>
 */
function optelya_test_block_field(OptelyaPostType $type, string $layout, string $name): array
{
    $layouts = array_values(array_filter(optelya_test_blocks_field($type)['layouts'], static fn(array $candidate): bool => $candidate['name'] === $layout));
    $fields = array_values(array_filter($layouts[0]['sub_fields'] ?? [], static fn(array $field): bool => $field['name'] === $name));

    return $fields[0] ?? [];
}

it('lets a solution page show as many benefits as written, or none', function () {
    $benefits = optelya_test_block_field(OptelyaPostType::Solution, 'benefits', 'benefits');

    expect($benefits['type'])->toBe('repeater')
        ->and((int) $benefits['min'])->toBe(0)
        ->and((int) $benefits['max'])->toBe(0);
});

it('never limits the length of a text', function () {
    $limited = [];
    $texts = 0;
    $walk = static function (array $node) use (&$walk, &$limited, &$texts): void {
        if (isset($node['key']) && in_array($node['type'] ?? '', ['text', 'textarea'], true)) {
            $texts++;
            $limited = ($node['maxlength'] ?? '') === '' ? $limited : [...$limited, $node['key']];
        }

        array_map($walk, array_filter($node, 'is_array'));
    };

    foreach ((array) glob(OPTELYA_THEME_DIR . 'acf-json/*.json') as $file) {
        $walk(json_decode((string) file_get_contents((string) $file), true));
    }

    expect($texts)->toBeGreaterThan(0)
        ->and($limited)->toBe([]);
});

it('lets each sector page choose its other studies, as many as wanted', function () {
    $others = optelya_test_block_field(OptelyaPostType::Industry, 'studies', 'other_studies');

    expect($others['type'] ?? '')->toBe('relationship')
        ->and($others['post_type'])->toBe([OptelyaPostType::Study->value])
        ->and($others['return_format'])->toBe('id')
        ->and((int) $others['max'])->toBe(0);
});

it('names the products of a study « Solutions », as the menu does', function () {
    $fields = array_column(optelya_test_group('study')['fields'], 'label', 'name');

    expect($fields['solutions'])->toBe('Solutions')
        ->and($fields['industry'])->toBe('Industrie');
});

it('offers in every field linking contents those published or pending review, never drafts', function () {
    $linking = [];
    $walk = static function (array $fields) use (&$walk, &$linking): void {
        foreach ($fields as $field) {
            if (in_array($field['type'] ?? '', ['relationship', 'post_object'], true)) {
                $linking[$field['key']] = $field;
            }

            $walk($field['sub_fields'] ?? []);

            foreach ($field['layouts'] ?? [] as $layout) {
                $walk($layout['sub_fields'] ?? []);
            }
        }
    };

    foreach (glob(OPTELYA_THEME_DIR . 'acf-json/*.json') as $path) {
        $walk(json_decode((string) file_get_contents($path), true)['fields']);
    }

    expect($linking)->not->toBeEmpty();

    foreach ($linking as $key => $field) {
        expect(OptelyaPostType::areAll($field['post_type']))->toBeTrue($key)
            ->and($field['post_status'])->toBe(OptelyaPostType::LINKABLE_STATUSES, $key);
    }
});

it('links only contents of the site, and names the status of each', function () {
    expect(OptelyaPostType::areAll(['optelya_study', 'optelya_solution']))->toBeTrue()
        ->and(OptelyaPostType::areAll(['optelya_study', 'page']))->toBeFalse()
        ->and(OptelyaPostType::areAll([]))->toBeFalse()
        ->and(OptelyaPostType::statusLabel('publish'))->toBe('Publié')
        ->and(OptelyaPostType::statusLabel('pending'))->toBe('En attente de relecture');
});

it('requires an Optelya view on a study to be written and signed', function () {
    expect(optelya_test_block_field(OptelyaPostType::Study, 'insight', 'quote')['required'] ?? 0)->toBe(1)
        ->and(optelya_test_block_field(OptelyaPostType::Study, 'insight', 'author')['required'] ?? 0)->toBe(1);
});

<?php

/**
 * A linked content pending review shows in a preview, to whoever can edit it,
 * and nowhere else.
 */

foreach (['add_action', 'add_filter'] as $hook) {
    if (! function_exists($hook)) {
        eval("function {$hook}(string \$hook, callable \$callback, int \$priority = 10, int \$arguments = 1): void {}");
    }
}

function get_post_status(int $postId): string|false
{
    return [1 => 'publish', 2 => 'pending', 3 => 'draft', 4 => 'pending'][$postId] ?? false;
}

function did_action(string $hook): int
{
    return 1;
}

function is_preview(): bool
{
    return $GLOBALS['optelya_test_preview'];
}

function get_queried_object_id(): int
{
    return 10;
}

function is_post_type_archive(): bool
{
    return $GLOBALS['optelya_test_list'] ?? false;
}

function current_user_can(string $capability, int $postId = 0): bool
{
    if ($capability === 'edit_pages') {
        return $GLOBALS['optelya_test_editable'] !== [];
    }

    return in_array($postId, $GLOBALS['optelya_test_editable'], true);
}

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaPostType.php';
require_once OPTELYA_THEME_DIR . 'inc/catalog.php';

/**
 * @param list<int> $editable
 * @return list<int>
 */
function optelya_test_shown(bool $preview, array $editable): array
{
    $GLOBALS['optelya_test_preview'] = $preview;
    $GLOBALS['optelya_test_editable'] = $editable;

    return array_values(array_filter([1, 2, 3, 4, 5], 'optelya_is_shown'));
}

it('shows only the published contents outside a preview, even to an editor', function (): void {
    expect(optelya_test_shown(false, [10, 1, 2, 3, 4]))->toBe([1]);
});

it('shows a preview the contents pending review the user can edit, never drafts', function (): void {
    expect(optelya_test_shown(true, [10, 1, 2, 3]))->toBe([1, 2]);
});

it('ignores the preview parameter from whoever cannot edit the page', function (): void {
    expect(optelya_test_shown(true, []))->toBe([1])
        ->and(optelya_test_shown(true, [2, 4]))->toBe([1]);
});

it('shows a list its contents pending review only in its preview, by an editor', function (string $parameter, array $editable, array $shown): void {
    $GLOBALS['optelya_test_list'] = true;
    $_GET = $parameter === '' ? [] : [$parameter => '1'];

    expect(optelya_test_shown(false, $editable))->toBe($shown);
})->with([
    'from the event' => ['apercu', [2], [1, 2]],
    'WordPress button' => ['preview_id', [2], [1, 2]],
    'WordPress link' => ['preview', [2], [1, 2]],
    'no preview' => ['', [2], [1]],
    'visitor' => ['preview_id', [], [1]],
])->after(function (): void {
    $GLOBALS['optelya_test_list'] = false;
    $_GET = [];
});

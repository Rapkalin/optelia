<?php

/**
 * A text typed in the admin: a paragraph becomes a list only when each of its
 * lines starts with « - ».
 */

require_once OPTELYA_THEME_DIR . 'inc/acf.php';

it('reads a paragraph of dashes as a list', function (): void {
    expect(optelya_list_items("- Un\r\n- Deux – suite\n-  Trois"))->toBe(['Un', 'Deux – suite', 'Trois']);
});

it('leaves any other paragraph as text', function (string $paragraph): void {
    expect(optelya_list_items($paragraph))->toBe([]);
})->with(["Intro :\n- Un", '-8 % de masse', '– 8 % de masse', '']);

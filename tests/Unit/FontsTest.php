<?php

/**
 * A @font-face without unicode-range is fetched on every page, whatever the
 * text: the two IBM Plex Mono files both were (audit of 14/12/2026). Every
 * typeface goes through fonts.css, each block limited to its subset.
 */

it('limits every typeface to its subset', function (): void {
    $css = (string) file_get_contents(OPTELYA_THEME_DIR . 'assets/styles/fonts.css');
    $blocks = preg_split('/@font-face\s*\{/', $css) ?: [];
    array_shift($blocks);

    expect($blocks)->not->toBeEmpty();

    foreach ($blocks as $block) {
        expect($block)->toContain('unicode-range:');
    }
});

it('imports no stylesheet of a font package as is', function (): void {
    $script = (string) file_get_contents(OPTELYA_THEME_DIR . 'assets/scripts/app.js');

    expect($script)->not->toMatch("/import\s+'@fontsource/");
});

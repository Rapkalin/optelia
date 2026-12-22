<?php

/**
 * No function nor component of the theme is left without a use: PHPCS sees
 * the unused variables, not these.
 */

/**
 * The PHP of the theme and of the WordPress drop-ins, without its comments,
 * and the install script, which calls the theme through WP-CLI.
 */
function optelya_test_code(): string
{
    static $code = null;

    if ($code === null) {
        $files = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator(OPTELYA_THEME_DIR, FilesystemIterator::SKIP_DOTS),
            static fn(SplFileInfo $file): bool => ! in_array($file->getFilename(), ['node_modules', 'dist'], true),
        ));
        $paths = [...array_map('strval', iterator_to_array($files, false)), ...(array) glob(OPTELYA_THEME_DIR . '../../*.php')];
        $code = implode("\n", array_map('php_strip_whitespace', array_filter($paths, static fn(string $path): bool => str_ends_with($path, '.php'))))
            . file_get_contents(dirname(__DIR__, 2) . '/bin/init.sh');
    }

    return $code;
}

it('uses every function of the theme', function (): void {
    preg_match_all('/\bfunction (optelya_\w+)\(/', optelya_test_code(), $declared);
    preg_match_all('/\boptelya_\w+/', optelya_test_code(), $names);
    $uses = array_count_values($names[0]);

    expect(count($declared[1]))->toBeGreaterThan(100)
        ->and(array_values(array_filter($declared[1], static fn(string $name): bool => $uses[$name] < 2)))->toBe([]);
});

it('uses every component of the theme', function (): void {
    $components = array_map(static fn(string $path): string => 'components/' . basename($path, '.php'), (array) glob(OPTELYA_THEME_DIR . 'components/*.php'));

    expect($components)->not->toBe([])
        ->and(array_values(array_filter($components, static fn(string $name): bool => preg_match('#' . $name . '[\'"]#', optelya_test_code()) !== 1)))->toBe([]);
});

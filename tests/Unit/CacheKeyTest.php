<?php

/**
 * The catalogue cache is emptied by a write to any field it reads: a field read
 * by optelya_build_catalog() (or optelya_event_fields()) but missing from metaKeys() would stay stale after
 * a scripted write.
 */

if (! interface_exists('RapkalinCacheEntry')) {
    interface RapkalinCacheEntry extends BackedEnum {}
}

if (! defined('DAY_IN_SECONDS')) {
    define('DAY_IN_SECONDS', 86400);
}

if (! function_exists('add_filter')) {
    function add_filter(string $hook, callable $callback): void {}
}

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaCacheKey.php';

/**
 * The fields a function of the theme reads, by name.
 *
 * @return list<string>
 */
function optelya_test_fields_read(string $file, string $function, string $pattern): array
{
    $source = (string) file_get_contents(OPTELYA_THEME_DIR . $file);
    $start = strpos($source, "function {$function}(");
    $body = substr($source, $start, strpos($source, "\n}\n", $start) - $start);

    preg_match_all($pattern, $body, $matches);

    return array_values(array_unique(array_filter([...$matches[1], ...($matches[2] ?? [])])));
}

it('lists every post field the catalogue reads among the keys that empty it', function (): void {
    $read = [
        ...optelya_test_fields_read('inc/catalog.php', 'optelya_build_catalog', '/(?:optelya_field|\$text)\((?:\'(\w+)\', \$id|\$id, \'(\w+)\')\)/'),
        ...optelya_test_fields_read('inc/events.php', 'optelya_event_fields', '/(?:optelya_field\(\'(\w+)\', \$id|\$text\(\'(\w+)\'\))/'),
    ];

    expect($read)->toContain('vendor', 'days', 'place')
        ->and(array_values(array_diff($read, OptelyaCacheKey::Catalog->metaKeys())))->toBe([]);
});

<?php
/**
 * The facts a visitor looks for first (date, hours, place, registration), as
 * a list of terms.
 *
 * @param list<array{term: string, detail: string}> $args['facts']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$facts = array_filter((array) ($args['facts'] ?? []), static fn(array $fact): bool => ($fact['detail'] ?? '') !== '');

if ($facts === []) {
    return;
}
?>
<dl class="card key-facts">
    <?php foreach ($facts as $fact) : ?>
        <div>
            <dt><?php echo esc_html((string) $fact['term']); ?></dt>
            <dd><?php echo esc_html((string) $fact['detail']); ?></dd>
        </div>
    <?php endforeach; ?>
</dl>

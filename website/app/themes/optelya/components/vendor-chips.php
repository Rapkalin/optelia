<?php
/**
 * The vendors of the products an element names, as labels: first element of
 * a card, and of an entry of the choice list. An event adds its own labels
 * (`tags`), filled, after its vendor.
 *
 * @param list<string> $args['vendors']
 * @param list<string> $args['tags']
 * @param string       $args['class'] Class of the wrapper, `vendor-chips` by default.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$keep = static fn(mixed $values): array => array_filter(array_map('strval', (array) $values), static fn(string $value): bool => $value !== '');
$vendors = $keep($args['vendors'] ?? []);
$tags = $keep($args['tags'] ?? []);

if ($vendors === [] && $tags === []) {
    return;
}
?>
<span class="<?php echo esc_attr((string) ($args['class'] ?? 'vendor-chips')); ?>">
    <?php foreach ($vendors as $vendor) : ?>
        <span class="vendor-chip"><?php echo esc_html($vendor); ?></span>
    <?php endforeach; ?>
    <?php foreach ($tags as $tag) : ?>
        <span class="vendor-chip vendor-chip--tag"><?php echo esc_html($tag); ?></span>
    <?php endforeach; ?>
</span>

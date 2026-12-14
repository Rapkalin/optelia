<?php
/**
 * The vendors of the products an element names, as labels: first element of
 * a card, and of an entry of the choice list. An event adds its own labels
 * (`tags`), filled, after its vendor.
 *
 * @param list<string|array{label: string, url: string}> $args['vendors'] A name, or a name and its page (an event's vendor).
 * @param list<string> $args['tags']
 * @param string       $args['class'] Class of the wrapper, `vendor-chips` by default.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$keep = static fn(mixed $values): array => array_filter(array_map('strval', (array) $values), static fn(string $value): bool => $value !== '');
// A vendor is its name, or its name and the address of its page.
$vendors = array_values(array_filter(array_map(
    static fn(mixed $vendor): array => is_array($vendor) ? ['label' => (string) ($vendor['label'] ?? ''), 'url' => esc_url((string) ($vendor['url'] ?? ''))] : ['label' => (string) $vendor, 'url' => ''],
    (array) ($args['vendors'] ?? []),
), static fn(array $vendor): bool => $vendor['label'] !== ''));
$tags = $keep($args['tags'] ?? []);

if ($vendors === [] && $tags === []) {
    return;
}
?>
<span class="<?php echo esc_attr((string) ($args['class'] ?? 'vendor-chips')); ?>">
    <?php foreach ($vendors as $vendor) : ?>
        <?php if ($vendor['url'] !== '') : ?>
            <a class="vendor-chip vendor-chip--link" href="<?php echo $vendor['url']; ?>"><?php echo esc_html($vendor['label']); ?></a>
        <?php else : ?>
            <span class="vendor-chip"><?php echo esc_html($vendor['label']); ?></span>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php foreach ($tags as $tag) : ?>
        <span class="vendor-chip vendor-chip--tag"><?php echo esc_html($tag); ?></span>
    <?php endforeach; ?>
</span>

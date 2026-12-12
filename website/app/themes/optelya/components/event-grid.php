<?php
/**
 * Event cards side by side (components/card.php for each).
 *
 * @param list<array<string, mixed>> $args['cards']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$cards = (array) ($args['cards'] ?? []);

if ($cards === []) {
    return;
}
?>
<div class="event-grid">
    <?php foreach ($cards as $card) : ?>
        <?php get_template_part('components/card', null, ['card' => $card]); ?>
    <?php endforeach; ?>
</div>

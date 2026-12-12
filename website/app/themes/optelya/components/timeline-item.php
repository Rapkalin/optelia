<?php
/**
 * An event of the agenda's timeline: its date, then its card.
 *
 * @param string                           $args['datetime'] Start, 2026-12-10T11:00.
 * @param array{day: string, month: string} $args['badge']
 * @param array<string, mixed>             $args['card']     See components/card.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$badge = (array) ($args['badge'] ?? []);
?>
<li class="h-timeline__item">
    <p class="h-timeline__date">
        <time datetime="<?php echo esc_attr((string) ($args['datetime'] ?? '')); ?>">
            <span class="h-timeline__day"><?php echo esc_html((string) ($badge['day'] ?? '')); ?></span>
            <span class="h-timeline__month"><?php echo esc_html((string) ($badge['month'] ?? '')); ?></span>
        </time>
    </p>
    <?php get_template_part('components/card', null, ['card' => $args['card'] ?? []]); ?>
</li>

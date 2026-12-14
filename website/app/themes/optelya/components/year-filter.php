<?php
/**
 * Choice of the year on the page of every event: one link per year with an
 * event, the latest first.
 *
 * @param list<int> $args['years']
 * @param int       $args['current']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$years = (array) ($args['years'] ?? []);
$current = (int) ($args['current'] ?? 0);
?>
<nav class="year-filter" aria-labelledby="year-filter-label">
    <span id="year-filter-label" class="year-filter__label"><?php echo esc_html(optelya_label(OptelyaLabel::Year)); ?></span>
    <ul class="year-filter__options">
        <?php foreach ($years as $year) : ?>
            <li><a class="pill" href="<?php echo esc_url(optelya_all_events_url((int) $year)); ?>"<?php echo (int) $year === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html((string) $year); ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>

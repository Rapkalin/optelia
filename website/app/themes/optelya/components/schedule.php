<?php
/**
 * The programme of an event on several days: one row per day.
 *
 * @param string $args['caption']
 * @param list<array{day: string, start: string, end: string, start_time: string, end_time: string, label: string}> $args['days']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$days = (array) ($args['days'] ?? []);

if ($days === []) {
    return;
}
?>
<table class="card schedule">
    <caption class="visually-hidden"><?php echo esc_html((string) ($args['caption'] ?? '')); ?></caption>
    <thead>
        <tr>
            <th scope="col"><?php echo esc_html(optelya_label(OptelyaLabel::ScheduleDay)); ?></th>
            <th scope="col"><?php echo esc_html(optelya_label(OptelyaLabel::FactHours)); ?></th>
            <th scope="col"><?php echo esc_html(optelya_label(OptelyaLabel::ScheduleProgram)); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($days as $day) : ?>
            <tr>
                <th scope="row"><?php echo esc_html($day['day']); ?></th>
                <td class="schedule__hours"><time datetime="<?php echo esc_attr($day['start_time']); ?>"><?php echo esc_html($day['start']); ?></time> – <time datetime="<?php echo esc_attr($day['end_time']); ?>"><?php echo esc_html($day['end']); ?></time></td>
                <td><?php echo esc_html($day['label']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

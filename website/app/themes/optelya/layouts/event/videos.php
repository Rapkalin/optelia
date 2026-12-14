<?php
/**
 * Block « Vidéos »: one or two videos side by side, each loaded on click.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);
$block = (array) $context['block'];
$videos = [];

foreach (optelya_rows($block['videos'] ?? null) as $row) {
    $video = optelya_video($row, $context['name']);
    $title = optelya_text($row['title'] ?? '');

    if ($video !== null) {
        /* translators: %s: title of the video */
        $videos[] = $title === '' ? $video : ['title' => optelya_label(OptelyaLabel::VideoTitle, ['titre' => $title]), 'player_label' => $title] + $video;
    }
}

$sectionClass = $context['section_class'];
?>
<?php if ($videos !== []) : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, ['title' => optelya_text($block['title'] ?? '')]); ?>
            <div class="media-pair">
                <?php foreach ($videos as $video) : ?>
                    <?php get_template_part('components/video-card', null, $video); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

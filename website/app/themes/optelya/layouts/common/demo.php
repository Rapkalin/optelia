<?php

/**
 * Demonstration video, loaded on click; nothing without a video.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

// Values the page computed for its blocks, and this block's fields under `block` (optelya_render_blocks()).
$context = (array) ($args ?? []);

$video = optelya_video($context['block'], $context['name']);
$sectionClass = $context['section_class'];
?>
<?php if ($video !== null) : ?>
    <section class="<?php echo esc_attr($sectionClass()); ?>">
        <div class="section__inner">
            <?php get_template_part('components/section-heading', null, optelya_heading(OptelyaCatalogSetting::DemoHeading, $context['name'])); ?>
            <?php get_template_part('components/video-card', null, $video); ?>
        </div>
    </section>
<?php endif; ?>

<?php
/**
 * An image of a carousel, its caption from the media library.
 *
 * @param int $args['image_id']
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$imageId = (int) ($args['image_id'] ?? 0);
$caption = trim((string) wp_get_attachment_caption($imageId));
?>
<li class="carousel__item">
    <figure class="carousel__figure">
        <?php echo wp_get_attachment_image($imageId, 'large', false, ['class' => 'carousel__image', 'loading' => 'lazy']); ?>
        <?php if ($caption !== '') : ?>
            <figcaption class="carousel__caption"><?php echo esc_html($caption); ?></figcaption>
        <?php endif; ?>
    </figure>
</li>

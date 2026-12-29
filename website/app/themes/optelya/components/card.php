<?php

/**
 * The one card of the site. Every slot is optional; a card with a link is the
 * link, its label shown as the card link (orange, underlined, arrow). When a
 * vendor label is a link too (an event's), the card cannot be one link: its
 * title is, stretched over the card, the label above it.
 *
 * @param array{
 *     vendors?: list<string|array{label: string, url: string}>,
 *     tags?: list<string>,
 *     when?: string,
 *     icon?: ?OptelyaIcon,
 *     eyebrow?: string,
 *     title?: string,
 *     figure?: string,
 *     figure_label?: string,
 *     text?: string,
 *     products?: string,
 *     proof?: array{figure: string, label: string},
 *     status?: string,
 *     source?: string,
 *     link?: array{label: string, url: string, target: string},
 *     filters?: list<string>
 * } $args['card']   `filters`: values a filter of the page shows the card for.
 *                   `when` (an event's day, hours and place) makes it an event card, `status` its registration line.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$card = (array) ($args['card'] ?? []);
$text = static fn(string $key): string => (string) ($card[$key] ?? '');
$link = (array) ($card['link'] ?? []);
$url = esc_url((string) ($link['url'] ?? ''));
// The arrow is drawn by the style: one typed in the label would show twice.
$linkLabel = $url === '' ? '' : (string) preg_replace('/\s*→\s*$/u', '', (string) ($link['label'] ?? ''));
$newTab = ($link['target'] ?? '') === '_blank';
$linksVendor = array_filter((array) ($card['vendors'] ?? []), static fn(mixed $vendor): bool => is_array($vendor) && ($vendor['url'] ?? '') !== '') !== [];
$stretched = $url !== '' && $linksVendor && $text('title') !== '';
$tag = $url === '' || $stretched ? 'article' : 'a';
$target = $newTab ? ' target="_blank" rel="noopener"' : '';
$icon = $card['icon'] ?? null;
$proof = (array) ($card['proof'] ?? []);
$proofFigure = (string) ($proof['figure'] ?? '');
$filters = implode(' ', array_map('strval', (array) ($card['filters'] ?? [])));
$hasFooter = $text('products') !== '' || $proofFigure !== '' || $text('status') !== '' || $text('source') !== '' || $linkLabel !== '';
$class = 'card' . ($text('when') !== '' ? ' event-card' : '') . ($stretched ? ' card--stretched' : '');
?>
<<?php echo $tag; ?> class="<?php echo esc_attr($class); ?>"<?php echo $tag === 'a' ? ' href="' . $url . '"' . $target : ''; ?><?php echo $filters === '' ? '' : ' data-filters="' . esc_attr($filters) . '"'; ?>>
    <div class="card__body">
    <?php get_template_part('components/vendor-chips', null, ['vendors' => $card['vendors'] ?? [], 'tags' => $card['tags'] ?? []]); ?>
    <?php if ($icon instanceof OptelyaIcon) : ?>
        <?php get_template_part('components/icon', null, ['icon' => $icon, 'size' => 40]); ?>
    <?php endif; ?>
    <?php if ($text('when') !== '') : ?>
        <p class="event-card__when"><?php echo esc_html($text('when')); ?></p>
    <?php endif; ?>
    <?php if ($text('eyebrow') !== '') : ?>
        <p class="card__eyebrow"><?php echo esc_html($text('eyebrow')); ?></p>
    <?php endif; ?>
    <?php if ($text('title') !== '') : ?>
        <?php if ($stretched) : ?>
            <h3 class="card__title"><a class="card__stretched" href="<?php echo $url; ?>"<?php echo $target; ?>><?php echo esc_html($text('title')); ?><?php $newTab && get_template_part('components/new-tab'); ?></a></h3>
        <?php else : ?>
            <h3 class="card__title"><?php echo esc_html($text('title')); ?></h3>
        <?php endif; ?>
    <?php endif; ?>
    <?php if ($text('figure') !== '') : ?>
        <p class="card__figure<?php echo OptelyaCatalog::isShortFigure($text('figure')) ? '' : ' card__figure--sentence'; ?>"><?php echo esc_html($text('figure')); ?><span class="card__figure-label"><?php echo esc_html($text('figure_label')); ?></span></p>
    <?php endif; ?>
    <?php if ($text('text') !== '') : ?>
        <?php get_template_part('components/prose', null, ['text' => $text('text'), 'class' => 'card__text']); ?>
    <?php endif; ?>
    </div>
    <?php if ($hasFooter) : ?>
        <div class="card__footer">
            <?php if ($text('products') !== '') : ?>
                <p class="card__products"><?php echo esc_html($text('products')); ?></p>
            <?php endif; ?>
            <?php if ($proofFigure !== '') : ?>
                <p class="card__proof"><strong><?php echo esc_html($proofFigure); ?></strong> <?php echo esc_html((string) ($proof['label'] ?? '')); ?></p>
            <?php endif; ?>
            <?php if ($text('status') !== '') : ?>
                <p class="event-card__places"><?php echo esc_html($text('status')); ?></p>
            <?php endif; ?>
            <?php if ($text('source') !== '') : ?>
                <p class="card__source"><?php echo esc_html($text('source')); ?></p>
            <?php endif; ?>
            <?php if ($linkLabel !== '') : ?>
                <span class="card__link"><?php echo esc_html($linkLabel); ?><?php $newTab && ! $stretched && get_template_part('components/new-tab'); ?></span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</<?php echo $tag; ?>>

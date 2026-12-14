<?php

/**
 * Link from an ACF link field or a menu item. Renders nothing when the label
 * is missing or the URL is rejected by esc_url() (e.g. `javascript:`). A new
 * tab is said (components/new-tab.php).
 *
 * @param array{label: string, url: string, target: string} $args['link']
 * @param string                                              $args['class']
 * @param string                                              $args['context'] Read by screen readers only, after the label: tells apart links with the same label.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$link = $args['link'] ?? [];
$class = (string) ($args['class'] ?? '');
$context = (string) ($args['context'] ?? '');
$url = esc_url((string) ($link['url'] ?? ''));
$newTab = ($link['target'] ?? '') === '_blank';

if (($link['label'] ?? '') === '' || $url === '') {
    return;
}
?>
<a<?php echo $class !== '' ? ' class="' . esc_attr($class) . '"' : ''; ?> href="<?php echo $url; ?>"<?php echo $newTab ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($link['label']); ?><?php if ($context !== '') : ?><span class="visually-hidden"> : <?php echo esc_html($context); ?></span><?php endif; ?><?php $newTab && get_template_part('components/new-tab'); ?></a>

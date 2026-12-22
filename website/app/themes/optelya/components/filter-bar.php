<?php

/**
 * Filters of a list as a form of its address (GET): it works without
 * JavaScript, the search sent by Enter. assets/scripts/filter-bar.js updates
 * the results in place at each choice, the focus kept where it is.
 *
 * @param string                                                                                         $args['action'] The list unfiltered.
 * @param list<array{name: string, label: string, current: string, options: list<array{value: string, label: string}>}> $args['fields']
 * @param string                                                                                         $args['search']
 * @param string                                                                                         $args['count']
 * @param string                                                                                         $args['reset'] '' when nothing is filtered.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

$fields = (array) ($args['fields'] ?? []);
$reset = (string) ($args['reset'] ?? '');
$searchName = OptelyaStudyFilter::Search->value;
?>
<form class="card filter-bar" role="search" method="get" action="<?php echo esc_url((string) ($args['action'] ?? '')); ?>" aria-label="<?php esc_attr_e('Filtrer les études', 'optelya'); ?>" data-filter-bar>
    <?php if (optelya_is_list_preview()) : /* A GET form drops the parameters of its action. */ ?>
        <input type="hidden" name="<?php echo esc_attr(OptelyaPostType::PREVIEW_PARAMETER); ?>" value="1">
    <?php endif; ?>
    <div class="filter-bar__fields">
        <?php foreach ($fields as $field) : ?>
            <div class="filter-bar__field">
                <label for="filter-<?php echo esc_attr($field['name']); ?>"><?php echo esc_html($field['label']); ?></label>
                <select id="filter-<?php echo esc_attr($field['name']); ?>" name="<?php echo esc_attr($field['name']); ?>">
                    <option value=""><?php echo esc_html(optelya_label(OptelyaLabel::FilterAll)); ?></option>
                    <?php foreach ($field['options'] as $option) : ?>
                        <option value="<?php echo esc_attr($option['value']); ?>"<?php selected($option['value'], $field['current']); ?>><?php echo esc_html($option['label']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
        <div class="filter-bar__field">
            <label for="filter-<?php echo esc_attr($searchName); ?>"><?php echo esc_html(optelya_label(OptelyaLabel::FilterSearch)); ?></label>
            <input id="filter-<?php echo esc_attr($searchName); ?>" type="search" name="<?php echo esc_attr($searchName); ?>" value="<?php echo esc_attr((string) ($args['search'] ?? '')); ?>" placeholder="<?php echo esc_attr(optelya_label(OptelyaLabel::SearchHint)); ?>">
        </div>
    </div>
    <div class="filter-bar__status">
        <p class="filter-bar__count" aria-live="polite" data-filter-count><?php echo esc_html((string) ($args['count'] ?? '')); ?></p>
        <span data-filter-reset>
            <?php if ($reset !== '') : ?>
                <a class="text-link" href="<?php echo esc_url($reset); ?>"><?php echo esc_html(optelya_label(OptelyaLabel::FilterReset)); ?></a>
            <?php endif; ?>
        </span>
        <noscript><button class="button" type="submit"><?php echo esc_html(optelya_label(OptelyaLabel::FilterSubmit)); ?></button></noscript>
    </div>
</form>

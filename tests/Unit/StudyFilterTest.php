<?php

/**
 * The filters of the list of studies are parameters of its address: one
 * named like a query variable of WordPress would change the page shown.
 */

require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaLabel.php';
require_once OPTELYA_THEME_DIR . 'inc/enums/OptelyaStudyFilter.php';

it('names each filter apart from the query variables of WordPress', function (): void {
    $reserved = ['s', 'p', 'page', 'paged', 'name', 'm', 'year', 'monthnum', 'day', 'cat', 'tag', 'author', 'post_type', 'preview', 'feed', 'order', 'orderby', 'search'];
    $names = array_map(static fn(OptelyaStudyFilter $filter): string => $filter->value, OptelyaStudyFilter::cases());

    expect(array_intersect($names, $reserved))->toBe([])
        ->and(array_unique($names))->toBe($names);
});

it('gives each filter its own label', function (): void {
    $labels = array_map(static fn(OptelyaStudyFilter $filter): OptelyaLabel => $filter->label(), OptelyaStudyFilter::cases());

    expect(array_unique($labels, SORT_REGULAR))->toHaveCount(count(OptelyaStudyFilter::cases()));
});

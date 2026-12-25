<?php

/**
 * The list of studies (template G3): its filters, read from the address, its
 * results and its pages (/etudes-de-cas/page/2/), 12 studies each.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * The filters of the address that name something of the catalogue: an
 * unknown value is ignored, not an error.
 *
 * @return array{industry: int, solution: int, issue: string, search: string, query: array<string, string>}
 */
function optelya_study_filters(): array
{
    static $filters = null;

    if ($filters !== null) {
        return $filters;
    }

    $catalog = optelya_catalog();
    $read = static fn(OptelyaStudyFilter $filter): string => is_string($_GET[$filter->value] ?? null) ? sanitize_text_field(wp_unslash($_GET[$filter->value])) : '';
    $idOf = static fn(array $entries, string $slug): int => (int) (array_values(array_filter($entries, static fn(array $entry): bool => $slug !== '' && $entry['slug'] === $slug))[0]['id'] ?? 0);
    $industry = $idOf($catalog['industries'], sanitize_title($read(OptelyaStudyFilter::Industry)));
    $solution = $idOf($catalog['solutions'], sanitize_title($read(OptelyaStudyFilter::Solution)));
    $issue = sanitize_title($read(OptelyaStudyFilter::Issue));
    $issue = in_array($issue, array_column($catalog['issues'], 'slug'), true) ? $issue : '';
    $search = mb_substr(trim($read(OptelyaStudyFilter::Search)), 0, 100);

    return $filters = [
        'industry' => $industry,
        'solution' => $solution,
        'issue' => $issue,
        'search' => $search,
        'query' => array_filter([
            OptelyaStudyFilter::Industry->value => $industry > 0 ? $catalog['industries'][$industry]['slug'] : '',
            OptelyaStudyFilter::Solution->value => $solution > 0 ? $catalog['solutions'][$solution]['slug'] : '',
            OptelyaStudyFilter::Issue->value => $issue,
            OptelyaStudyFilter::Search->value => $search,
        ]),
    ];
}

function optelya_is_study_list(): bool
{
    return optelya_current_list() === OptelyaPostType::Study;
}

/**
 * A filtered list of studies: not indexed, its pages differ only by filter.
 */
function optelya_is_filtered_study_list(): bool
{
    return optelya_is_study_list() && optelya_study_filters()['query'] !== [];
}

/**
 * The studies the filters keep, all pages together.
 *
 * @return list<array<string, mixed>>
 */
function optelya_study_matches(): array
{
    $filters = optelya_study_filters();

    return OptelyaCatalog::matchingStudies(optelya_catalog()['studies'], $filters['industry'], $filters['solution'], $filters['issue'], optelya_search_key($filters['search']));
}

function optelya_study_page(): int
{
    return max(1, (int) get_query_var('paged'));
}

/**
 * Address of a page of the list, with the filters given.
 *
 * @param array<string, string> $query
 */
function optelya_study_page_url(int $page, array $query = []): string
{
    $url = (string) get_post_type_archive_link(OptelyaPostType::Study->value);
    $url = $page > 1 ? user_trailingslashit(trailingslashit($url) . 'page/' . $page) : $url;

    return optelya_keep_list_preview(add_query_arg(array_map('rawurlencode', $query), $url));
}

/**
 * WordPress answers 404 past the last page of its own query: it counts by 12
 * too, so that each page of the list exists.
 */
function optelya_study_list_query(WP_Query $query): void
{
    if (! is_admin() && $query->is_main_query() && $query->is_post_type_archive(OptelyaPostType::Study->value)) {
        $query->set('posts_per_page', OptelyaCatalog::STUDIES_PER_PAGE);

        if (optelya_is_list_preview()) {
            $query->set('post_status', OptelyaPostType::LINKABLE_STATUSES);
        }
    }
}
add_action('pre_get_posts', 'optelya_study_list_query');

/**
 * A page of the list past the last one of its results.
 */
function optelya_is_study_page_out_of_range(): bool
{
    return optelya_study_page() > OptelyaCatalog::studyPages(count(optelya_study_matches()));
}

/**
 * Each filter that has a choice, with its options: the industries and the
 * solutions most cited first, with their number of studies; the issues in
 * their order.
 *
 * @return list<array{name: string, label: string, current: string, options: list<array{value: string, label: string}>}>
 */
function optelya_study_filter_fields(): array
{
    $catalog = optelya_catalog();
    $query = optelya_study_filters()['query'];
    $options = static function (array $entries, string $field) use ($catalog): array {
        $citations = OptelyaCatalog::citations($catalog['studies'], $field);

        return array_values(array_filter(array_map(
            static fn(int|string $id, int $count): ?array => ($entries[$id]['slug'] ?? '') !== '' ? ['value' => $entries[$id]['slug'], 'label' => sprintf('%s (%d)', $entries[$id]['title'], $count)] : null,
            array_keys($citations),
            $citations,
        )));
    };
    $issuesCited = OptelyaCatalog::citations($catalog['studies'], 'issues');
    $fields = [
        [OptelyaStudyFilter::Industry, $options($catalog['industries'], 'industry')],
        [OptelyaStudyFilter::Solution, $options($catalog['solutions'], 'solutions')],
        [OptelyaStudyFilter::Issue, array_values(array_map(
            static fn(array $issue): array => ['value' => $issue['slug'], 'label' => $issue['name']],
            array_filter($catalog['issues'], static fn(array $issue): bool => isset($issuesCited[$issue['slug']])),
        ))],
    ];

    return array_values(array_map(
        static fn(array $field): array => ['name' => $field[0]->value, 'label' => optelya_label($field[0]->label()), 'current' => $query[$field[0]->value] ?? '', 'options' => $field[1]],
        array_filter($fields, static fn(array $field): bool => $field[1] !== []),
    ));
}

/**
 * « 12 études », « 1 étude », « Aucune étude ne correspond ».
 */
function optelya_study_count(int $count): string
{
    return match ($count) {
        0 => optelya_label(OptelyaLabel::StudyCountNone),
        1 => optelya_label(OptelyaLabel::StudyCountOne),
        default => optelya_label(OptelyaLabel::StudyCountMany, ['n' => $count]),
    };
}

/**
 * The links of components/pagination.php: previous, each page, next.
 *
 * @param array<string, string> $query
 * @return list<array{label: string, url: string, current: bool}>
 */
function optelya_study_pagination(int $page, int $pages, array $query): array
{
    if ($pages < 2) {
        return [];
    }

    $link = static fn(string $label, int $to): array => ['label' => $label, 'url' => optelya_study_page_url($to, $query), 'current' => $to === $page];

    return [
        ...($page > 1 ? [$link(optelya_label(OptelyaLabel::PagePrevious), $page - 1)] : []),
        ...array_map(static fn(int $to): array => $link((string) $to, $to), range(1, $pages)),
        ...($page < $pages ? [$link(optelya_label(OptelyaLabel::PageNext), $page + 1)] : []),
    ];
}

/**
 * Migration to 5.3.0, once per environment: the page of the list's texts,
 * given their defaults, the contact block of the homepage and the labels.
 */
function optelya_seed_study_list(): string
{
    if (get_option(OPTELYA_STUDY_LIST_SEEDED_OPTION)) {
        return 'Page de la liste des études déjà posée sur cet environnement.';
    }

    if (! function_exists('update_field')) {
        return 'ACF absent : page de la liste des études non posée, elle sera rejouée.';
    }

    $pageId = optelya_list_page_id(OptelyaPostType::Study);

    if (get_post($pageId) === null) {
        optelya_seed_list_page(OptelyaPostType::Study, optelya_home_contact());
        $pageId = optelya_list_page_id(OptelyaPostType::Study);
        optelya_fill_labels($pageId);
    }

    update_option(OPTELYA_STUDY_LIST_SEEDED_OPTION, optelya_site_version(), false);

    return sprintf('Page de la liste des études posée (n° %d).', $pageId);
}

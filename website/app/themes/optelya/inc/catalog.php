<?php

/**
 * Catalogue glue: what the solution, industry and vendor templates read.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

/** Cards shown before a « see all » link: one row (three columns at full width). */
const OPTELYA_ROW_OF_CARDS = 3;
const OPTELYA_EVENT_SETTINGS_PAGE = 'optelya-event-settings';
/** The panels of a « Ce qu'Optelya ajoute » block (part group_optelya_part_readers). */
const OPTELYA_READERS_PART_FIELD = 'field_optelya_part_readers';

/**
 * The settings shared by every event (e-mails, cancellation page), under the
 * Events menu. The texts of the lists are on their pages (inc/list-pages.php).
 */
function optelya_register_catalogue_settings(): void
{
    if (! function_exists('acf_add_options_sub_page')) {
        return;
    }

    $pages = [
        OPTELYA_EVENT_SETTINGS_PAGE => [OptelyaPostType::Event, __('Réglages des événements', 'optelya')],
    ];

    foreach ($pages as $slug => [$type, $title]) {
        acf_add_options_sub_page([
            'page_title' => $title,
            'menu_title' => __('Réglages', 'optelya'),
            'menu_slug' => $slug,
            'parent_slug' => 'edit.php?post_type=' . $type->value,
            'capability' => OptelyaRole::SETTINGS_CAPABILITY,
            // Read on every page of the list: loaded with the other options, not one query each.
            'autoload' => true,
            'redirect' => false,
            'update_button' => __('Enregistrer', 'optelya'),
            'updated_message' => __('Réglages enregistrés.', 'optelya'),
        ]);
    }
}
add_action('acf/init', 'optelya_register_catalogue_settings');

/**
 * Pages showing the contact block: the header button then targets the form
 * of the page itself, not the homepage's. On the homepage and a page of the
 * catalogue, only while its contact block is in place.
 */
function optelya_has_contact_block(): bool
{
    $builtPages = optelya_built_types();
    $contact = 'contact';

    return match (true) {
        is_front_page() => optelya_has_block((int) get_option('page_on_front'), $contact),
        is_page() => optelya_current_contact_page() === OptelyaContactPage::Contact || optelya_has_block((int) get_queried_object_id(), OptelyaFlexibleBlock::Contact->value),
        // Its form takes the registrations, or a request once they are closed; not when another site takes them.
        is_singular(OptelyaPostType::Event->value) => optelya_event_state(optelya_current_event()) !== OptelyaEventState::External,
        // A list of types, never an empty one: WordPress reads [] as « any ».
        $builtPages !== [] && is_singular($builtPages) => optelya_has_block((int) get_queried_object_id(), $contact),
        default => optelya_current_list() !== null,
    };
}

/**
 * The « talk to an expert » link of Settings → Configuration, aimed at the
 * contact block of the page when it has one, at the homepage's otherwise.
 * Used by the header button and the coming-soon message.
 *
 * @return array{label: string, url: string, target: string}
 */
function optelya_contact_link(): array
{
    $link = optelya_link(optelya_option(OptelyaSetting::HeaderCta));
    $link['url'] = OptelyaCatalog::localAnchor($link['url'], OptelyaSection::Contact->value, optelya_has_contact_block());

    return $link;
}

/**
 * Whether a catalogue page has its template yet. Until then WordPress shows a
 * bare list or an empty page: no link leads to it (breadcrumb, « all studies »).
 */
function optelya_is_built(OptelyaPostType $type, bool $archive = false): bool
{
    return locate_template(($archive ? 'archive-' : 'single-') . $type->value . '.php') !== '';
}

/**
 * Content types whose pages (or lists) are built: they show the contact block,
 * are indexed and in the sitemap (inc/seo.php).
 *
 * @return list<string>
 */
function optelya_built_types(bool $archive = false): array
{
    static $built = [];

    return $built[(int) $archive] ??= array_values(array_map(
        static fn(OptelyaPostType $type): string => $type->value,
        array_filter(OptelyaPostType::cases(), static fn(OptelyaPostType $type): bool => optelya_is_built($type, $archive)),
    ));
}

/**
 * Whether a content type's list is shown: built, and with something
 * published in it. Otherwise it answers 404 (inc/seo.php) and nothing links
 * to it — a list emptied for review (21/11/2026) left a bare page indexed.
 */
function optelya_is_live_list(OptelyaPostType $type): bool
{
    // Even in a preview: a list with nothing published answers 404.
    return optelya_is_built($type, true) && optelya_published_catalog()[$type->catalogKey()] !== [];
}

/**
 * The content types whose list is shown (optelya_is_live_list()).
 *
 * @return list<string>
 */
function optelya_live_lists(): array
{
    return array_values(array_filter(optelya_built_types(true), static fn(string $type): bool => optelya_is_live_list(OptelyaPostType::from($type))));
}

/**
 * Address of a content's page, or '' while that page is not built.
 */
function optelya_built_url(OptelyaPostType $type, string $url): string
{
    return optelya_is_built($type) ? $url : '';
}

/**
 * @return array{label: string, url: string}
 */
function optelya_breadcrumb_home(): array
{
    return ['label' => __('Accueil', 'optelya'), 'url' => home_url('/')];
}

/**
 * Breadcrumb of a page of Pages: the homepage, its parents, then itself.
 *
 * @return list<array{label: string, url: string}>
 */
function optelya_page_breadcrumb(int $pageId): array
{
    return [
        optelya_breadcrumb_home(),
        ...array_map(
            static fn(int $parentId): array => ['label' => get_the_title($parentId), 'url' => (string) get_permalink($parentId)],
            array_reverse(array_map('intval', get_post_ancestors($pageId))),
        ),
        ['label' => get_the_title($pageId), 'url' => ''],
    ];
}

/**
 * A list of the catalogue as a step of a breadcrumb, linked once it is built.
 *
 * @return array{label: string, url: string}
 */
function optelya_breadcrumb_list(OptelyaPostType $type): array
{
    return ['label' => $type->plural(), 'url' => optelya_list_url($type)];
}

/**
 * Address of a content type's list, or '' while it is not shown.
 */
function optelya_list_url(OptelyaPostType $type): string
{
    return optelya_is_live_list($type) ? (string) get_post_type_archive_link($type->value) : '';
}

/**
 * The vendor of a solution, 0 without one or while it is not shown
 * (optelya_is_shown()).
 */
function optelya_solution_vendor(int $solutionId): int
{
    $vendorId = (int) optelya_field('vendor', $solutionId);

    return optelya_is_shown($vendorId) ? $vendorId : 0;
}

/**
 * Home › the list of the content's own type › the content; the vendor of a
 * solution before it.
 *
 * @return list<array{label: string, url: string}>
 */
function optelya_content_breadcrumb(OptelyaPostType $type, string $title, int $vendorId = 0): array
{
    return [
        optelya_breadcrumb_home(),
        optelya_breadcrumb_list($type),
        ...($vendorId > 0 ? [['label' => get_the_title($vendorId), 'url' => optelya_built_url(OptelyaPostType::Vendor, (string) get_permalink($vendorId))]] : []),
        ['label' => $title, 'url' => ''],
    ];
}

/**
 * Breadcrumb of the current page of the catalogue, a list or a content: shown
 * by the page, marked up for the search engines (inc/seo.php). Empty elsewhere.
 *
 * @return list<array{label: string, url: string}>
 */
function optelya_catalog_breadcrumb(): array
{
    $list = optelya_current_list();

    if (optelya_is_all_events()) {
        return [optelya_breadcrumb_home(), optelya_breadcrumb_list(OptelyaPostType::Event), ['label' => __('Tous les événements', 'optelya'), 'url' => '']];
    }

    if ($list !== null) {
        return [optelya_breadcrumb_home(), ['label' => $list->plural(), 'url' => '']];
    }

    $postId = (int) get_queried_object_id();
    $type = is_singular() ? OptelyaPostType::tryFrom((string) get_post_type($postId)) : null;

    return $type === null ? [] : optelya_content_breadcrumb($type, get_the_title($postId), $type === OptelyaPostType::Solution ? optelya_solution_vendor($postId) : 0);
}

/**
 * The content type whose built list is the current page, if any.
 */
function optelya_current_list(): ?OptelyaPostType
{
    // Never is_post_type_archive() with a list of types: an EMPTY list means
    // « any archive » to WordPress (with nothing published, every list showed).
    $type = is_post_type_archive() ? OptelyaPostType::tryFrom((string) get_query_var('post_type')) : null;

    // A preview opens before anything is published.
    return $type !== null && (optelya_is_live_list($type) || optelya_is_list_preview()) ? $type : null;
}

/**
 * « Optimus – Noesis Solutions – Optelya »: the vendor is searched with the
 * product.
 *
 * @param array<string, string> $parts
 * @return array<string, string>
 */
function optelya_solution_document_title(array $parts): array
{
    $vendorId = is_singular(OptelyaPostType::Solution->value) ? optelya_solution_vendor((int) get_queried_object_id()) : 0;

    if ($vendorId <= 0) {
        return $parts;
    }

    return ['title' => $parts['title'] ?? '', 'vendor' => get_the_title($vendorId)] + $parts;
}
add_filter('document_title_parts', 'optelya_solution_document_title');

/**
 * The homepage's contact section, by field names (title, lead, steps,
 * notice): what every page copied when it got its own (5.0.0).
 *
 * @return array<string, mixed>
 */
function optelya_home_contact_section(): array
{
    foreach (optelya_rows(optelya_field('sections', (int) get_option('page_on_front'))) as $section) {
        if (($section['acf_fc_layout'] ?? '') === 'contact') {
            return $section;
        }
    }

    return [];
}

/**
 * A contact block as components/contact-block.php takes it, from its part
 * « bloc contact » (title, intro, steps, notice), « {nom} » replaced by the
 * page's name.
 *
 * @return array{title: string, lead: string, steps: list<string>, notice: string}
 */
function optelya_contact_of(mixed $value, string $name): array
{
    $contact = (array) $value;

    return [
        'title' => OptelyaCatalog::withName(optelya_text($contact['title'] ?? ''), $name),
        'lead' => optelya_text($contact['lead'] ?? ''),
        'steps' => array_map(static fn(array $step): string => optelya_text($step['text'] ?? ''), optelya_rows($contact['steps'] ?? null)),
        'notice' => optelya_text($contact['notice'] ?? ''),
    ];
}

/**
 * Title and intro of a block (its part « titre de section »), « {nom} » and
 * « {éditeur} » replaced by the names of the page and of its vendor.
 *
 * @param array<string, mixed> $context What the page passes to its blocks (optelya_render_blocks()).
 * @return array{title: string, intro: string}
 */
function optelya_block_heading(array $context): array
{
    return optelya_heading_of($context['block']['heading'] ?? null, (string) ($context['name'] ?? ''), (string) ($context['vendor'] ?? ''));
}

/**
 * Rows of a repeater of titles and texts (benefits, applications, details,
 * reader items), trimmed: cards or disclosures as their components take them.
 *
 * @return list<array{title: string, text: string}>
 */
function optelya_title_text_rows(mixed $value): array
{
    return array_map(static fn(array $row): array => [
        'title' => optelya_text($row['title'] ?? ''),
        'text' => optelya_text($row['text'] ?? ''),
    ], optelya_rows($value));
}

/**
 * A list as it will be once its contents pending review are published: for
 * whoever can edit pages, never cached nor indexed. Opened by « Prévisualiser »
 * on the page of the list's texts, whose address is the list's (WordPress adds
 * `preview` or `preview_id`), or from an event pending review.
 */
function optelya_is_list_preview(): bool
{
    return is_post_type_archive()
        && array_intersect_key($_GET, [OptelyaPostType::PREVIEW_PARAMETER => 1, 'preview' => 1, 'preview_id' => 1]) !== []
        && current_user_can('edit_pages');
}

/**
 * Address of a page of a list, kept in its preview.
 */
function optelya_keep_list_preview(string $url): string
{
    return optelya_is_list_preview() ? add_query_arg(OptelyaPostType::PREVIEW_PARAMETER, '1', $url) : $url;
}

/**
 * Whether the current page is the preview of a content by someone who can
 * edit it, or of a list: the contents pending review it links to show, as
 * they will once published.
 */
function optelya_is_content_preview(): bool
{
    return did_action('wp') > 0
        && (optelya_is_list_preview() || (is_preview() && current_user_can('edit_post', (int) get_queried_object_id())));
}

/**
 * Whether the current page shows a linked content: published, or pending
 * review in a preview by someone who can edit it.
 */
function optelya_is_shown(int $postId): bool
{
    return match (get_post_status($postId)) {
        'publish' => true,
        'pending' => optelya_is_content_preview() && current_user_can('edit_post', $postId),
        default => false,
    };
}

/**
 * IDs of a content type in the order of the admin (page order, then
 * creation).
 *
 * @param list<string> $statuses
 * @return list<int>
 */
function optelya_ordered_ids(OptelyaPostType $type, array $statuses): array
{
    return array_map('intval', get_posts([
        'post_type' => $type->value,
        'post_status' => $statuses,
        'numberposts' => -1,
        'fields' => 'ids',
        'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC'],
    ]));
}

/**
 * @return list<int>
 */
function optelya_ids(mixed $value): array
{
    return array_values(array_filter(array_map('intval', is_array($value) ? $value : [$value]), static fn(int $id): bool => $id > 0));
}

/**
 * The catalogue as plain values, in display order: the one read behind the
 * lists, the pages and the vendor labels of every card. The published one,
 * and in a content's preview those pending review too, never cached.
 *
 * @return array{
 *     issues: list<array{slug: string, name: string, description: string, order: int}>,
 *     vendors: array<int, array{id: int, title: string, url: string, slug: string, tagline: string, since: string}>,
 *     solutions: array<int, array{id: int, title: string, url: string, slug: string, vendor: int, issue: string, card_text: string, proofs: list<int>}>,
 *     industries: array<int, array{id: int, title: string, url: string, slug: string, card_text: string, card_examples: string, card_proof: int}>,
 *     studies: array<int, array{id: int, title: string, url: string, slug: string, summary: string, figure: string, result: string, client: string, source: string, solutions: list<int>, industry: int, issues: list<string>, search: string}>,
 *     events: array<int, array{id: int, title: string, url: string, slug: string, type: string, lead: string, vendor: int, tags: list<string>, days: list<array{date: string, start: string, end: string, label: string}>, place: string, place_details: string, registration: string, registration_url: string, organizer: string, deadline: string}>
 * }
 */
function optelya_catalog(): array
{
    static $preview = null;

    return optelya_is_content_preview()
        ? $preview ??= optelya_build_catalog(OptelyaPostType::LINKABLE_STATUSES)
        : optelya_published_catalog();
}

/**
 * The published catalogue, cached (OptelyaCacheKey::Catalog), emptied whenever
 * a content of the catalogue or an issue changes.
 *
 * @return array<string, mixed> See optelya_catalog().
 */
function optelya_published_catalog(): array
{
    static $catalog = null;

    if ($catalog === null) {
        $catalog = function_exists('rapkalin_cache_remember') && enum_exists('OptelyaCacheKey')
            ? rapkalin_cache_remember(OptelyaCacheKey::Catalog, 'optelya_build_catalog')
            : optelya_build_catalog();
    }

    return $catalog;
}

/**
 * @param list<string> $statuses
 * @return array<string, mixed> See optelya_catalog().
 */
function optelya_build_catalog(array $statuses = ['publish']): array
{
    $ids = [];

    foreach (OptelyaPostType::cases() as $type) {
        $ids[$type->catalogKey()] = array_values(array_filter(optelya_ordered_ids($type, $statuses), 'optelya_is_shown'));
    }

    // Posts, fields and issues in a few queries, not one per card.
    _prime_post_caches(array_merge(...array_values($ids)), false, true);
    update_object_term_cache($ids['solutions'], OptelyaPostType::Solution->value);
    update_object_term_cache($ids['events'], OptelyaPostType::Event->value);

    $text = static fn(int $id, string $name): string => optelya_text(optelya_field($name, $id));
    // Every entry: its ID, title and address, then the fields of its type; keyed by ID.
    // Pending review, a content may have no slug yet: the filters of the studies need one.
    $entries = static fn(string $kind, callable $fields): array => array_combine($ids[$kind], array_map(
        static fn(int $id): array => ['id' => $id, 'title' => get_the_title($id), 'url' => (string) (get_post_status($id) === 'publish' ? get_permalink($id) : get_preview_post_link($id)), 'slug' => (string) get_post_field('post_name', $id) ?: sanitize_title(get_the_title($id))] + $fields($id),
        $ids[$kind],
    ));

    $issues = [];
    $terms = get_terms(['taxonomy' => OptelyaTaxonomy::Issue->value, 'hide_empty' => false]);

    foreach (is_array($terms) ? $terms : [] as $term) {
        $issues[] = ['slug' => $term->slug, 'name' => $term->name, 'description' => trim($term->description), 'order' => (int) optelya_field('order', 'term_' . $term->term_id)];
    }

    return [
        'issues' => OptelyaCatalog::sortIssues($issues),
        'vendors' => $entries('vendors', static fn(int $id): array => ['tagline' => $text($id, 'tagline'), 'since' => $text($id, 'since')]),
        'solutions' => $entries('solutions', static function (int $id) use ($text): array {
            $terms = get_the_terms($id, OptelyaTaxonomy::Issue->value);

            return [
                'vendor' => (int) optelya_field('vendor', $id),
                'issue' => is_array($terms) && $terms !== [] ? $terms[0]->slug : '',
                'card_text' => $text($id, 'card_text'),
                'proofs' => optelya_ids(optelya_field('proofs', $id)),
            ];
        }),
        'industries' => $entries('industries', static fn(int $id): array => [
            'card_text' => $text($id, 'card_text'),
            'card_examples' => $text($id, 'card_examples'),
            'card_proof' => (int) optelya_field('card_proof', $id),
        ]),
        'studies' => $entries('studies', static function (int $id) use ($text): array {
            $study = [
                'summary' => $text($id, 'summary'),
                'figure' => $text($id, 'figure'),
                'result' => $text($id, 'result'),
                'client' => $text($id, 'client'),
                'source' => $text($id, 'source'),
                'solutions' => optelya_ids(optelya_field('solutions', $id)),
                'industry' => (int) optelya_field('industry', $id),
                'issues' => wp_list_pluck(get_the_terms($id, OptelyaTaxonomy::Issue->value) ?: [], 'slug'),
            ];

            return $study + ['search' => optelya_search_key(implode(' ', [get_the_title($id), $study['summary'], $study['figure'], $study['result'], $study['client'], $study['source']]))];
        }),
        // An event without a valid day has no place on the agenda.
        'events' => array_filter($entries('events', 'optelya_event_fields'), static fn(array $event): bool => $event['days'] !== []),
    ];
}

/**
 * Product name => vendor name of the published solutions: the vendor labels of
 * the cards (components/vendor-chips.php).
 *
 * @return array<string, string>
 */
function optelya_vendor_of_product(): array
{
    $catalog = optelya_catalog();
    $vendorOfProduct = [];

    foreach ($catalog['solutions'] as $solution) {
        if (isset($catalog['vendors'][$solution['vendor']])) {
            $vendorOfProduct[$solution['title']] = $catalog['vendors'][$solution['vendor']]['title'];
        }
    }

    return $vendorOfProduct;
}

/**
 * @return list<string>
 */
function optelya_vendors_named_in(string $text): array
{
    return OptelyaCatalog::vendorsNamedIn($text, optelya_vendor_of_product());
}

/**
 * Published studies matching a rule, in catalogue order.
 *
 * @param callable(array<string, mixed>): bool $matches
 * @return list<array<string, mixed>>
 */
function optelya_studies_where(callable $matches): array
{
    return array_values(array_filter(optelya_catalog()['studies'], $matches));
}

/**
 * Published studies citing one of these products, in their « Solutions » field.
 *
 * @param list<int> $solutionIds
 * @return list<array<string, mixed>>
 */
function optelya_studies_of(array $solutionIds): array
{
    return optelya_studies_where(static fn(array $study): bool => array_intersect($study['solutions'], $solutionIds) !== []);
}

function optelya_studies_count(int $solutionId): int
{
    return count(optelya_studies_of([$solutionId]));
}

/**
 * Published solutions of a vendor, in catalogue order.
 *
 * @return list<array<string, mixed>>
 */
function optelya_solutions_of(int $vendorId): array
{
    return array_values(array_filter(optelya_catalog()['solutions'], static fn(array $solution): bool => $vendorId > 0 && $solution['vendor'] === $vendorId));
}

/**
 * « Optimus · id8 »: the published products among these IDs.
 *
 * @param list<int> $solutionIds
 */
function optelya_products(array $solutionIds): string
{
    $solutions = optelya_catalog()['solutions'];

    return implode(' · ', array_map(static fn(int $id): string => $solutions[$id]['title'], array_values(array_filter($solutionIds, static fn(int $id): bool => isset($solutions[$id])))));
}

/**
 * The link of a card to a page, kept only once that page is built.
 *
 * @return array{label: string, url: string, target: string}
 */
function optelya_card_link(string $label, OptelyaPostType $type, string $url): array
{
    return ['label' => $label, 'url' => optelya_built_url($type, $url), 'target' => ''];
}

/**
 * « Voir Optimus »: the link of a card to the page of the content it names.
 *
 * @param array{title: string, url: string} $entry A solution or an industry of the catalogue.
 * @return array{label: string, url: string, target: string}
 */
function optelya_view_link(array $entry, OptelyaPostType $type): array
{
    /* translators: %s: product or sector name */
    return optelya_card_link(optelya_label(OptelyaLabel::View, ['nom' => $entry['title']]), $type, $entry['url']);
}

/**
 * « See every study » link: to the studies library, once it is built,
 * filtered on the page it starts from ($filter: its solution or industry).
 *
 * @return array{label: string, url: string, target: string}
 */
function optelya_all_studies_link(string $label, ?OptelyaStudyFilter $filter = null, int $postId = 0): array
{
    $url = optelya_list_url(OptelyaPostType::Study);
    // A fiche gets its slug when published: a preview links to the whole list.
    $slug = $filter !== null ? (string) get_post_field('post_name', $postId) : '';

    return ['label' => $label, 'url' => $url !== '' && $slug !== '' ? add_query_arg($filter->value, $slug, $url) : $url, 'target' => ''];
}

/**
 * A study's figure as the proof line of a card, or null without one.
 *
 * @return array{figure: string, label: string}|null
 */
function optelya_study_proof(?array $study): ?array
{
    return $study !== null && $study['figure'] !== '' ? ['figure' => $study['figure'], 'label' => $study['result']] : null;
}

/**
 * The published study of that ID, or null.
 *
 * @return array<string, mixed>|null
 */
function optelya_study(int $studyId): ?array
{
    return optelya_catalog()['studies'][$studyId] ?? null;
}

/**
 * Name of a study's sector, or ''.
 */
function optelya_study_sector(array $study): string
{
    return optelya_catalog()['industries'][$study['industry']]['title'] ?? '';
}

/**
 * Figured studies first (one row of figures), then the others (one row of
 * cards): what a sector's or vendor's page shows of its studies.
 *
 * @param list<array<string, mixed>> $studies
 * @return array{figured: list<array<string, mixed>>, others: list<array<string, mixed>>}
 */
function optelya_split_studies(array $studies): array
{
    $isFigured = static fn(array $study): bool => $study['figure'] !== '';

    return [
        'figured' => array_slice(array_values(array_filter($studies, $isFigured)), 0, OPTELYA_ROW_OF_CARDS),
        'others' => array_slice(array_values(array_filter($studies, static fn(array $study): bool => ! $isFigured($study))), 0, OPTELYA_ROW_OF_CARDS),
    ];
}

/**
 * A study as a figure card (components/card.php); null without a verified
 * figure. Its line names what the page does not: the sector on a product's
 * page, the products on a sector's or a vendor's.
 *
 * @return array<string, mixed>|null
 */
function optelya_study_card(int $studyId, bool $namesSector = true): ?array
{
    $study = optelya_study($studyId);

    if ($study === null || $study['figure'] === '') {
        return null;
    }

    $products = optelya_products($study['solutions']);

    return [
        'vendors' => optelya_vendors_named_in($products),
        'figure' => $study['figure'],
        'figure_label' => $study['result'],
        'products' => $namesSector ? optelya_study_sector($study) : $products,
        'source' => implode(' · ', array_filter([$study['client'], $study['source']])),
        'link' => optelya_card_link(optelya_label(OptelyaLabel::StudyRead), OptelyaPostType::Study, $study['url']),
    ];
}

/**
 * A study without figure: its sector (unless the page is the sector's), its
 * title and summary.
 *
 * @return array<string, mixed>
 */
function optelya_study_summary_card(array $study, bool $namesSector = true): array
{
    $products = optelya_products($study['solutions']);

    return [
        'vendors' => optelya_vendors_named_in($products),
        'eyebrow' => $namesSector ? optelya_study_sector($study) : '',
        'title' => $study['title'],
        'text' => $study['summary'],
        'products' => $products,
        'link' => optelya_card_link(optelya_label(OptelyaLabel::StudyRead), OptelyaPostType::Study, $study['url']),
    ];
}

/**
 * A study under another: its title, with its figure when it has one, else its
 * summary.
 *
 * @param array<string, mixed> $study
 * @return array<string, mixed>
 */
function optelya_study_reading_card(array $study): array
{
    $card = optelya_study_summary_card($study);

    return $study['figure'] === '' ? $card : ['text' => '', 'figure' => $study['figure'], 'figure_label' => $study['result']] + $card;
}

/**
 * A text as a search compares it: lower case, without accents.
 */
function optelya_search_key(string $text): string
{
    return mb_strtolower(remove_accents($text));
}

/**
 * Size of a file of the media library, « 503 Ko »; '' when it is missing.
 */
function optelya_file_size(int $attachmentId): string
{
    $path = $attachmentId > 0 ? (string) get_attached_file($attachmentId) : '';

    return is_file($path) ? (string) size_format((int) filesize($path)) : '';
}

/**
 * Figure cards first, then summaries: the cards of a list of studies.
 *
 * @param list<array<string, mixed>> $studies
 * @return list<array<string, mixed>>
 */
function optelya_study_cards(array $studies, bool $namesSector = true): array
{
    return array_map(static fn(array $study): array => optelya_study_card($study['id'], $namesSector) ?? optelya_study_summary_card($study, $namesSector), $studies);
}

/**
 * A solution as a card of the solutions list: its phrase, its proof (its
 * chosen studies first), the issue filters it shows under.
 *
 * @return array<string, mixed>
 */
function optelya_solution_card(array $solution): array
{
    $studies = optelya_studies_of([$solution['id']]);
    $figures = array_values(array_filter(array_map('optelya_study_proof', [...array_map('optelya_study', $solution['proofs']), ...$studies])));

    return [
        'vendors' => [optelya_catalog()['vendors'][$solution['vendor']]['title'] ?? ''],
        'title' => $solution['title'],
        'text' => $solution['card_text'],
        'proof' => OptelyaCatalog::proofLine($figures, count($studies), optelya_label_text(OptelyaLabel::ProofStudies), optelya_label_text(OptelyaLabel::ProofStudiesLabel)),
        'link' => optelya_view_link($solution, OptelyaPostType::Solution),
        'filters' => array_filter([OptelyaCatalog::ALL_ISSUES, $solution['issue']]),
    ];
}

/**
 * Pills of the published industries among these IDs, linked to their page.
 *
 * @param list<int> $industryIds
 * @return list<array{label: string, url: string, target: string}>
 */
function optelya_industry_links(array $industryIds): array
{
    $industries = optelya_catalog()['industries'];

    return array_map(
        static fn(int $id): array => optelya_card_link($industries[$id]['title'], OptelyaPostType::Industry, $industries[$id]['url']),
        array_values(array_filter($industryIds, static fn(int $id): bool => isset($industries[$id]))),
    );
}

/**
 * A vendor as a card: its positioning, its products, its seniority.
 *
 * @return array<string, mixed>
 */
function optelya_vendor_card(array $vendor): array
{
    return [
        'title' => $vendor['title'],
        'text' => $vendor['tagline'],
        'products' => optelya_products(array_column(optelya_solutions_of($vendor['id']), 'id')),
        'source' => $vendor['since'],
        /* translators: %s: vendor name */
        'link' => optelya_card_link(optelya_label(OptelyaLabel::Discover, ['nom' => $vendor['title']]), OptelyaPostType::Vendor, $vendor['url']),
    ];
}

/**
 * A sector as a card: its phrase, its applications, the figure of its study.
 *
 * @return array<string, mixed>
 */
function optelya_industry_card(array $industry): array
{
    return [
        'title' => $industry['title'],
        'text' => $industry['card_text'],
        'products' => $industry['card_examples'],
        'proof' => optelya_study_proof(optelya_study($industry['card_proof'])),
        'link' => optelya_view_link($industry, OptelyaPostType::Industry),
    ];
}

/**
 * The other published solutions of the same vendor, as cards
 * (components/card.php), without vendor label: the heading names it.
 *
 * @return array{cards: list<array<string, mixed>>, count: int}
 */
function optelya_other_solutions(int $solutionId, int $vendorId): array
{
    $others = array_values(array_filter(optelya_solutions_of($vendorId), static fn(array $solution): bool => $solution['id'] !== $solutionId));

    return [
        'cards' => array_map(static fn(array $solution): array => [
            'title' => $solution['title'],
            'text' => $solution['card_text'],
            'link' => optelya_view_link($solution, OptelyaPostType::Solution),
        ], array_slice($others, 0, OPTELYA_ROW_OF_CARDS)),
        'count' => count($others),
    ];
}

/* Texts written once in the catalogue settings (OptelyaCatalogSetting). */

function optelya_catalog_option(OptelyaCatalogSetting|OptelyaPageText $setting): mixed
{
    return $setting instanceof OptelyaPageText ? optelya_field($setting->value, optelya_list_page_id($setting->list())) : optelya_field($setting->value, 'option');
}

function optelya_catalog_text(OptelyaCatalogSetting|OptelyaPageText $setting): string
{
    return optelya_text(optelya_catalog_option($setting));
}

/**
 * Title and intro of a section (part « titre de section »), « {nom} » and
 * « {éditeur} » replaced by the names of the page and of its vendor.
 *
 * @return array{title: string, intro: string}
 */
function optelya_heading(OptelyaCatalogSetting|OptelyaPageText $setting, string $name = '', string $vendor = ''): array
{
    return optelya_heading_of(optelya_catalog_option($setting), $name, $vendor);
}

/**
 * Title and intro of a section from its stored value (part « titre de
 * section »), « {nom} » and « {éditeur} » replaced.
 *
 * @return array{title: string, intro: string}
 */
function optelya_heading_of(mixed $value, string $name = '', string $vendor = ''): array
{
    $heading = (array) $value;

    return [
        'title' => OptelyaCatalog::withName(optelya_text($heading['title'] ?? ''), $name, $vendor),
        'intro' => OptelyaCatalog::withName(optelya_text($heading['intro'] ?? ''), $name, $vendor),
    ];
}

/**
 * A link written in the settings: aimed at the homepage's contact block, it
 * opens the page's own (every list and page of the catalogue has one).
 *
 * @return array{label: string, url: string, target: string}
 */
function optelya_local_link(mixed $value): array
{
    $link = optelya_link($value);
    $link['url'] = OptelyaCatalog::localAnchor($link['url'], OptelyaSection::Contact->value, true);

    return $link;
}

/**
 * Head of a list page (part « en-tête de liste »), as components/hero.php
 * takes it. The buttons aimed at the homepage's contact block open the page's.
 *
 * @return array<string, mixed>
 */
function optelya_page_head(OptelyaCatalogSetting|OptelyaPageText $setting): array
{
    $head = optelya_hero_head((array) optelya_catalog_option($setting), 'optelya_local_link');
    $list = $setting instanceof OptelyaPageText ? $setting->list() : null;
    // « {n} études de cas » on the page and in its title alike.
    $head['title'] = $list === null ? $head['title'] : OptelyaLabel::fill($head['title'], ['n' => count(optelya_catalog()[$list->catalogKey()])]);

    return $head;
}

/**
 * A part « en-tête de liste » as components/hero.php takes it, its links
 * read by $link.
 *
 * @param callable(mixed): array{label: string, url: string, target: string} $link
 *
 * @return array<string, mixed>
 */
function optelya_hero_head(array $head, callable $link): array
{
    return [
        'eyebrow' => optelya_text($head['eyebrow'] ?? ''),
        'title' => optelya_text($head['title'] ?? ''),
        'lead' => optelya_text($head['lead'] ?? ''),
        'primary' => $link($head['primary_link'] ?? null),
        'secondary' => $link($head['secondary_link'] ?? null),
    ];
}

/**
 * Help line and pills (part « bandeau d'aide »), as components/sectors-band.php
 * takes them.
 *
 * @return array<string, mixed>
 */
function optelya_band(OptelyaCatalogSetting|OptelyaPageText $setting): array
{
    $band = (array) optelya_catalog_option($setting);

    return [
        'help_text' => optelya_text($band['help_text'] ?? ''),
        'help_link' => optelya_local_link($band['help_link'] ?? null),
        'label' => optelya_text($band['label'] ?? ''),
        'links' => array_map(static fn(array $row): array => optelya_link($row['link'] ?? null), optelya_rows($band['links'] ?? null)),
    ];
}

/**
 * The visual of a page's head (part « visuel »), its placeholder until one is
 * chosen.
 *
 * @return array{poster_id: int, caption: string, placeholder_label: string, placeholder_text: string}
 */
function optelya_head_media(int $postId, string $placeholderLabel, string $placeholderText): array
{
    return [
        'poster_id' => optelya_attachment_id(optelya_field('visual', $postId)),
        'caption' => optelya_text(optelya_field('visual_caption', $postId)),
        'placeholder_label' => $placeholderLabel,
        'placeholder_text' => $placeholderText,
    ];
}

/**
 * The demonstration video of a block (part « vidéo »), as
 * components/video-card.php takes it; null without a video.
 *
 * @param array<string, mixed> $block
 * @return array<string, string>|null
 */
function optelya_video(array $block, string $name): ?array
{
    $videoId = optelya_attachment_id($block['video_file'] ?? null);

    if ($videoId <= 0) {
        return null;
    }

    return [
        'video_url' => (string) wp_get_attachment_url($videoId),
        'poster_url' => (string) wp_get_attachment_image_url(optelya_attachment_id($block['video_poster'] ?? null), 'large'),
        'captions_url' => (string) wp_get_attachment_url(optelya_attachment_id($block['video_captions'] ?? null)),
        /* translators: %s: product or vendor name */
        'title' => optelya_label(OptelyaLabel::VideoPlay, ['nom' => $name]),
        /* translators: %s: product or vendor name */
        'player_label' => sprintf(__('Vidéo de démonstration %s', 'optelya'), $name),
        'meta' => implode(' · ', array_filter([optelya_text($block['video_duration'] ?? ''), optelya_label(OptelyaLabel::VideoSubtitles)])),
        'transcript' => optelya_text($block['video_transcript'] ?? ''),
    ];
}

/**
 * Background of the sections of a page: every other section shown sits on the
 * band, whatever optional section is left out.
 *
 * @return Closure(): string
 */
function optelya_section_classes(bool $startOnBand = false): Closure
{
    $isBand = $startOnBand;

    return static function () use (&$isBand): string {
        $class = 'section' . ($isBand ? ' section--band' : '');
        $isBand = ! $isBand;

        return $class;
    };
}

/**
 * Panels by reader (components/reader-panels.php) from their repeater: the
 * homepage's section, and the « Ce qu'Optelya ajoute » block of a vendor or
 * solution page.
 *
 * @return list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}>
 */
function optelya_reader_panels(mixed $value): array
{
    return OptelyaCatalog::filledPanels(array_map(static fn(array $panel): array => [
        'reader' => optelya_text($panel['reader'] ?? ''),
        'is_dark' => ! empty($panel['is_dark']),
        'items' => optelya_title_text_rows($panel['items'] ?? null),
    ], optelya_rows($value)));
}

/**
 * The panels of a « Ce qu'Optelya ajoute » block, the vendor's seniority
 * added to the dark one. A solution writes its own (5.0.0): it no longer
 * shows its vendor's.
 *
 * @param array<string, mixed> $block
 * @return list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}>
 */
function optelya_readers(array $block, int $vendorId): array
{
    return OptelyaCatalog::readersWithVendor(optelya_reader_panels($block['readers'] ?? null), optelya_text(optelya_field('since', $vendorId)), optelya_label_text(OptelyaLabel::Established));
}

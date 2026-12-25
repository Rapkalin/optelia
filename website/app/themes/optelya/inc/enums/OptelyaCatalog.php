<?php

/**
 * Catalogue rules that need no WordPress. PURE, hence tests/Unit/CatalogTest.php.
 * The glue is inc/catalog.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

final class OptelyaCatalog
{
    /** A product without a figured study still shows its weight from this many studies on. */
    public const STUDIES_SHOWN_FROM = 3;

    /** « −25 à −35 % » is a figure; anything longer is a sentence, too big in the size of a figure. */
    private const int FIGURE_LENGTH = 12;

    public static function isShortFigure(string $figure): bool
    {
        return mb_strlen($figure) <= self::FIGURE_LENGTH;
    }

    /** Value of the « all » filter of the solutions list, and its address parameter (?enjeu=…). */
    public const ALL_ISSUES = 'tous';
    public const ISSUE_PARAMETER = 'enjeu';

    /** Stand for the name of the page, and of its vendor, in a text written once for every page. */
    public const NAME_TOKEN = '{nom}';
    public const VENDOR_TOKEN = '{éditeur}';

    public static function withName(string $text, string $name, string $vendor = ''): string
    {
        return str_replace([self::NAME_TOKEN, self::VENDOR_TOKEN], [$name, $vendor], $text);
    }

    public const STUDIES_PER_PAGE = 12;

    /**
     * The studies that pass every filter (0 or '': not filtered), figured
     * ones first. A search keeps the studies holding each of its words.
     *
     * @template TStudy of array{figure: string, industry: int, solutions: list<int>, issues: list<string>, search: string}
     * @param array<int, TStudy> $studies
     * @return list<TStudy>
     */
    public static function matchingStudies(array $studies, int $industryId, int $solutionId, string $issue, string $search): array
    {
        $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $matches = array_filter($studies, static fn(array $study): bool => ($industryId === 0 || $study['industry'] === $industryId)
            && ($solutionId === 0 || in_array($solutionId, $study['solutions'], true))
            && ($issue === '' || in_array($issue, $study['issues'], true))
            && array_filter($words, static fn(string $word): bool => ! str_contains($study['search'], $word)) === []);

        return [
            ...array_filter($matches, static fn(array $study): bool => $study['figure'] !== ''),
            ...array_filter($matches, static fn(array $study): bool => $study['figure'] === ''),
        ];
    }

    /**
     * How many studies cite each value of a field (an industry, a solution),
     * the most cited first.
     *
     * @param array<array-key, array<string, mixed>> $studies
     * @return array<int|string, int>
     */
    public static function citations(array $studies, string $field): array
    {
        $counts = [];

        foreach ($studies as $study) {
            foreach (array_filter((array) $study[$field]) as $value) {
                $counts[$value] = ($counts[$value] ?? 0) + 1;
            }
        }

        arsort($counts);

        return $counts;
    }

    /**
     * Number of pages of a list of $count studies: 1 at least.
     */
    public static function studyPages(int $count): int
    {
        return max(1, (int) ceil($count / self::STUDIES_PER_PAGE));
    }

    /**
     * The studies closest to one: those of its industry first, then those of
     * its solutions, each in catalogue order; never itself.
     *
     * @template TStudy of array{id: int, industry: int, solutions: list<int>}
     * @param array<int, TStudy> $studies
     * @param list<int>          $solutionIds
     * @return list<TStudy>
     */
    public static function closestStudies(array $studies, int $studyId, int $industryId, array $solutionIds, int $limit): array
    {
        $others = array_filter($studies, static fn(array $study): bool => $study['id'] !== $studyId);
        $sameIndustry = array_filter($others, static fn(array $study): bool => $industryId > 0 && $study['industry'] === $industryId);
        $sameSolutions = array_filter($others, static fn(array $study): bool => array_intersect($study['solutions'], $solutionIds) !== []);

        return array_slice(array_values($sameIndustry + $sameSolutions), 0, $limit);
    }

    /**
     * The proof line of a product card: the figure of its first figured study,
     * otherwise its number of studies when it says something (3 or more).
     *
     * @param list<array{figure: string, label: string}> $figures Figured studies, in order.
     * @return array{figure: string, label: string}|null
     */
    public static function proofLine(array $figures, int $count, ?string $studies = null, ?string $label = null): ?array
    {
        if ($figures !== []) {
            return $figures[0];
        }

        return $count >= self::STUDIES_SHOWN_FROM ? [
            'figure' => OptelyaLabel::fill($studies ?? OptelyaLabel::ProofStudies->default(), ['n' => $count]),
            'label' => $label ?? OptelyaLabel::ProofStudiesLabel->default(),
        ] : null;
    }

    /**
     * Link from an issue's block to the vendor page that compares its tools:
     * only when every product of the issue comes from that one vendor, and
     * there are several to compare.
     *
     * @param list<string> $vendors Vendor of each product of the issue.
     */
    public static function compareLabel(array $vendors, ?string $label = null): string
    {
        $distinct = array_values(array_unique($vendors));

        return count($vendors) > 1 && count($distinct) === 1 && $distinct[0] !== ''
            ? OptelyaLabel::fill($label ?? OptelyaLabel::Compare->default(), ['n' => count($vendors), 'éditeur' => $distinct[0]])
            : '';
    }

    /**
     * « 1 solution », « 8 solutions »: French plural, from 2 on.
     */
    public static function solutionsCount(int $count, ?string $one = null, ?string $many = null): string
    {
        return OptelyaLabel::fill($count > 1 ? $many ?? OptelyaLabel::CountMany->default() : $one ?? OptelyaLabel::CountOne->default(), ['n' => $count]);
    }

    /**
     * Issues in the order chosen in the admin, then by name.
     *
     * @param list<array{slug: string, name: string, order: int}> $issues
     * @return list<array{slug: string, name: string, order: int}>
     */
    public static function sortIssues(array $issues): array
    {
        usort($issues, static fn(array $a, array $b): int => [$a['order'], $a['name']] <=> [$b['order'], $b['name']]);

        return $issues;
    }

    /**
     * Label of the link to every study of a product; '' when the cards shown
     * already are all of them: never « 0 étude » (zoning v2, decision 11), and
     * no « see all » repeating the only card (decision of 20/11/2026).
     */
    public static function studiesLabel(int $count, string $product, int $shown = 0, ?string $one = null, ?string $many = null): string
    {
        return match (true) {
            $count < 1, $count <= $shown => '',
            $count === 1 => OptelyaLabel::fill($one ?? OptelyaLabel::StudiesOne->default(), ['nom' => $product]),
            default => OptelyaLabel::fill($many ?? OptelyaLabel::StudiesMany->default(), ['n' => $count, 'nom' => $product]),
        };
    }

    /**
     * Label of the link to every solution of a vendor, under a few of them;
     * '' when the cards shown already are all of them.
     */
    public static function solutionsLabel(int $count, string $vendor, int $shown, ?string $label = null): string
    {
        return $count > $shown ? OptelyaLabel::fill($label ?? OptelyaLabel::OthersAll->default(), ['n' => $count, 'éditeur' => $vendor]) : '';
    }

    /**
     * The section anchors of a block not yet used on the page, the others
     * dropped: several blocks may target the same one (#etudes).
     *
     * @param list<string> $seen anchors already on the page, completed
     */
    public static function firstAnchors(string $html, array &$seen): string
    {
        return (string) preg_replace_callback('/(<section\b[^>]*?)\s+id="([^"]*)"/', static function (array $match) use (&$seen): string {
            if (in_array($match[2], $seen, true)) {
                return $match[1];
            }

            $seen[] = $match[2];

            return $match[0];
        }, $html);
    }

    /**
     * A link to a section of the homepage (`…/#expert`) kept on the current
     * page when it has that section too: the header button then opens the
     * page's own contact block.
     */
    public static function localAnchor(string $url, string $anchor, bool $pageHasIt): string
    {
        return $pageHasIt && parse_url($url, PHP_URL_FRAGMENT) === $anchor ? '#' . $anchor : $url;
    }

    /**
     * Vendors of the products a text names (« Optimus · CETOL 6σ »), in the
     * order the products appear, each once: the labels of a card.
     *
     * @param array<string, string> $vendorOfProduct Product name => vendor name.
     * @return list<string>
     */
    public static function vendorsNamedIn(string $text, array $vendorOfProduct): array
    {
        $found = [];

        foreach ($vendorOfProduct as $product => $vendor) {
            $position = $product === '' ? false : mb_strpos($text, $product);

            if ($position !== false) {
                $found[] = [$position, $vendor];
            }
        }

        usort($found, static fn(array $a, array $b): int => $a[0] <=> $b[0]);

        return array_values(array_unique(array_column($found, 1)));
    }

    /**
     * Every field of a panel is optional: an empty contribution (a row added
     * then left blank) shows nothing — no empty heading, no empty line.
     *
     * @param list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}> $panels
     *
     * @return list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}>
     */
    public static function filledPanels(array $panels): array
    {
        $panels = array_map(static fn(array $panel): array => array_merge($panel, [
            'items' => array_values(array_filter(
                $panel['items'],
                static fn(array $item): bool => $item['title'] !== '' || $item['text'] !== '',
            )),
        ]), $panels);

        return array_values(array_filter(
            $panels,
            static fn(array $panel): bool => $panel['reader'] !== '' || $panel['items'] !== [],
        ));
    }

    /**
     * The reader panels of a vendor or solution page, with the vendor's
     * seniority second in the first dark panel (the technical director's), as
     * in the mockup.
     *
     * @param list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}> $panels
     *
     * @return list<array{reader: string, is_dark: bool, items: list<array{title: string, text: string}>}>
     */
    public static function readersWithVendor(array $panels, string $since, ?string $title = null): array
    {
        if ($since === '') {
            return $panels;
        }

        foreach ($panels as $index => $panel) {
            if ($panel['is_dark']) {
                array_splice($panels[$index]['items'], 1, 0, [['title' => $title ?? OptelyaLabel::Established->default(), 'text' => $since]]);

                return $panels;
            }
        }

        return $panels;
    }
}

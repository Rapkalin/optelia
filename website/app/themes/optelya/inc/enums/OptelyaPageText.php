<?php

/**
 * Texts written on each page since 5.0.0: the name of the setting they were
 * shared in until then (Solutions, Industries and Événements → Réglages),
 * read once by the migration (inc/page-texts.php), and the key of their
 * default text (inc/seed-catalog-pages-data.php).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaPageText: string
{
    // Solution and vendor pages, each in its blocks.
    case ReadersTitle = 'readers_title';
    case ProofsHeading = 'proofs_heading';
    case DemoHeading = 'demo_heading';

    // Solution page.
    case SolutionProofsLink = 'solution_proofs_link';
    case SolutionBenefits = 'solution_benefits';
    case SolutionSectorsLabel = 'solution_sectors_label';
    case SolutionOthers = 'solution_others';
    case SolutionDetails = 'solution_details';
    case SolutionDatasheetLink = 'solution_datasheet_link';
    case SolutionContactTitle = 'solution_contact_title';

    // Solutions list.
    case SolutionsHead = 'solutions_head';
    case SolutionsBand = 'solutions_band';
    case SolutionsFilterLabel = 'solutions_filter_label';
    case SolutionsAll = 'solutions_all';
    case SolutionsVendors = 'solutions_vendors';
    case SolutionsContactTitle = 'solutions_contact_title';

    // Vendor page.
    case VendorToolsLink = 'vendor_tools_link';
    case VendorTools = 'vendor_tools';
    case VendorContactTitle = 'vendor_contact_title';

    // Industries list.
    case IndustriesHead = 'industries_head';
    case IndustriesChoose = 'industries_choose';
    case IndustriesBand = 'industries_band';
    case IndustriesContactTitle = 'industries_contact_title';

    // Industry page.
    case IndustryStudiesLink = 'industry_studies_link';
    case IndustryNearLink = 'industry_near_link';
    case IndustryIssues = 'industry_issues';
    case IndustryFigures = 'industry_figures';
    case IndustryStudies = 'industry_studies';
    case IndustryContactTitle = 'industry_contact_title';

    // Study page.
    case StudyStory = 'study_story';
    case StudyInsight = 'study_insight';
    case StudyDetails = 'study_details';
    case StudyDocumentHelp = 'study_document_help';
    case StudyDocumentLabel = 'study_document_label';
    case StudyOthers = 'study_others';
    case StudyContactTitle = 'study_contact_title';

    // Case studies list.
    case StudiesHead = 'studies_head';
    case StudiesEmpty = 'studies_empty';
    case StudiesContactTitle = 'studies_contact_title';

    // Agenda and all events.
    case EventsHead = 'events_head';
    case EventsUpcoming = 'events_upcoming';
    case EventsEmpty = 'events_empty';
    case EventsPast = 'events_past';
    case EventsAllLink = 'events_all_link';
    case EventsContactTitle = 'events_contact_title';
    case AllEventsHead = 'all_events_head';

    /**
     * Where each text of a page of $type is written: a field of a block
     * (`block`), or of the page itself (`block` empty).
     *
     * @return list<array{block: string, field: string, text: self}>
     */
    public static function targets(OptelyaPostType $type): array
    {
        $at = static fn(string $block, string $field, self $text): array => ['block' => $block, 'field' => $field, 'text' => $text];

        return match ($type) {
            OptelyaPostType::Solution => [
                $at('', 'secondary_label', self::SolutionProofsLink),
                $at('benefits', 'heading', self::SolutionBenefits),
                $at('demo', 'heading', self::DemoHeading),
                $at('proofs', 'heading', self::ProofsHeading),
                $at('proofs', 'sectors_label', self::SolutionSectorsLabel),
                $at('others', 'heading', self::SolutionOthers),
                $at('readers', 'readers_title', self::ReadersTitle),
                $at('details', 'heading', self::SolutionDetails),
                $at('details', 'datasheet_label', self::SolutionDatasheetLink),
                $at('contact', 'contact', self::SolutionContactTitle),
            ],
            OptelyaPostType::Vendor => [
                $at('', 'tools_link', self::VendorToolsLink),
                $at('tools', 'heading', self::VendorTools),
                $at('figures', 'heading', self::ProofsHeading),
                $at('demo', 'heading', self::DemoHeading),
                $at('readers', 'readers_title', self::ReadersTitle),
                $at('contact', 'contact', self::VendorContactTitle),
            ],
            OptelyaPostType::Industry => [
                $at('', 'studies_link', self::IndustryStudiesLink),
                $at('', 'near_link', self::IndustryNearLink),
                $at('answers', 'heading', self::IndustryIssues),
                $at('figures', 'heading', self::IndustryFigures),
                $at('studies', 'heading', self::IndustryStudies),
                $at('contact', 'contact', self::IndustryContactTitle),
            ],
            OptelyaPostType::Study => [
                $at('story', 'heading', self::StudyStory),
                $at('insight', 'heading', self::StudyInsight),
                $at('details', 'heading', self::StudyDetails),
                $at('document', 'help_text', self::StudyDocumentHelp),
                $at('document', 'pdf_label', self::StudyDocumentLabel),
                $at('others', 'heading', self::StudyOthers),
                $at('contact', 'contact', self::StudyContactTitle),
            ],
            default => [],
        };
    }

    /**
     * The texts of the solution, vendor, industry and study pages.
     *
     * @return list<self>
     */
    public static function fiches(): array
    {
        $texts = [];

        foreach ([OptelyaPostType::Solution, OptelyaPostType::Vendor, OptelyaPostType::Industry, OptelyaPostType::Study] as $type) {
            $texts = [...$texts, ...array_column(self::targets($type), 'text')];
        }

        return array_values(array_unique($texts, SORT_REGULAR));
    }

    /**
     * The list whose page carries this text, if it is a list's.
     */
    public function list(): ?OptelyaPostType
    {
        return match (true) {
            str_starts_with($this->value, 'solutions_') => OptelyaPostType::Solution,
            str_starts_with($this->value, 'industries_') => OptelyaPostType::Industry,
            str_starts_with($this->value, 'studies_') => OptelyaPostType::Study,
            str_starts_with($this->value, 'events_'), $this === self::AllEventsHead => OptelyaPostType::Event,
            default => null,
        };
    }

    /**
     * The lists that have a page of their texts.
     *
     * @return list<OptelyaPostType>
     */
    public static function lists(): array
    {
        return array_values(array_unique(array_filter(array_map(static fn(self $text): ?OptelyaPostType => $text->list(), self::cases())), SORT_REGULAR));
    }

    /**
     * The texts of a list's page.
     *
     * @return list<self>
     */
    public static function ofList(OptelyaPostType $type): array
    {
        return array_values(array_filter(self::cases(), static fn(self $text): bool => $text->list() === $type));
    }

    /**
     * The title of a contact block, written with its intro, steps and notice.
     */
    public function isContactTitle(): bool
    {
        return str_ends_with($this->value, '_contact_title');
    }

    /**
     * Head of a content type's list, if it has one.
     */
    public static function listHead(OptelyaPostType $type): ?self
    {
        return match ($type) {
            OptelyaPostType::Solution => self::SolutionsHead,
            OptelyaPostType::Industry => self::IndustriesHead,
            OptelyaPostType::Study => self::StudiesHead,
            OptelyaPostType::Event => self::EventsHead,
            default => null,
        };
    }
}

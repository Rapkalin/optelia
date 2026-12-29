<?php

/**
 * Blocks of a flexible page (template G7): every block of the other pages,
 * taken with its fields from the page it comes from (`origin`), in the order
 * of the « Ajouter un bloc » menu. A block showing the data of a content (the
 * proofs of a solution, the tools of a vendor) asks which one (`source`).
 * Value: `<origin>__<layout>`, the homepage's origin being `home`.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaFlexibleBlock: string
{
    public const RULE = 'optelya_page_flexible';
    public const FIELD_KEY = 'field_optelya_page_flexible_sections';
    public const SOURCE_FIELD = 'source_post';
    private const HOME = 'home';
    private const SEPARATOR = '__';

    case Text = 'event__text';
    case MediaText = 'event__media_text';
    case Videos = 'event__videos';
    case Gallery = 'event__gallery';
    case Demo = 'solution__demo';
    case Insight = 'study__insight';
    case Issues = 'home__issues';
    case Benefits = 'solution__benefits';
    case ReaderBenefits = 'home__benefits';
    case Readers = 'solution__readers';
    case Answers = 'industry__answers';
    case Story = 'study__story';
    case Details = 'solution__details';
    case Results = 'home__results';
    case References = 'home__references';
    case Proofs = 'solution__proofs';
    case VendorFigures = 'vendor__figures';
    case IndustryFigures = 'industry__figures';
    case IndustryStudies = 'industry__studies';
    case OtherStudies = 'study__others';
    case Document = 'study__document';
    case Tools = 'vendor__tools';
    case OtherSolutions = 'solution__others';
    case Contact = 'solution__contact';

    /**
     * The type whose page the block comes from; null for the homepage.
     */
    public function origin(): ?OptelyaPostType
    {
        $origin = explode(self::SEPARATOR, $this->value)[0];

        return $origin === self::HOME ? null : OptelyaPostType::from('optelya_' . $origin);
    }

    public function layout(): string
    {
        return explode(self::SEPARATOR, $this->value)[1];
    }

    /**
     * Key of the flexible content field the block is taken from.
     */
    public function originFieldKey(): string
    {
        return $this->origin()?->fieldKey('sections') ?? 'field_optelya_home_sections';
    }

    public function category(): OptelyaFlexibleCategory
    {
        return match ($this) {
            self::Text, self::MediaText, self::Videos, self::Gallery, self::Demo, self::Insight => OptelyaFlexibleCategory::Media,
            self::Issues, self::Benefits, self::ReaderBenefits, self::Readers, self::Answers, self::Story, self::Details => OptelyaFlexibleCategory::Arguments,
            self::Results, self::References, self::Proofs, self::VendorFigures, self::IndustryFigures, self::IndustryStudies, self::OtherStudies, self::Document => OptelyaFlexibleCategory::Proofs,
            self::Tools, self::OtherSolutions => OptelyaFlexibleCategory::Catalog,
            self::Contact => OptelyaFlexibleCategory::Contact,
        };
    }

    /**
     * Type of the content whose data the block shows, chosen on the block;
     * null when the block shows only what is written in it.
     */
    public function source(): ?OptelyaPostType
    {
        return match ($this) {
            self::Proofs, self::OtherSolutions => OptelyaPostType::Solution,
            self::Tools, self::VendorFigures => OptelyaPostType::Vendor,
            self::IndustryFigures, self::IndustryStudies => OptelyaPostType::Industry,
            self::Story, self::Document, self::OtherStudies => OptelyaPostType::Study,
            default => null,
        };
    }

    public function layoutKey(): string
    {
        return 'layout_optelya_page_flexible_' . $this->value;
    }

    public function sourceKey(): string
    {
        return 'field_optelya_page_flexible_' . $this->value . '_' . self::SOURCE_FIELD;
    }

    /**
     * Name in the menu: its category first, then the content it needs. The
     * issues of an industry are plain cards elsewhere, named for what they do.
     */
    public function label(string $label): string
    {
        $label = $this === self::Answers ? __('Cartes titre et texte (comme les enjeux d’une industrie)', 'optelya') : $label;
        $source = $this->source();

        return $this->category()->label() . ' · ' . $label . ($source !== null ? ' (' . mb_strtolower($source->singular()) . ')' : '');
    }
}

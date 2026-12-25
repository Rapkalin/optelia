<?php

/**
 * Content types of the catalogue — single source of their keys, addresses and
 * labels. See readme/contribution.md.
 *
 * Their rights are those of pages (`capability_type => page`): a contributor
 * manages their own, an editor all of them (inc/roles.php).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaPostType: string
{
    case Solution = 'optelya_solution';
    case Vendor = 'optelya_vendor';
    case Industry = 'optelya_industry';
    case Study = 'optelya_study';
    case Event = 'optelya_event';

    /**
     * Statuses a field linking contents offers: published, and pending review
     * so a fiche can be linked before it is published. Never drafts. On the
     * site, a linked content shows once published (optelya_is_shown()).
     */
    public const array LINKABLE_STATUSES = ['publish', 'pending'];

    /** Every content written in the admin, the bin left out. */
    public const array ADMIN_STATUSES = ['publish', 'future', 'draft', 'pending', 'private'];

    /** In the address of a list, its preview (optelya_is_list_preview()). */
    public const string PREVIEW_PARAMETER = 'apercu';

    /**
     * Address of the content: /solutions/optimus/.
     */
    public function slug(): string
    {
        return match ($this) {
            self::Solution => 'solutions',
            self::Vendor => 'editeurs',
            self::Industry => 'industries',
            self::Study => 'etudes-de-cas',
            self::Event => 'evenements',
        };
    }

    /**
     * Name in the keys of its fields (`field_optelya_solution_…`) and in the
     * folder of its block templates (layouts/solution/).
     */
    public function fieldPrefix(): string
    {
        return strtolower($this->name);
    }

    public function fieldKey(string $name): string
    {
        return 'field_optelya_' . $this->fieldPrefix() . '_' . $name;
    }

    /**
     * The vendors are reached from the solutions: no list of their own.
     */
    public function hasArchive(): bool
    {
        return $this !== self::Vendor;
    }

    /**
     * Key of the type's entries in the cached catalogue (optelya_catalog()).
     */
    public function catalogKey(): string
    {
        return match ($this) {
            self::Solution => 'solutions',
            self::Vendor => 'vendors',
            self::Industry => 'industries',
            self::Study => 'studies',
            self::Event => 'events',
        };
    }

    public function singular(): string
    {
        return match ($this) {
            self::Solution => __('Solution', 'optelya'),
            self::Vendor => __('Éditeur', 'optelya'),
            self::Industry => __('Industrie', 'optelya'),
            self::Study => __('Étude de cas', 'optelya'),
            self::Event => __('Événement', 'optelya'),
        };
    }

    public function plural(): string
    {
        return match ($this) {
            self::Solution => __('Solutions', 'optelya'),
            self::Vendor => __('Éditeurs', 'optelya'),
            self::Industry => __('Industries', 'optelya'),
            self::Study => __('Études de cas', 'optelya'),
            self::Event => __('Événements', 'optelya'),
        };
    }

    public function menuIcon(): string
    {
        return match ($this) {
            self::Solution => 'dashicons-admin-tools',
            self::Vendor => 'dashicons-building',
            self::Industry => 'dashicons-admin-site-alt3',
            self::Study => 'dashicons-chart-line',
            self::Event => 'dashicons-calendar-alt',
        };
    }

    /**
     * Whether every type a linking field offers is one of these.
     *
     * @param array<mixed> $postTypes
     */
    public static function areAll(array $postTypes): bool
    {
        return $postTypes !== [] && array_diff($postTypes, array_column(self::cases(), 'value')) === [];
    }

    /**
     * Status of a content, beside its name in a linking field.
     */
    public static function statusLabel(string $status): string
    {
        return $status === 'publish' ? __('Publié', 'optelya') : __('En attente de relecture', 'optelya');
    }
}

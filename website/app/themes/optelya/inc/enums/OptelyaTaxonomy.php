<?php

/**
 * Taxonomies of the catalogue. The issues (« Optimiser et automatiser »…) order
 * the solutions archive and the menu; a solution belongs to one of them.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaTaxonomy: string
{
    case Issue = 'optelya_issue';
    /** Labels of an event (« Gratuit », « En anglais »): a list kept in the admin, each event picks from it. */
    case EventTag = 'optelya_event_tag';

    /**
     * @return list<OptelyaPostType>
     */
    public function postTypes(): array
    {
        return match ($this) {
            self::Issue => [OptelyaPostType::Solution, OptelyaPostType::Study],
            self::EventTag => [OptelyaPostType::Event],
        };
    }

    public function plural(): string
    {
        return match ($this) {
            self::Issue => __('Enjeux', 'optelya'),
            self::EventTag => __('Étiquettes', 'optelya'),
        };
    }

    public function singular(): string
    {
        return match ($this) {
            self::Issue => __('Enjeu', 'optelya'),
            self::EventTag => __('Étiquette', 'optelya'),
        };
    }
}

<?php

/**
 * Filters of the list of studies (template G3): each one a parameter of its
 * address, ?industrie=…&logiciel=…&enjeu=…&recherche=…, so a filtered list
 * can be shared.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaStudyFilter: string
{
    case Industry = 'industrie';
    case Solution = 'logiciel';
    case Issue = 'enjeu';
    case Search = 'recherche';

    public function label(): OptelyaLabel
    {
        return match ($this) {
            self::Industry => OptelyaLabel::FilterIndustry,
            self::Solution => OptelyaLabel::FilterSolution,
            self::Issue => OptelyaLabel::FilterIssue,
            self::Search => OptelyaLabel::FilterSearch,
        };
    }
}

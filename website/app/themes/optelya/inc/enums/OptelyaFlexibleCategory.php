<?php

/**
 * Categories of the blocks of a flexible page, as the « Ajouter un bloc »
 * menu groups them.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaFlexibleCategory: string
{
    case Media = 'media';
    case Arguments = 'arguments';
    case Proofs = 'proofs';
    case Catalog = 'catalog';
    case Contact = 'contact';

    public function label(): string
    {
        return match ($this) {
            self::Media => __('Textes et médias', 'optelya'),
            self::Arguments => __('Arguments', 'optelya'),
            self::Proofs => __('Preuves', 'optelya'),
            self::Catalog => __('Catalogue', 'optelya'),
            self::Contact => __('Contact', 'optelya'),
        };
    }
}

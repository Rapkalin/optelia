<?php

/**
 * The two pages of contact (template G8), pages of Pages created by the theme:
 * the form, and the page reached once a request is sent (decision 16).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaContactPage: string
{
    case Contact = 'contact';
    case Confirmation = 'confirmation';

    public function slug(): string
    {
        return match ($this) {
            self::Contact => 'contact',
            self::Confirmation => 'demande-envoyee',
        };
    }

    public function title(): string
    {
        return match ($this) {
            self::Contact => __('Contact', 'optelya'),
            self::Confirmation => __('Demande envoyée', 'optelya'),
        };
    }

    public function parent(): ?self
    {
        return $this === self::Confirmation ? self::Contact : null;
    }

    /**
     * Its template, at the root of the theme.
     */
    public function template(): string
    {
        return 'page-' . $this->value . '.php';
    }

    /**
     * Value of the rule « Type de page » of its field group.
     */
    public function rule(): string
    {
        return 'optelya_page_' . $this->value;
    }

    /**
     * Its field group, acf-json/group_optelya_page_<value>.json.
     */
    public function fieldKey(string $name): string
    {
        return 'field_optelya_page_' . $this->value . '_' . $name;
    }
}

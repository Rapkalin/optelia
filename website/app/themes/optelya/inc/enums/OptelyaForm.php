<?php

/**
 * The site's two forms: a contact request, and a registration to an event.
 * Same fields, guards and layout (components/contact-block.php); each has its
 * handler — inc/contact.php, inc/registrations.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaForm: string
{
    case Contact = 'optelya_contact';
    case Registration = 'optelya_registration';

    /**
     * @return list<OptelyaContactField>
     */
    public function fields(): array
    {
        return match ($this) {
            self::Contact => [OptelyaContactField::Name, OptelyaContactField::Email, OptelyaContactField::Company, OptelyaContactField::Phone, OptelyaContactField::Project],
            self::Registration => [OptelyaContactField::Name, OptelyaContactField::Email, OptelyaContactField::Company, OptelyaContactField::Role],
        };
    }

    /**
     * The outcome a valid submission ends on; a robot caught by the honeypot
     * is shown the same.
     */
    public function success(): OptelyaContactOutcome
    {
        return match ($this) {
            self::Contact => OptelyaContactOutcome::Sent,
            self::Registration => OptelyaContactOutcome::Registered,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Contact => __('Demande de contact', 'optelya'),
            self::Registration => __('Inscription à l’événement', 'optelya'),
        };
    }

    public function submit(): string
    {
        return match ($this) {
            self::Contact => __('Envoyer ma demande', 'optelya'),
            self::Registration => __('Demander ma place', 'optelya'),
        };
    }
}

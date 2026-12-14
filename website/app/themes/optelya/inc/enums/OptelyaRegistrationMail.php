<?php

/**
 * The e-mails to a registered person (mockup « E-mails des événements »),
 * each written in Événements → Réglages, tab « E-mails ». No text: no
 * e-mail.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaRegistrationMail: string
{
    case Received = 'received';
    case Confirmed = 'confirmed';
    case Reminder = 'reminder';
    case Cancelled = 'cancelled';

    /**
     * What « {…} » an e-mail may hold, and what replaces it.
     */
    public const array PLACEHOLDERS = [
        'participant' => 'Nom de la personne',
        'événement' => 'Titre de l’événement',
        'date' => 'Date et heures',
        'accès' => 'Lien de connexion ou adresse précise',
        'annulation' => 'Lien personnel pour annuler ou ne plus recevoir d’e-mail',
    ];

    /** Its name in the admin (sending a test). */
    public function label(): string
    {
        return match ($this) {
            self::Received => __('Demande reçue', 'optelya'),
            self::Confirmed => __('Place confirmée', 'optelya'),
            self::Reminder => __('Rappel deux jours avant', 'optelya'),
            self::Cancelled => __('Inscription annulée', 'optelya'),
        };
    }

    public function subject(): OptelyaCatalogSetting
    {
        return match ($this) {
            self::Received => OptelyaCatalogSetting::RegistrationMailSubject,
            self::Confirmed => OptelyaCatalogSetting::ConfirmedMailSubject,
            self::Reminder => OptelyaCatalogSetting::ReminderMailSubject,
            self::Cancelled => OptelyaCatalogSetting::CancelledMailSubject,
        };
    }

    public function body(): OptelyaCatalogSetting
    {
        return match ($this) {
            self::Received => OptelyaCatalogSetting::RegistrationMailBody,
            self::Confirmed => OptelyaCatalogSetting::ConfirmedMailBody,
            self::Reminder => OptelyaCatalogSetting::ReminderMailBody,
            self::Cancelled => OptelyaCatalogSetting::CancelledMailBody,
        };
    }
}

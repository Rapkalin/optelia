<?php

/**
 * Where a registration stands: requested, then confirmed by hand by Optelya
 * (decision of 27/11/2026), or cancelled by the person — then in the trash.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaRegistrationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';

    /**
     * Set from the list; a cancellation comes from the person only.
     *
     * @return list<self>
     */
    public static function settable(): array
    {
        return [self::Pending, self::Confirmed];
    }

    public static function of(mixed $value): self
    {
        return is_string($value) ? (self::tryFrom($value) ?? self::Pending) : self::Pending;
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('À confirmer', 'optelya'),
            self::Confirmed => __('Confirmée', 'optelya'),
            self::Cancelled => __('Annulée par la personne', 'optelya'),
        };
    }

    /**
     * The list's action that sets this status.
     */
    public function action(): string
    {
        return 'optelya_' . $this->value;
    }

    public function actionLabel(): string
    {
        return match ($this) {
            self::Pending => __('Remettre à confirmer', 'optelya'),
            self::Confirmed => __('Confirmer la place', 'optelya'),
            self::Cancelled => __('Annuler', 'optelya'),
        };
    }
}

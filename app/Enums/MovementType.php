<?php

namespace App\Enums;

enum MovementType: string
{
    case Entrada = 'entrada';
    case Envio = 'envio';
    case Vitrina = 'vitrina';
    case Vacia = 'vacia';
    case Merma = 'merma';

    public function label(): string
    {
        return match ($this) {
            self::Entrada => 'Entrada en almacén',
            self::Envio => 'Envío a tienda',
            self::Vitrina => 'Paso a vitrina',
            self::Vacia => 'Cubeta vacía',
            self::Merma => 'Merma',
        };
    }

    /** Icono (Tabler Icons) que representa el movimiento en la interfaz. */
    public function icon(): string
    {
        return match ($this) {
            self::Entrada => 'login-2',
            self::Envio => 'truck',
            self::Vitrina => 'ice-cream',
            self::Vacia => 'circle-check',
            self::Merma => 'trash',
        };
    }

    /** Estado en el que queda la cubeta tras el movimiento. */
    public function resultingStatus(): TubStatus
    {
        return match ($this) {
            self::Entrada, self::Envio => TubStatus::Stock,
            self::Vitrina => TubStatus::Vitrina,
            self::Vacia => TubStatus::Vacia,
            self::Merma => TubStatus::Merma,
        };
    }

    public function needsDestination(): bool
    {
        return $this === self::Envio;
    }
}

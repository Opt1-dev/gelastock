<?php

namespace App\Enums;

enum TubStatus: string
{
    case Pendiente = 'pendiente'; // etiquetada, sin entrada en almacén
    case Stock = 'stock';         // cerrada en almacén o en el congelador de una tienda
    case Vitrina = 'vitrina';     // abierta y a la venta
    case Vacia = 'vacia';         // terminada
    case Merma = 'merma';         // desechada (rota, caducada...)

    public function label(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente de entrada',
            self::Stock => 'En stock',
            self::Vitrina => 'En vitrina',
            self::Vacia => 'Vacía',
            self::Merma => 'Merma',
        };
    }

    /** Estados que cuentan como stock disponible. */
    public static function available(): array
    {
        return [self::Stock->value, self::Vitrina->value];
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Vacia, self::Merma], true);
    }
}

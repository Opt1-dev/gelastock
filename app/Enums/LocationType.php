<?php

namespace App\Enums;

enum LocationType: string
{
    case Almacen = 'almacen';
    case Tienda = 'tienda';

    public function label(): string
    {
        return match ($this) {
            self::Almacen => 'Almacén central',
            self::Tienda => 'Tienda',
        };
    }
}

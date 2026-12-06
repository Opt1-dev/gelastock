<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case JefeTurno = 'jefe_turno';
    case Empleado = 'empleado';
    case Almacen = 'almacen';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::JefeTurno => 'Jefe de turno',
            self::Empleado => 'Empleado de tienda',
            self::Almacen => 'Dispositivo de almacén',
        };
    }

    /** Roles que deben estar asociados a una ubicación concreta. */
    public function needsLocation(): bool
    {
        return $this !== self::Admin;
    }
}

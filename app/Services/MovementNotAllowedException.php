<?php

namespace App\Services;

use RuntimeException;

/**
 * Se lanza cuando un movimiento no es válido para el estado actual de la
 * cubeta o para el rol/ubicación del usuario.
 */
class MovementNotAllowedException extends RuntimeException
{
}

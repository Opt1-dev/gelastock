<?php

namespace App\Services;

use App\Enums\MovementType;
use App\Enums\Role;
use App\Enums\TubStatus;
use App\Models\Location;
use App\Models\Movement;
use App\Models\Tub;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Reglas de negocio de los movimientos de una cubeta.
 *
 * Ciclo de vida:
 *   pendiente --entrada--> stock (almacén) --envio--> stock (tienda)
 *   stock (tienda) --vitrina--> vitrina --vacia--> vacia
 *   stock / vitrina --merma--> merma
 */
class TubMovementService
{
    /**
     * Movimientos que el usuario puede hacer ahora mismo con esta cubeta.
     *
     * @return MovementType[]
     */
    public function allowedActions(Tub $tub, User $user): array
    {
        $tub->loadMissing('location');

        $actions = match ($tub->status) {
            TubStatus::Pendiente => [MovementType::Entrada],
            TubStatus::Stock => $tub->location?->isWarehouse()
                ? [MovementType::Envio, MovementType::Merma]
                : [MovementType::Vitrina, MovementType::Merma],
            TubStatus::Vitrina => [MovementType::Vacia, MovementType::Merma],
            default => [],
        };

        return array_values(array_filter(
            $actions,
            fn (MovementType $type) => $this->userCan($user, $tub, $type)
        ));
    }

    /**
     * Comprueba el rol y la ubicación del usuario para un movimiento.
     */
    public function userCan(User $user, Tub $tub, MovementType $type): bool
    {
        // Solo se bloquea si está desactivado explícitamente
        if ($user->active === false) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $inWarehouseFlow = in_array($type, [MovementType::Entrada, MovementType::Envio], true)
            || ($type === MovementType::Merma && $tub->location?->isWarehouse());

        if ($inWarehouseFlow) {
            // Solo el puesto de almacén, y solo en su propio almacén
            return $user->role === Role::Almacen
                && $user->location?->isWarehouse()
                && ($tub->location_id === null || (int) $tub->location_id === (int) $user->location_id);
        }

        // Movimientos de tienda: empleado o jefe de turno de esa misma tienda
        return $user->hasRole(Role::Empleado, Role::JefeTurno)
            && $tub->location_id !== null
            && (int) $tub->location_id === (int) $user->location_id;
    }

    /**
     * Registra un movimiento de forma atómica.
     *
     * @throws MovementNotAllowedException
     */
    public function apply(Tub $tub, User $user, MovementType $type, ?int $destinationId = null, ?string $notes = null): Movement
    {
        return DB::transaction(function () use ($tub, $user, $type, $destinationId, $notes) {
            // Se bloquea la fila para evitar dos escaneos simultáneos de la misma cubeta
            $locked = Tub::with('location')->lockForUpdate()->findOrFail($tub->id);

            if (! in_array($type, $this->allowedActions($locked, $user), true)) {
                throw new MovementNotAllowedException(
                    "No se puede registrar «{$type->label()}» para una cubeta en estado «{$locked->status->label()}»."
                );
            }

            $fromLocationId = $locked->location_id;
            $fromStatus = $locked->status;
            $toLocationId = $this->resolveDestination($locked, $user, $type, $destinationId);

            $locked->update([
                'status' => $type->resultingStatus(),
                'location_id' => $toLocationId,
            ]);

            $movement = Movement::create([
                'tub_id' => $locked->id,
                'user_id' => $user->id,
                'type' => $type,
                'from_location_id' => $fromLocationId,
                'to_location_id' => $toLocationId,
                'from_status' => $fromStatus,
                'to_status' => $type->resultingStatus(),
                'notes' => $notes,
            ]);

            $tub->refresh();

            return $movement;
        });
    }

    private function resolveDestination(Tub $tub, User $user, MovementType $type, ?int $destinationId): ?int
    {
        return match ($type) {
            MovementType::Entrada => $this->warehouseFor($user)->id,
            MovementType::Envio => $this->validStore($destinationId)->id,
            default => $tub->location_id,
        };
    }

    private function warehouseFor(User $user): Location
    {
        if ($user->location?->isWarehouse()) {
            return $user->location;
        }

        return Location::warehouses()->active()->orderBy('id')->first()
            ?? throw new MovementNotAllowedException('No hay ningún almacén activo configurado.');
    }

    private function validStore(?int $destinationId): Location
    {
        $store = $destinationId
            ? Location::stores()->active()->find($destinationId)
            : null;

        return $store ?? throw new MovementNotAllowedException('Selecciona una tienda de destino válida.');
    }
}

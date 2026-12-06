<?php

namespace Database\Seeders;

use App\Enums\LocationType;
use App\Enums\MovementType;
use App\Enums\Role;
use App\Enums\TubStatus;
use App\Models\Batch;
use App\Models\Flavor;
use App\Models\Location;
use App\Models\Tub;
use App\Models\User;
use App\Services\TubMovementService;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba ficticios: un almacén, dos tiendas, sabores, usuarios de
 * cada rol y lotes con cubetas en distintos puntos de su recorrido.
 *
 * Contraseña de todos los usuarios: password
 */
class DatabaseSeeder extends Seeder
{
    public function run(TubMovementService $service): void
    {
        // Ubicaciones
        $almacen = Location::create(['name' => 'Almacén central', 'type' => LocationType::Almacen, 'address' => 'Polígono Store, nave 4 (-20 °C)']);
        $centro = Location::create(['name' => 'Tienda Centro', 'type' => LocationType::Tienda, 'address' => 'Calle Sierpes 12']);
        $nervion = Location::create(['name' => 'Tienda Nervión', 'type' => LocationType::Tienda, 'address' => 'Av. Luis de Morales 3']);

        // Usuarios (uno por rol)
        $admin = User::create(['name' => 'Administración', 'email' => 'admin@gelastock.test', 'password' => 'password', 'role' => Role::Admin]);
        $puesto = User::create(['name' => 'Puesto almacén', 'email' => 'almacen@gelastock.test', 'password' => 'password', 'role' => Role::Almacen, 'location_id' => $almacen->id]);
        $jefe = User::create(['name' => 'Lucía (jefa de turno)', 'email' => 'jefe.centro@gelastock.test', 'password' => 'password', 'role' => Role::JefeTurno, 'location_id' => $centro->id]);
        $empCentro = User::create(['name' => 'Marcos', 'email' => 'empleado.centro@gelastock.test', 'password' => 'password', 'role' => Role::Empleado, 'location_id' => $centro->id]);
        $empNervion = User::create(['name' => 'Carmen', 'email' => 'empleado.nervion@gelastock.test', 'password' => 'password', 'role' => Role::Empleado, 'location_id' => $nervion->id]);

        // Sabores
        $flavors = collect([
            ['Vainilla', 'Leche, huevo', '#F5DEB3', 4],
            ['Chocolate', 'Leche, soja', '#7B3F00', 4],
            ['Fresa', 'Leche', '#F87171', 3],
            ['Pistacho', 'Leche, frutos de cáscara', '#93C572', 8],
            ['Turrón', 'Leche, frutos de cáscara, huevo', '#D2A86E', 2],
            ['Limón', '', '#FDE047', 2],
            ['Stracciatella', 'Leche, soja', '#E7E5E4', 3],
            ['Mango', '', '#FFB347', 2],
        ])->map(fn ($f) => Flavor::create([
            'name' => $f[0], 'allergens' => $f[1] ?: null, 'color' => $f[2], 'min_stock' => $f[3],
        ]));

        // Un lote por sabor con cubetas en distintas fases
        foreach ($flavors as $i => $flavor) {
            $production = today()->subDays(10 - $i);

            $batch = Batch::create([
                'code' => Batch::nextCode($production),
                'flavor_id' => $flavor->id,
                'production_date' => $production,
                'expiry_date' => $production->copy()->addMonths(6),
                'created_by' => $admin->id,
            ]);

            $tubs = collect(range(1, 7))->map(fn () => $batch->tubs()->create([
                'code' => Tub::generateCode(),
                'status' => TubStatus::Pendiente,
            ]));

            // 6 de 7 entran en el almacén (la última queda pendiente)
            $tubs->take(6)->each(fn ($tub) => $service->apply($tub, $puesto, MovementType::Entrada));

            // Envíos: 2 al Centro y 2 a Nervión (o menos si el sabor tiene poco stock mínimo)
            $toCentro = $tubs->slice(0, 2);
            $toNervion = $tubs->slice(2, $flavor->min_stock > 2 ? 2 : 1);

            $toCentro->each(fn ($tub) => $service->apply($tub, $puesto, MovementType::Envio, $centro->id));
            $toNervion->each(fn ($tub) => $service->apply($tub, $puesto, MovementType::Envio, $nervion->id));

            // En cada tienda una cubeta pasa a vitrina
            $service->apply($toCentro->first(), $empCentro, MovementType::Vitrina);
            $service->apply($toNervion->first(), $empNervion, MovementType::Vitrina);

            // Algunos sabores ya se han terminado en el Centro
            if ($i % 3 === 0) {
                $service->apply($toCentro->first(), $jefe, MovementType::Vacia);
            }
        }

        // Una merma de ejemplo en Nervión
        $merma = Tub::where('location_id', $nervion->id)->where('status', TubStatus::Stock)->first();
        if ($merma) {
            $service->apply($merma, $empNervion, MovementType::Merma, notes: 'Cubeta golpeada en el traslado');
        }
    }
}

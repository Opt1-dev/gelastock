<?php

namespace App\Http\Controllers;

use App\Enums\TubStatus;
use App\Models\Flavor;
use App\Models\Location;
use App\Models\Movement;
use App\Models\Tub;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Stock en tiempo real: cubetas disponibles por sabor y ubicación.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // El administrador ve todas las ubicaciones; el resto, solo la suya
        $locations = Location::active()
            ->when(! $user->isAdmin(), fn ($q) => $q->whereKey($user->location_id))
            ->orderBy('type')->orderBy('name')
            ->get();

        $locationIds = $locations->pluck('id');

        // Consulta de agregación: nº de cubetas por sabor, ubicación y estado
        $rows = Tub::query()
            ->join('batches', 'batches.id', '=', 'tubs.batch_id')
            ->whereIn('tubs.status', TubStatus::available())
            ->whereIn('tubs.location_id', $locationIds)
            ->groupBy('batches.flavor_id', 'tubs.location_id', 'tubs.status')
            ->selectRaw('batches.flavor_id, tubs.location_id, tubs.status, COUNT(*) as total')
            ->get();

        // Matriz [flavor_id][location_id][status] => total
        $matrix = [];
        foreach ($rows as $row) {
            $status = $row->status instanceof TubStatus ? $row->status->value : $row->status;
            $matrix[$row->flavor_id][$row->location_id][$status] = (int) $row->total;
        }

        $flavors = Flavor::active()->orderBy('name')->get();

        // Total disponible por sabor (en las ubicaciones visibles)
        $totals = $flavors->mapWithKeys(fn ($flavor) => [
            $flavor->id => collect($matrix[$flavor->id] ?? [])->flatten()->sum(),
        ]);

        // El stock mínimo es una cifra global: siempre se compara con el total de todas las ubicaciones
        $globalTotals = Tub::query()
            ->join('batches', 'batches.id', '=', 'tubs.batch_id')
            ->join('locations', 'locations.id', '=', 'tubs.location_id')
            ->whereIn('tubs.status', TubStatus::available())
            ->where('locations.active', true)
            ->groupBy('batches.flavor_id')
            ->selectRaw('batches.flavor_id, COUNT(*) as total')
            ->pluck('total', 'flavor_id')
            ->map(fn ($total) => (int) $total);

        $lowStock = $flavors->filter(fn ($flavor) => $flavor->min_stock > 0 && ($globalTotals[$flavor->id] ?? 0) < $flavor->min_stock);

        $stats = [
            'stock' => $rows->filter(fn ($r) => $this->statusValue($r->status) === TubStatus::Stock->value)->sum('total'),
            'vitrina' => $rows->filter(fn ($r) => $this->statusValue($r->status) === TubStatus::Vitrina->value)->sum('total'),
            'movements_today' => Movement::whereDate('created_at', today())
                ->when(! $user->isAdmin(), fn ($q) => $q->where(fn ($q) => $q
                    ->where('from_location_id', $user->location_id)
                    ->orWhere('to_location_id', $user->location_id)))
                ->count(),
            'low_stock' => $lowStock->count(),
        ];

        $recentMovements = Movement::with(['tub.batch.flavor', 'user', 'toLocation'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where(fn ($q) => $q
                ->where('from_location_id', $user->location_id)
                ->orWhere('to_location_id', $user->location_id)))
            ->latest('id')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'locations', 'flavors', 'matrix', 'totals', 'globalTotals', 'lowStock', 'stats', 'recentMovements'
        ));
    }

    private function statusValue(mixed $status): string
    {
        return $status instanceof TubStatus ? $status->value : (string) $status;
    }
}

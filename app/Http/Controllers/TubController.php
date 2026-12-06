<?php

namespace App\Http\Controllers;

use App\Enums\TubStatus;
use App\Models\Flavor;
use App\Models\Location;
use App\Models\Tub;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TubController extends Controller
{
    /** Listado de cubetas con filtros. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'location' => ['nullable', 'integer'],
            'flavor' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(TubStatus::class)],
            'code' => ['nullable', 'string', 'max:20'],
        ]);

        $tubs = Tub::with(['batch.flavor', 'location'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('location_id', $user->location_id))
            ->when($filters['location'] ?? null, fn ($q, $v) => $q->where('location_id', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['flavor'] ?? null, fn ($q, $v) => $q->whereHas('batch', fn ($b) => $b->where('flavor_id', $v)))
            ->when($filters['code'] ?? null, fn ($q, $v) => $q->where('code', 'like', '%'.strtoupper($v).'%'))
            ->latest('updated_at')
            ->paginate(25)
            ->withQueryString();

        return view('tubs.index', [
            'tubs' => $tubs,
            'filters' => $filters,
            'locations' => Location::orderBy('name')->get(),
            'flavors' => Flavor::orderBy('name')->get(),
            'statuses' => TubStatus::cases(),
        ]);
    }

    /** Ficha de la cubeta con su trazabilidad completa. */
    public function show(Request $request, Tub $tub): View
    {
        $user = $request->user();

        if (! $user->isAdmin() && $tub->location_id !== null && (int) $tub->location_id !== (int) $user->location_id) {
            abort(403, 'Esta cubeta no está en tu ubicación.');
        }

        $tub->load(['batch.flavor', 'location', 'movements.user', 'movements.fromLocation', 'movements.toLocation']);

        return view('tubs.show', compact('tub'));
    }
}

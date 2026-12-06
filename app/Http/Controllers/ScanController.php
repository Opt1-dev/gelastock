<?php

namespace App\Http\Controllers;

use App\Enums\MovementType;
use App\Models\Location;
use App\Models\Tub;
use App\Services\MovementNotAllowedException;
use App\Services\TubMovementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function __construct(private TubMovementService $movements)
    {
    }

    /** Pantalla de escaneo con la cámara del móvil. */
    public function index(): View
    {
        return view('scan.index');
    }

    /**
     * GET /escanear/cubeta/{code}
     * Devuelve en JSON la información de la cubeta escaneada y las acciones posibles.
     */
    public function lookup(Request $request, string $code): JsonResponse
    {
        $code = strtoupper(trim($code));

        if (! Tub::isTubCode($code)) {
            return response()->json([
                'message' => 'El código leído no corresponde a una cubeta de GelaStock.',
            ], 422);
        }

        $tub = Tub::with(['batch.flavor', 'location'])->where('code', $code)->first();

        if (! $tub) {
            return response()->json(['message' => "No existe ninguna cubeta con el código {$code}."], 404);
        }

        return response()->json($this->payload($tub, $request));
    }

    /**
     * POST /escanear/cubeta/{tub:code}/movimiento
     * Registra el movimiento elegido tras el escaneo.
     */
    public function store(Request $request, Tub $tub): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::enum(MovementType::class)],
            'destination_id' => ['nullable', 'integer', 'exists:locations,id'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $movement = $this->movements->apply(
                $tub,
                $request->user(),
                MovementType::from($data['type']),
                $data['destination_id'] ?? null,
                $data['notes'] ?? null,
            );
        } catch (MovementNotAllowedException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $tub->load(['batch.flavor', 'location']);

        return response()->json([
            'message' => "Registrado: {$movement->type->label()} ({$tub->batch->flavor->name}).",
            ...$this->payload($tub, $request),
        ]);
    }

    private function payload(Tub $tub, Request $request): array
    {
        $actions = $this->movements->allowedActions($tub, $request->user());

        return [
            'tub' => [
                'code' => $tub->code,
                'flavor' => $tub->batch->flavor->name,
                'color' => $tub->batch->flavor->color,
                'allergens' => $tub->batch->flavor->allergenList(),
                'batch' => $tub->batch->code,
                'expiry_date' => $tub->batch->expiry_date->format('d/m/Y'),
                'expired' => $tub->batch->isExpired(),
                'status' => $tub->status->value,
                'status_label' => $tub->status->label(),
                'location' => $tub->location?->name,
                'url' => route('tubs.show', $tub),
            ],
            'actions' => array_map(fn (MovementType $type) => [
                'type' => $type->value,
                'label' => $type->label(),
                'icon' => $type->icon(),
                'needs_destination' => $type->needsDestination(),
            ], $actions),
            'destinations' => collect($actions)->contains(fn ($a) => $a->needsDestination())
                ? Location::stores()->active()->orderBy('name')->get(['id', 'name'])
                : [],
        ];
    }
}

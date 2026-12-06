<?php

namespace App\Http\Controllers;

use App\Enums\TubStatus;
use App\Models\Batch;
use App\Models\Flavor;
use App\Models\Tub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        $batches = Batch::with('flavor')
            ->withCount(['tubs', 'tubs as available_count' => fn ($q) => $q->available()])
            ->latest('production_date')->latest('id')
            ->paginate(20);

        return view('batches.index', compact('batches'));
    }

    public function create(): View
    {
        return view('batches.create', [
            'flavors' => Flavor::active()->orderBy('name')->get(),
        ]);
    }

    /**
     * Crea el lote y sus cubetas (con su código QR) en una única transacción.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'flavor_id' => ['required', 'exists:flavors,id'],
            'production_date' => ['required', 'date', 'before_or_equal:today'],
            'expiry_date' => ['required', 'date', 'after:production_date'],
            'tubs_count' => ['required', 'integer', 'min:1', 'max:60'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'flavor_id' => 'sabor',
            'production_date' => 'fecha de producción',
            'expiry_date' => 'fecha de caducidad',
            'tubs_count' => 'número de cubetas',
        ]);

        $batch = DB::transaction(function () use ($data, $request) {
            $batch = Batch::create([
                'code' => Batch::nextCode(Carbon::parse($data['production_date'])),
                'flavor_id' => $data['flavor_id'],
                'production_date' => $data['production_date'],
                'expiry_date' => $data['expiry_date'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            for ($i = 0; $i < $data['tubs_count']; $i++) {
                $batch->tubs()->create([
                    'code' => Tub::generateCode(),
                    'status' => TubStatus::Pendiente,
                ]);
            }

            return $batch;
        });

        return redirect()
            ->route('batches.show', $batch)
            ->with('success', "Lote {$batch->code} creado con {$data['tubs_count']} cubetas. Imprime las etiquetas y escanéalas al entrar en el almacén.");
    }

    public function show(Batch $batch): View
    {
        $batch->load(['flavor', 'creator', 'tubs.location']);

        return view('batches.show', compact('batch'));
    }

    /** Hoja de etiquetas QR imprimible. */
    public function labels(Batch $batch): View
    {
        $batch->load(['flavor', 'tubs']);

        return view('batches.labels', compact('batch'));
    }
}

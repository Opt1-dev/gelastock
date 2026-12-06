<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LocationType;
use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::withCount(['tubs as available_count' => fn ($q) => $q->available(), 'users'])
            ->orderBy('type')->orderBy('name')
            ->get();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.form', [
            'location' => new Location(['type' => LocationType::Tienda, 'active' => true]),
            'types' => LocationType::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Location::create($this->validated($request));

        return redirect()->route('locations.index')->with('success', 'Ubicación creada.');
    }

    public function edit(Location $location): View
    {
        return view('locations.form', [
            'location' => $location,
            'types' => LocationType::cases(),
        ]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $location->update($this->validated($request, $location));

        return redirect()->route('locations.index')->with('success', 'Ubicación actualizada.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->tubs()->exists() || $location->users()->exists()) {
            return back()->with('error', 'La ubicación tiene cubetas o usuarios asociados. Desactívala en lugar de borrarla.');
        }

        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Ubicación eliminada.');
    }

    private function validated(Request $request, ?Location $location = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('locations')->ignore($location)],
            'type' => ['required', Rule::enum(LocationType::class)],
            'address' => ['nullable', 'string', 'max:255'],
        ], [], ['name' => 'nombre', 'type' => 'tipo', 'address' => 'dirección']);

        $data['active'] = $request->boolean('active');

        return $data;
    }
}

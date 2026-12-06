<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flavor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlavorController extends Controller
{
    public function index(): View
    {
        $flavors = Flavor::withCount('batches')->orderBy('name')->get();

        return view('flavors.index', compact('flavors'));
    }

    public function create(): View
    {
        return view('flavors.form', ['flavor' => new Flavor(['color' => '#F9A8D4', 'min_stock' => 2, 'active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Flavor::create($this->validated($request));

        return redirect()->route('flavors.index')->with('success', 'Sabor creado correctamente.');
    }

    public function edit(Flavor $flavor): View
    {
        return view('flavors.form', compact('flavor'));
    }

    public function update(Request $request, Flavor $flavor): RedirectResponse
    {
        $flavor->update($this->validated($request, $flavor));

        return redirect()->route('flavors.index')->with('success', 'Sabor actualizado.');
    }

    public function destroy(Flavor $flavor): RedirectResponse
    {
        if ($flavor->batches()->exists()) {
            return back()->with('error', 'No se puede borrar un sabor con lotes registrados. Puedes desactivarlo.');
        }

        $flavor->delete();

        return redirect()->route('flavors.index')->with('success', 'Sabor eliminado.');
    }

    private function validated(Request $request, ?Flavor $flavor = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('flavors')->ignore($flavor)],
            'allergens' => ['nullable', 'string', 'max:255'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:999'],
        ], [], [
            'name' => 'nombre',
            'allergens' => 'alérgenos',
            'min_stock' => 'stock mínimo',
        ]);

        $data['active'] = $request->boolean('active');

        return $data;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('location')->orderBy('role')->orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.form', $this->formData(new User(['role' => Role::Empleado, 'active' => true])));
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validated($request));

        return redirect()->route('users.index')->with('success', 'Usuario creado.');
    }

    public function edit(User $user): View
    {
        return view('users.form', $this->formData($user));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        // Un administrador no puede quitarse a sí mismo el rol ni desactivarse
        if ($user->is($request->user()) && ($data['role'] !== Role::Admin->value || ! $data['active'])) {
            return back()->withInput()->with('error', 'No puedes quitarte el rol de administrador ni desactivar tu propia cuenta.');
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'No puedes borrar tu propia cuenta.');
        }

        if ($user->movements()->exists()) {
            return back()->with('error', 'El usuario tiene movimientos registrados (trazabilidad). Desactívalo en lugar de borrarlo.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado.');
    }

    private function formData(User $user): array
    {
        return [
            'user' => $user,
            'roles' => Role::cases(),
            'locations' => Location::active()->orderBy('type')->orderBy('name')->get(),
        ];
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::enum(Role::class)],
            'location_id' => [
                Rule::requiredIf(fn () => Role::tryFrom((string) $request->input('role'))?->needsLocation() ?? false),
                'nullable',
                'exists:locations,id',
            ],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ], [
            'location_id.required' => 'Los usuarios que no son administradores deben tener una ubicación.',
        ], [
            'name' => 'nombre',
            'email' => 'correo',
            'role' => 'rol',
            'location_id' => 'ubicación',
            'password' => 'contraseña',
        ]);

        // El puesto de almacén solo puede ir asociado a un almacén
        if ($data['role'] === Role::Almacen->value && ! Location::find($data['location_id'])?->isWarehouse()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'location_id' => 'El dispositivo de almacén debe estar asociado a un almacén.',
            ]);
        }

        if ($data['role'] === Role::Admin->value) {
            $data['location_id'] = null;
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $data['active'] = $request->boolean('active');

        return $data;
    }
}

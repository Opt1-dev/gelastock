@extends('layouts.app')

@section('title', $user->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('users.index') }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Usuarios</a>
        <span class="eyebrow">Administración</span>
        <h1>{{ $user->exists ? 'Editar '.$user->name : 'Nuevo usuario' }}</h1>
    </div>
</div>

<form method="POST"
      action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}"
      class="panel form form--narrow">
    @csrf
    @if ($user->exists) @method('PUT') @endif

    <div class="field">
        <label for="name">Nombre</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required>
        @error('name') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="email">Correo electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="form__row">
        <div class="field">
            <label for="role">Rol</label>
            <select id="role" name="role" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
            @error('role') <p class="field__error">{{ $message }}</p> @enderror
        </div>
        <div class="field">
            <label for="location_id">Ubicación</label>
            <select id="location_id" name="location_id">
                <option value="">— Ninguna (administrador) —</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected(old('location_id', $user->location_id) == $location->id)>
                        {{ $location->name }} ({{ $location->type->label() }})
                    </option>
                @endforeach
            </select>
            @error('location_id') <p class="field__error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="form__row">
        <div class="field">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" autocomplete="new-password" @if (! $user->exists) required @endif>
            @if ($user->exists) <p class="field__hint">Déjala vacía para no cambiarla.</p> @endif
            @error('password') <p class="field__error">{{ $message }}</p> @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Repite la contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
        </div>
    </div>

    <label class="checkbox">
        <input type="checkbox" name="active" value="1" @checked(old('active', $user->active))> Usuario activo
    </label>

    <div class="form__actions">
        <a href="{{ route('users.index') }}" class="btn btn--ghost">Cancelar</a>
        <button type="submit" class="btn btn--primary"><i class="ti ti-check" aria-hidden="true"></i> Guardar</button>
    </div>
</form>
@endsection

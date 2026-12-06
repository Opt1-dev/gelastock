@extends('layouts.app')

@section('title', $location->exists ? 'Editar ubicación' : 'Nueva ubicación')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('locations.index') }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Ubicaciones</a>
        <span class="eyebrow">Administración</span>
        <h1>{{ $location->exists ? 'Editar '.$location->name : 'Nueva ubicación' }}</h1>
    </div>
</div>

<form method="POST"
      action="{{ $location->exists ? route('locations.update', $location) : route('locations.store') }}"
      class="panel form form--narrow">
    @csrf
    @if ($location->exists) @method('PUT') @endif

    <div class="field">
        <label for="name">Nombre</label>
        <input id="name" name="name" value="{{ old('name', $location->name) }}" maxlength="100" required>
        @error('name') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="type">Tipo</label>
        <select id="type" name="type" required>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(old('type', $location->type?->value) === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
        @error('type') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="address">Dirección</label>
        <input id="address" name="address" value="{{ old('address', $location->address) }}" maxlength="255">
        @error('address') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <label class="checkbox">
        <input type="checkbox" name="active" value="1" @checked(old('active', $location->active))> Ubicación activa
    </label>

    <div class="form__actions">
        <a href="{{ route('locations.index') }}" class="btn btn--ghost">Cancelar</a>
        <button type="submit" class="btn btn--primary"><i class="ti ti-check" aria-hidden="true"></i> Guardar</button>
    </div>
</form>
@endsection

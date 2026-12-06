@extends('layouts.app')

@section('title', $flavor->exists ? 'Editar sabor' : 'Nuevo sabor')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('flavors.index') }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Sabores</a>
        <span class="eyebrow">Administración</span>
        <h1>{{ $flavor->exists ? 'Editar '.$flavor->name : 'Nuevo sabor' }}</h1>
    </div>
</div>

<form method="POST"
      action="{{ $flavor->exists ? route('flavors.update', $flavor) : route('flavors.store') }}"
      class="panel form form--narrow">
    @csrf
    @if ($flavor->exists) @method('PUT') @endif

    <div class="field">
        <label for="name">Nombre</label>
        <input id="name" name="name" value="{{ old('name', $flavor->name) }}" maxlength="80" required>
        @error('name') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="allergens">Alérgenos</label>
        <input id="allergens" name="allergens" value="{{ old('allergens', $flavor->allergens) }}" placeholder="Leche, frutos de cáscara, huevo…">
        <p class="field__hint">Separados por comas.</p>
        @error('allergens') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="form__row">
        <div class="field">
            <label for="min_stock">Stock mínimo (cubetas)</label>
            <input id="min_stock" type="number" name="min_stock" min="0" max="999" value="{{ old('min_stock', $flavor->min_stock) }}" required>
            @error('min_stock') <p class="field__error">{{ $message }}</p> @enderror
        </div>
        <div class="field">
            <label for="color">Color en gráficas</label>
            <input id="color" type="color" name="color" value="{{ old('color', $flavor->color) }}">
            @error('color') <p class="field__error">{{ $message }}</p> @enderror
        </div>
    </div>

    <label class="checkbox">
        <input type="checkbox" name="active" value="1" @checked(old('active', $flavor->active))> Sabor activo
    </label>

    <div class="form__actions">
        <a href="{{ route('flavors.index') }}" class="btn btn--ghost">Cancelar</a>
        <button type="submit" class="btn btn--primary"><i class="ti ti-check" aria-hidden="true"></i> Guardar</button>
    </div>
</form>
@endsection

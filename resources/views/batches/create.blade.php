@extends('layouts.app')

@section('title', 'Nuevo lote')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('batches.index') }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Lotes</a>
        <span class="eyebrow">Producción</span>
        <h1>Nuevo lote</h1>
    </div>
</div>

<form method="POST" action="{{ route('batches.store') }}" class="panel form form--narrow">
    @csrf

    <div class="field">
        <label for="flavor_id">Sabor</label>
        <select id="flavor_id" name="flavor_id" required>
            <option value="">Selecciona un sabor</option>
            @foreach ($flavors as $flavor)
                <option value="{{ $flavor->id }}" @selected(old('flavor_id') == $flavor->id)>{{ $flavor->name }}</option>
            @endforeach
        </select>
        @error('flavor_id') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="form__row">
        <div class="field">
            <label for="production_date">Fecha de producción</label>
            <input id="production_date" type="date" name="production_date" value="{{ old('production_date', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
            @error('production_date') <p class="field__error">{{ $message }}</p> @enderror
        </div>
        <div class="field">
            <label for="expiry_date">Fecha de caducidad</label>
            <input id="expiry_date" type="date" name="expiry_date" value="{{ old('expiry_date', today()->addMonths(6)->toDateString()) }}" required>
            @error('expiry_date') <p class="field__error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="field">
        <label for="tubs_count">Número de cubetas</label>
        <input id="tubs_count" type="number" name="tubs_count" min="1" max="60" value="{{ old('tubs_count', 6) }}" required>
        <p class="field__hint">Se generará un código QR único para cada cubeta.</p>
        @error('tubs_count') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="notes">Observaciones</label>
        <textarea id="notes" name="notes" rows="3" maxlength="500">{{ old('notes') }}</textarea>
        @error('notes') <p class="field__error">{{ $message }}</p> @enderror
    </div>

    <div class="form__actions">
        <a href="{{ route('batches.index') }}" class="btn btn--ghost">Cancelar</a>
        <button type="submit" class="btn btn--primary"><i class="ti ti-check" aria-hidden="true"></i> Crear lote y cubetas</button>
    </div>
</form>
@endsection

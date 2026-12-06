@extends('layouts.app')

@section('title', 'Cubetas')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">Inventario</span>
        <h1>Cubetas</h1>
        <p class="muted small">{{ $tubs->total() }} cubetas encontradas</p>
    </div>
</div>

<form method="GET" class="filters">
    <div class="field">
        <label for="code">Código</label>
        <input id="code" type="search" name="code" value="{{ $filters['code'] ?? '' }}" placeholder="GS-C-7K2M">
    </div>
    <div class="field">
        <label for="flavor">Sabor</label>
        <select id="flavor" name="flavor">
            <option value="">Todos</option>
            @foreach ($flavors as $flavor)
                <option value="{{ $flavor->id }}" @selected(($filters['flavor'] ?? null) == $flavor->id)>{{ $flavor->name }}</option>
            @endforeach
        </select>
    </div>
    @if (auth()->user()->isAdmin())
        <div class="field">
            <label for="location">Ubicación</label>
            <select id="location" name="location">
                <option value="">Todas</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected(($filters['location'] ?? null) == $location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div class="field">
        <label for="status">Estado</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(($filters['status'] ?? null) === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </div>
    <div class="filters__actions">
        <button class="btn btn--secondary" type="submit"><i class="ti ti-filter" aria-hidden="true"></i> Filtrar</button>
        <a class="btn btn--ghost" href="{{ route('tubs.index') }}">Limpiar</a>
    </div>
</form>

<section class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Sabor</th>
                    <th>Lote</th>
                    <th>Caducidad</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tubs as $tub)
                    <tr>
                        <td><a href="{{ route('tubs.show', $tub) }}" class="code">{{ $tub->code }}</a></td>
                        <td><span class="swatch" style="--swatch: {{ $tub->batch->flavor->color }}"></span>{{ $tub->batch->flavor->name }}</td>
                        <td class="muted">{{ $tub->batch->code }}</td>
                        <td @class(['text-danger' => $tub->batch->isExpired()])>{{ $tub->batch->expiry_date->format('d/m/Y') }}</td>
                        <td>{{ $tub->location?->name ?? '—' }}</td>
                        <td>@include('partials.status-badge', ['status' => $tub->status])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No hay cubetas con esos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $tubs->links() }}
</section>
@endsection

@extends('layouts.app')

@section('title', 'Sabores')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">Administración</span>
        <h1>Sabores</h1>
        <p class="muted small">{{ $flavors->count() }} sabores registrados</p>
    </div>
    <a href="{{ route('flavors.create') }}" class="btn btn--primary"><i class="ti ti-plus" aria-hidden="true"></i> Nuevo sabor</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Sabor</th>
                    <th>Alérgenos</th>
                    <th class="num">Stock mínimo</th>
                    <th class="num">Lotes</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($flavors as $flavor)
                    <tr @class(['is-inactive' => ! $flavor->active])>
                        <td><span class="swatch" style="--swatch: {{ $flavor->color }}"></span>{{ $flavor->name }}</td>
                        <td>{{ $flavor->allergens ?: '—' }}</td>
                        <td class="num">{{ $flavor->min_stock }}</td>
                        <td class="num">{{ $flavor->batches_count }}</td>
                        <td>{{ $flavor->active ? 'Activo' : 'Inactivo' }}</td>
                        <td class="row-actions">
                            <a href="{{ route('flavors.edit', $flavor) }}" class="btn btn--link"><i class="ti ti-pencil" aria-hidden="true"></i> Editar</a>
                            <form method="POST" action="{{ route('flavors.destroy', $flavor) }}" data-confirm="¿Eliminar el sabor {{ $flavor->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger-link"><i class="ti ti-trash" aria-hidden="true"></i> Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No hay sabores todavía.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

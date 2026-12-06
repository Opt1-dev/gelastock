@extends('layouts.app')

@section('title', 'Lotes')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">Producción</span>
        <h1>Lotes</h1>
        <p class="muted small">Cada lote genera sus cubetas con un código QR único.</p>
    </div>
    <a href="{{ route('batches.create') }}" class="btn btn--primary"><i class="ti ti-plus" aria-hidden="true"></i> Nuevo lote</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Sabor</th>
                    <th>Producción</th>
                    <th>Caducidad</th>
                    <th class="num">Cubetas</th>
                    <th class="num">Disponibles</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($batches as $batch)
                    <tr>
                        <td><a href="{{ route('batches.show', $batch) }}">{{ $batch->code }}</a></td>
                        <td><span class="swatch" style="--swatch: {{ $batch->flavor->color }}"></span>{{ $batch->flavor->name }}</td>
                        <td>{{ $batch->production_date->format('d/m/Y') }}</td>
                        <td @class(['text-danger' => $batch->isExpired()])>{{ $batch->expiry_date->format('d/m/Y') }}</td>
                        <td class="num">{{ $batch->tubs_count }}</td>
                        <td class="num">{{ $batch->available_count }}</td>
                        <td class="row-actions">
                            <a href="{{ route('batches.labels', $batch) }}" class="btn btn--link"><i class="ti ti-tag" aria-hidden="true"></i> Etiquetas</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Todavía no hay lotes. Crea el primero.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $batches->links() }}
</section>
@endsection

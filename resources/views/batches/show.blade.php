@extends('layouts.app')

@section('title', $batch->code)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('batches.index') }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Lotes</a>
        <span class="eyebrow">Lote {{ $batch->code }}</span>
        <h1>
            <span class="swatch swatch--lg" style="--swatch: {{ $batch->flavor->color }}"></span>
            {{ $batch->flavor->name }}
        </h1>
        <p class="muted small">
            Producido el {{ $batch->production_date->format('d/m/Y') }}
            · caduca el <span @class(['text-danger' => $batch->isExpired()])>{{ $batch->expiry_date->format('d/m/Y') }}</span>
        </p>
    </div>
    <a href="{{ route('batches.labels', $batch) }}" class="btn btn--primary"><i class="ti ti-printer" aria-hidden="true"></i> Imprimir etiquetas</a>
</div>

@if ($batch->notes)
    <p class="note"><strong>Observaciones:</strong> {{ $batch->notes }}</p>
@endif

<section class="card">
    <h2>Cubetas del lote ({{ $batch->tubs->count() }})</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Código</th><th>Ubicación</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @foreach ($batch->tubs as $tub)
                    <tr>
                        <td><a href="{{ route('tubs.show', $tub) }}" class="code">{{ $tub->code }}</a></td>
                        <td>{{ $tub->location?->name ?? '—' }}</td>
                        <td>@include('partials.status-badge', ['status' => $tub->status])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="muted small">Creado por {{ $batch->creator?->name ?? '—' }} el {{ $batch->created_at->format('d/m/Y H:i') }}</p>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Stock')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">
            Panel · {{ auth()->user()->isAdmin() ? 'Todas las ubicaciones' : auth()->user()->location?->name }}
        </span>
        <h1>Stock en tiempo real</h1>
        <p class="muted small">Actualizado el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }}</p>
    </div>
    <a href="{{ route('scan') }}" class="btn btn--primary">
        <i class="ti ti-scan" aria-hidden="true"></i> Escanear cubeta
    </a>
</div>

<section class="stats" aria-label="Resumen">
    <div class="stat">
        <span class="stat__value">{{ $stats['stock'] }}</span>
        <span class="stat__label">Cubetas cerradas</span>
    </div>
    <div class="stat">
        <span class="stat__value stat__value--accent">{{ $stats['vitrina'] }}</span>
        <span class="stat__label">En vitrina</span>
    </div>
    <div class="stat">
        <span class="stat__value">{{ $stats['movements_today'] }}</span>
        <span class="stat__label">Movimientos hoy</span>
    </div>
    <div @class(['stat', 'stat--warning' => $stats['low_stock'] > 0])>
        <span class="stat__value">{{ $stats['low_stock'] }}</span>
        <span class="stat__label">Sabores bajo mínimo</span>
    </div>
</section>

@if ($lowStock->isNotEmpty())
    <div class="alert alert--warning">
        <i class="ti ti-alert-triangle" aria-hidden="true"></i>
        <span>
            <strong>Stock bajo:</strong>
            @foreach ($lowStock as $flavor)
                {{ $flavor->name }} ({{ $globalTotals[$flavor->id] ?? 0 }} de {{ $flavor->min_stock }} cubetas en total)@if (! $loop->last), @endif
            @endforeach
        </span>
    </div>
@endif

<section class="card">
    <div class="card__header">
        <h2>Cubetas por sabor</h2>
        <span class="muted small">Cerradas · <span class="vitrina-count">en vitrina</span></span>
    </div>

    <div class="table-wrap">
        <table class="table table--stock">
            <thead>
                <tr>
                    <th>Sabor</th>
                    @foreach ($locations as $location)
                        <th class="num">{{ $location->name }}</th>
                    @endforeach
                    <th class="num">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($flavors as $flavor)
                    <tr>
                        <td>
                            <span class="swatch" style="--swatch: {{ $flavor->color }}"></span>{{ $flavor->name }}
                        </td>
                        @foreach ($locations as $location)
                            @php
                                $cell = $matrix[$flavor->id][$location->id] ?? [];
                                $closed = $cell['stock'] ?? 0;
                                $open = $cell['vitrina'] ?? 0;
                            @endphp
                            <td class="num">
                                <span @class(['zero' => $closed === 0])>{{ $closed }}</span>
                                @if (! $location->isWarehouse())
                                    · <span class="vitrina-count">{{ $open }}</span>
                                @endif
                            </td>
                        @endforeach
                        <td @class(['num', 'strong', 'text-warning' => $lowStock->contains('id', $flavor->id)])>
                            {{ $totals[$flavor->id] }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $locations->count() + 2 }}" class="muted">Todavía no hay sabores dados de alta.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card">
    <div class="card__header">
        <h2>Últimos movimientos</h2>
        <a href="{{ route('tubs.index') }}" class="small">Ver cubetas <i class="ti ti-arrow-right" aria-hidden="true"></i></a>
    </div>

    @if ($recentMovements->isEmpty())
        <p class="muted">Aún no se ha registrado ningún movimiento.</p>
    @else
        <ul class="movements">
            @foreach ($recentMovements as $movement)
                <li class="type-{{ $movement->type->value }}">
                    <i class="ti ti-{{ $movement->type->icon() }}" aria-hidden="true"></i>
                    <span class="movements__main">
                        <strong>{{ $movement->type->label() }}</strong>
                        · {{ $movement->tub->batch->flavor->name }}
                        <a href="{{ route('tubs.show', $movement->tub) }}" class="code">{{ $movement->tub->code }}</a>
                    </span>
                    <span class="movements__meta">
                        {{ $movement->created_at->diffForHumans() }}
                        · {{ $movement->user?->name ?? 'Sistema' }}@if ($movement->toLocation) · {{ $movement->toLocation->name }}@endif
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection

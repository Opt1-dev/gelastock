@extends('layouts.app')

@section('title', $tub->code)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('tubs.index') }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Cubetas</a>
        <span class="eyebrow">Cubeta {{ $tub->code }}</span>
        <h1>
            <span class="swatch swatch--lg" style="--swatch: {{ $tub->batch->flavor->color }}"></span>
            {{ $tub->batch->flavor->name }}
        </h1>
    </div>
    @include('partials.status-badge', ['status' => $tub->status, 'large' => true])
</div>

<div class="grid-2">
    <section class="card">
        <h2>Datos de la cubeta</h2>
        <dl class="details">
            <div><dt>Lote</dt><dd>{{ $tub->batch->code }}</dd></div>
            <div><dt>Producción</dt><dd>{{ $tub->batch->production_date->format('d/m/Y') }}</dd></div>
            <div><dt>Caducidad</dt><dd @class(['text-danger' => $tub->batch->isExpired()])>{{ $tub->batch->expiry_date->format('d/m/Y') }}</dd></div>
            <div><dt>Ubicación actual</dt><dd>{{ $tub->location?->name ?? 'Sin entrada en almacén' }}</dd></div>
            <div><dt>Alérgenos</dt><dd>{{ implode(', ', $tub->batch->flavor->allergenList()) ?: 'Ninguno declarado' }}</dd></div>
        </dl>
        <div class="qr-box">
            <div class="qr" data-qr="{{ $tub->code }}" data-size="112"></div>
            <small class="muted"><i class="ti ti-qrcode" aria-hidden="true"></i> Código QR de la etiqueta</small>
        </div>
    </section>

    <section class="card">
        <h2>Trazabilidad</h2>
        @if ($tub->movements->isEmpty())
            <p class="muted">Cubeta etiquetada. Todavía no se ha escaneado su entrada en el almacén.</p>
        @else
            <ol class="timeline">
                @foreach ($tub->movements as $movement)
                    <li class="timeline__item timeline__item--{{ $movement->type->value }}">
                        <span class="timeline__icon"><i class="ti ti-{{ $movement->type->icon() }}" aria-hidden="true"></i></span>
                        <div class="timeline__body">
                            <strong>{{ $movement->type->label() }}</strong>
                            <div class="small muted">
                                {{ $movement->created_at->format('d/m/Y H:i') }} · {{ $movement->user?->name ?? 'Sistema' }}
                            </div>
                            <div class="small">
                                @if ($movement->fromLocation && $movement->toLocation && $movement->from_location_id != $movement->to_location_id)
                                    {{ $movement->fromLocation->name }} <i class="ti ti-arrow-right" aria-hidden="true"></i> {{ $movement->toLocation->name }}
                                @elseif ($movement->toLocation)
                                    {{ $movement->toLocation->name }}
                                @endif
                                @if ($movement->notes) · <em>{{ $movement->notes }}</em> @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
</div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="{{ asset('js/labels.js') }}"></script>
@endpush

@extends('layouts.app')

@section('title', 'Etiquetas '.$batch->code)

@section('content')
<div class="page-header no-print">
    <div>
        <a href="{{ route('batches.show', $batch) }}" class="back-link"><i class="ti ti-arrow-left" aria-hidden="true"></i> Lote {{ $batch->code }}</a>
        <span class="eyebrow">{{ $batch->flavor->name }} · {{ $batch->tubs->count() }} etiquetas</span>
        <h1>Etiquetas QR</h1>
        <p class="muted small">Recórtalas y pega una en cada cubeta.</p>
    </div>
    <button type="button" id="btn-print" class="btn btn--primary"><i class="ti ti-printer" aria-hidden="true"></i> Imprimir</button>
</div>

<div class="labels">
    @foreach ($batch->tubs as $tub)
        <article class="label">
            <div class="qr" data-qr="{{ $tub->code }}" data-size="110"></div>
            <div class="label__text">
                <strong>{{ $batch->flavor->name }}</strong>
                <span class="code">{{ $tub->code }}</span>
                <small>Lote {{ $batch->code }}</small>
                <small>Cad. {{ $batch->expiry_date->format('d/m/Y') }}</small>
                @if ($batch->flavor->allergens)
                    <small class="label__allergens">{{ $batch->flavor->allergens }}</small>
                @endif
            </div>
        </article>
    @endforeach
</div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="{{ asset('js/labels.js') }}"></script>
@endpush

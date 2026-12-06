@extends('layouts.app')

@section('title', 'Escanear')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">Movimientos</span>
        <h1>Escanear cubeta</h1>
        <p class="muted small">Apunta la cámara al código QR de la etiqueta.</p>
    </div>
</div>

<div class="scan-layout">
    <section class="panel">
        <div id="reader" class="reader" aria-label="Vista de la cámara">
            <div class="reader__placeholder">
                <i class="ti ti-qrcode" aria-hidden="true"></i>
                <span>La cámara está desactivada</span>
            </div>
        </div>

        <div class="scan-controls">
            <button type="button" id="btn-start" class="btn btn--primary">
                <i class="ti ti-camera" aria-hidden="true"></i> Activar cámara
            </button>
            <button type="button" id="btn-stop" class="btn btn--ghost" hidden>
                <i class="ti ti-player-stop" aria-hidden="true"></i> Detener
            </button>
        </div>

        <p id="camera-msg" class="muted small" role="status"></p>

        <form id="manual-form" class="manual-form" autocomplete="off">
            <label for="manual-code">¿No se lee la etiqueta? Escribe el código:</label>
            <div class="input-group">
                <input id="manual-code" type="text" placeholder="GS-C-7K2M9QXA" maxlength="13" pattern="[Gg][Ss]-[Cc]-[2-9A-Za-z]{8}">
                <button type="submit" class="btn btn--secondary">
                    <i class="ti ti-search" aria-hidden="true"></i> Buscar
                </button>
            </div>
        </form>
    </section>

    <section id="result" class="panel result" hidden aria-live="polite">
        <div class="result__head">
            <span id="r-swatch" class="swatch swatch--lg"></span>
            <div>
                <h2 id="r-flavor"></h2>
                <span id="r-code" class="code"></span>
            </div>
            <span id="r-status" class="badge badge--lg"></span>
        </div>

        <dl class="details">
            <div><dt>Lote</dt><dd id="r-batch"></dd></div>
            <div><dt>Caducidad</dt><dd id="r-expiry"></dd></div>
            <div><dt>Ubicación</dt><dd id="r-location"></dd></div>
            <div><dt>Alérgenos</dt><dd id="r-allergens"></dd></div>
        </dl>

        <div id="r-expired" class="alert alert--error" hidden>
            <i class="ti ti-alert-triangle" aria-hidden="true"></i>
            <span>Este lote está caducado. Valora registrar la cubeta como merma.</span>
        </div>

        <div id="r-destination-wrap" class="field" hidden>
            <label for="r-destination">Tienda de destino</label>
            <select id="r-destination"></select>
        </div>

        <div id="r-actions" class="actions"></div>
        <p id="r-no-actions" class="muted small" hidden>No tienes acciones disponibles para esta cubeta desde tu puesto.</p>

        <div class="result__footer">
            <a id="r-link" href="#" class="small">Ver trazabilidad completa <i class="ti ti-arrow-right" aria-hidden="true"></i></a>
            <button type="button" id="btn-next" class="btn btn--ghost btn--sm">
                <i class="ti ti-refresh" aria-hidden="true"></i> Escanear otra
            </button>
        </div>
    </section>
</div>

<div id="toast" class="toast" role="status" hidden></div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        window.GelaStock = {
            lookupUrl: @json(url('/escanear/cubeta')),
        };
    </script>
    <script src="{{ asset('js/scan.js') }}"></script>
@endpush

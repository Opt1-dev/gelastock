@if (session('success'))
    <div class="alert alert--success" role="status">
        <i class="ti ti-circle-check" aria-hidden="true"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="alert alert--error" role="alert">
        <i class="ti ti-alert-circle" aria-hidden="true"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any() && ! request()->routeIs('login'))
    <div class="alert alert--error" role="alert">
        <i class="ti ti-alert-circle" aria-hidden="true"></i>
        <span>Revisa los campos marcados en el formulario.</span>
    </div>
@endif

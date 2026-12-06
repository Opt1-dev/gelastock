<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1B2E25">
    <title>@yield('title', 'Inicio') · GelaStock</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3/dist/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
@auth
    @php
        $navItems = [
            ['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'layout-dashboard', 'label' => 'Stock'],
            ['route' => 'scan', 'match' => 'scan', 'icon' => 'scan', 'label' => 'Escanear'],
            ['route' => 'tubs.index', 'match' => 'tubs.*', 'icon' => 'box', 'label' => 'Cubetas'],
        ];
        if (auth()->user()->isAdmin()) {
            $navItems = array_merge($navItems, [
                ['route' => 'batches.index', 'match' => 'batches.*', 'icon' => 'stack-2', 'label' => 'Lotes'],
                ['route' => 'flavors.index', 'match' => 'flavors.*', 'icon' => 'ice-cream', 'label' => 'Sabores'],
                ['route' => 'locations.index', 'match' => 'locations.*', 'icon' => 'building-warehouse', 'label' => 'Ubicaciones'],
                ['route' => 'users.index', 'match' => 'users.*', 'icon' => 'users', 'label' => 'Usuarios'],
            ]);
        }
    @endphp

    <header class="topbar">
        <a href="{{ route('dashboard') }}" class="brand">
            <i class="ti ti-ice-cream" aria-hidden="true"></i> GelaStock
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-toggle__label" aria-label="Abrir menú"><i class="ti ti-menu-2" aria-hidden="true"></i></label>

        <nav class="nav" aria-label="Principal">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" @class(['active' => request()->routeIs($item['match'])])>
                    <i class="ti ti-{{ $item['icon'] }}" aria-hidden="true"></i> {{ $item['label'] }}
                </a>
            @endforeach

            <div class="nav__user">
                <span>
                    {{ auth()->user()->name }}
                    <small>{{ auth()->user()->role->label() }}@if (auth()->user()->location) · {{ auth()->user()->location->name }}@endif</small>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout" title="Cerrar sesión">
                        <i class="ti ti-logout" aria-hidden="true"></i> Salir
                    </button>
                </form>
            </div>
        </nav>
    </header>
@endauth

<main class="container">
    @include('partials.flash')
    @yield('content')
</main>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'Ubicaciones')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">Administración</span>
        <h1>Ubicaciones</h1>
        <p class="muted small">Almacén central y tiendas</p>
    </div>
    <a href="{{ route('locations.create') }}" class="btn btn--primary"><i class="ti ti-plus" aria-hidden="true"></i> Nueva ubicación</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Dirección</th>
                    <th class="num">Cubetas disponibles</th>
                    <th class="num">Usuarios</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($locations as $location)
                    <tr @class(['is-inactive' => ! $location->active])>
                        <td><strong>{{ $location->name }}</strong></td>
                        <td>{{ $location->type->label() }}</td>
                        <td>{{ $location->address ?: '—' }}</td>
                        <td class="num">{{ $location->available_count }}</td>
                        <td class="num">{{ $location->users_count }}</td>
                        <td>{{ $location->active ? 'Activa' : 'Inactiva' }}</td>
                        <td class="row-actions">
                            <a href="{{ route('locations.edit', $location) }}" class="btn btn--link"><i class="ti ti-pencil" aria-hidden="true"></i> Editar</a>
                            <form method="POST" action="{{ route('locations.destroy', $location) }}" data-confirm="¿Eliminar {{ $location->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger-link"><i class="ti ti-trash" aria-hidden="true"></i> Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

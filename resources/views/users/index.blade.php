@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">Administración</span>
        <h1>Usuarios</h1>
        <p class="muted small">Personal y dispositivos con acceso a GelaStock</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn--primary"><i class="ti ti-plus" aria-hidden="true"></i> Nuevo usuario</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr @class(['is-inactive' => ! $user->active])>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge badge--role">{{ $user->role->label() }}</span></td>
                        <td>{{ $user->location?->name ?? 'Todas' }}</td>
                        <td>{{ $user->active ? 'Activo' : 'Inactivo' }}</td>
                        <td class="row-actions">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn--link"><i class="ti ti-pencil" aria-hidden="true"></i> Editar</a>
                            @unless ($user->is(auth()->user()))
                                <form method="POST" action="{{ route('users.destroy', $user) }}" data-confirm="¿Eliminar a {{ $user->name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn--danger-link"><i class="ti ti-trash" aria-hidden="true"></i> Eliminar</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

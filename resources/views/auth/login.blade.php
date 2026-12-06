@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="login">
    <div class="login__card">
        <div class="login__brand">
            <span class="login__logo"><i class="ti ti-ice-cream" aria-hidden="true"></i></span>
            <h1>GelaStock</h1>
            <p>Inventario de heladería con códigos QR</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="form panel">
            @csrf

            <div class="field">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nombre@heladeria.com">
                @error('email') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1"> Mantener la sesión iniciada
            </label>

            <button type="submit" class="btn btn--primary btn--block">
                <i class="ti ti-login-2" aria-hidden="true"></i> Entrar
            </button>
        </form>
    </div>
</div>
@endsection

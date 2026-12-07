@extends('layout')

@section('title', 'Acceso junta · Aguas naturales')

@section('content')
    <main class="wrap board">
        <section class="card login" aria-labelledby="login-title">
            <h1 id="login-title">Acceso junta</h1>
            <form action="{{ route('junta.login') }}" method="post">
                @csrf
                <label for="email">Correo</label>
                <input id="email" name="email" type="email" autocomplete="username" value="{{ is_string(old('email')) ? old('email') : '' }}" required>
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @if ($errors->any())
                    <p class="error" role="alert">Revisa tu correo y contraseña.</p>
                @endif
                <button class="primary" type="submit">Ingresar</button>
            </form>
        </section>
    </main>
@endsection

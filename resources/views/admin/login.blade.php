@extends('layouts.app')

@section('title', 'Acceso administrador')

@section('content')
    <div style="max-width:420px;margin:0 auto;">
        <h1 style="font-size:2rem;margin-bottom:1rem;text-align:center;">Panel de administración</h1>
        <form method="post" action="{{ route('admin.login.store') }}" class="form-grid" style="background:#fff;padding:2rem;border-radius:1.25rem;box-shadow:0 15px 40px -25px rgba(15,23,42,.3);">
            @csrf
            <div class="form-group">
                <label for="email">Correo</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-primary" type="submit">Entrar</button>
        </form>
    </div>
@endsection

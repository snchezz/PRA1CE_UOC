@extends('layouts.app')

@section('title', 'Registro de usuario')

@section('content')
    <h1 style="font-size:2rem;margin-bottom:1rem;">Datos para tu cuenta</h1>
    <p style="color:#4b5563;max-width:600px;margin-bottom:2rem;">Crearemos un usuario con tus datos para que futuras compras sean más rápidas. Podrás acceder al panel de pedidos con las credenciales indicadas.</p>
    <form method="post" action="{{ route('checkout.registered.store') }}" class="form-grid" style="max-width:640px;background:#fff;padding:2rem;border-radius:1.25rem;box-shadow:0 15px 40px -25px rgba(15,23,42,.3);">
        @csrf
        <div class="form-group">
            <label for="name">Nombre completo</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password">Contraseña (opcional)</label>
            <input type="password" id="password" name="password" placeholder="Déjalo vacío para generar una automáticamente">
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="address">Dirección de envío</label>
            <textarea id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
            @error('address')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-actions">
            <a class="btn btn-secondary" href="{{ route('checkout.index') }}">Volver</a>
            <button class="btn btn-primary" type="submit">Continuar</button>
        </div>
    </form>
@endsection

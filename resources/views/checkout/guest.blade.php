@extends('layouts.app')

@section('title', 'Compra como invitado')

@section('content')
    <h1 style="font-size:2rem;margin-bottom:1rem;">Datos de envío</h1>
    <p style="color:#4b5563;max-width:600px;margin-bottom:2rem;">Como invitado solo necesitamos tu correo electrónico para enviarte el comprobante y la dirección de envío.</p>
    <form method="post" action="{{ route('checkout.guest.store') }}" class="form-grid" style="max-width:640px;background:#fff;padding:2rem;border-radius:1.25rem;box-shadow:0 15px 40px -25px rgba(15,23,42,.3);">
        @csrf
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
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

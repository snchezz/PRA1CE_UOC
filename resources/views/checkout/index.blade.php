@extends('layouts.app')

@section('title', 'Proceso de compra')

@section('content')
    <h1 style="font-size:2rem;margin-bottom:1rem;">Elige cómo quieres comprar</h1>
    <p style="color:#4b5563;max-width:620px;margin-bottom:2rem;">Puedes registrarte para guardar tus datos y consultar pedidos futuros o continuar como invitado proporcionando únicamente tu correo y dirección de envío.</p>

    <form method="post" action="{{ route('checkout.select') }}" style="display:grid;gap:1.5rem;max-width:520px;">
        @csrf
        <label style="display:flex;align-items:center;gap:1rem;border:1px solid #d1d5db;padding:1.5rem;border-radius:1rem;background:#fff;">
            <input type="radio" name="process_type" value="registered" required>
            <div>
                <strong>Quiero registrarme</strong>
                <p style="margin:0;color:#4b5563;">Guarda tus datos para futuras compras y recibe un resumen por correo.</p>
            </div>
        </label>
        <label style="display:flex;align-items:center;gap:1rem;border:1px solid #d1d5db;padding:1.5rem;border-radius:1rem;background:#fff;">
            <input type="radio" name="process_type" value="guest" required>
            <div>
                <strong>Comprar como invitado</strong>
                <p style="margin:0;color:#4b5563;">Solo necesitaremos tu email y dirección para enviarte la compra.</p>
            </div>
        </label>
        <button class="btn btn-primary" type="submit">Continuar</button>
    </form>
@endsection

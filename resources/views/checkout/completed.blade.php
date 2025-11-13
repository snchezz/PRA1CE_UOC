@extends('layouts.app')

@section('title', 'Pedido confirmado')

@section('content')
    <div style="text-align:center;max-width:680px;margin:0 auto;">
        <h1 style="font-size:2.5rem;margin-bottom:1rem;">¡Gracias por tu compra!</h1>
        <p style="color:#4b5563;font-size:1.1rem;margin-bottom:2rem;">Tu pedido #{{ $order->id }} ha sido registrado correctamente. Te hemos enviado un correo con los detalles si indicaste dirección email.</p>
        <div class="card" style="text-align:left;">
            <div class="card-body" style="gap:1rem;">
                <h2 style="margin:0;font-size:1.5rem;">Resumen</h2>
                <p><strong>Total:</strong> {{ money($order->total) }}</p>
                <p><strong>Dirección de envío:</strong><br>{{ $order->shipping_address }}</p>
                <h3 style="margin:0;font-size:1.2rem;">Productos</h3>
                <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:1rem;">
                    @foreach($order->items as $item)
                        <li style="display:flex;justify-content:space-between;">
                            <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                            <span>{{ money($item->total) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <a class="btn btn-primary" href="{{ route('categories.index') }}" style="margin-top:2rem;">Seguir comprando</a>
    </div>
@endsection

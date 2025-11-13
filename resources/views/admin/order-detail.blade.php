@extends('layouts.app')

@section('title', 'Detalle del pedido')

@section('content')
    <a class="inline-link" href="{{ route('admin.orders.index') }}">&larr; Volver al listado</a>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:2rem;margin-top:1.5rem;">
        <section class="card">
            <div class="card-body" style="gap:1rem;">
                <h1 style="margin:0;font-size:1.8rem;">Pedido #{{ $order->id }}</h1>
                <p style="margin:0;color:#6b7280;">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Total:</strong> {{ money($order->total) }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($order->status) }}</p>
                <p><strong>Dirección de envío:</strong><br>{{ $order->shipping_address }}</p>
            </div>
        </section>
        <section class="card">
            <div class="card-body" style="gap:1rem;">
                <h2 style="margin:0;font-size:1.4rem;">Cliente</h2>
                @if($order->customer)
                    <p><strong>Nombre:</strong> {{ $order->customer->name }}</p>
                    <p><strong>Email:</strong> {{ $order->customer->email }}</p>
                @else
                    <p><strong>Email:</strong> {{ $order->guest_email }}</p>
                @endif
            </div>
        </section>
    </div>
    <section class="card" style="margin-top:2rem;">
        <div class="card-body" style="gap:1rem;">
            <h2 style="margin:0;font-size:1.4rem;">Productos</h2>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unidad</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ money($item->unit_price) }}</td>
                            <td>{{ money($item->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

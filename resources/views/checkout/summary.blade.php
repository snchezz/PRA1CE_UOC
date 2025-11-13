@extends('layouts.app')

@section('title', 'Resumen de compra')

@section('content')
    <h1 style="font-size:2rem;margin-bottom:1.5rem;">Confirma tu pedido</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:2rem;">
        <section class="card">
            <div class="card-body" style="gap:1rem;">
                <h2 style="margin:0;font-size:1.5rem;">Productos</h2>
                <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:1rem;">
                    @foreach($cart as $item)
                        <li style="display:flex;justify-content:space-between;gap:1rem;align-items:center;">
                            <div>
                                <div style="font-weight:600;">{{ $item['name'] }}</div>
                                <small style="color:#6b7280;">x{{ $item['quantity'] }} &middot; {{ money($item['price']) }}</small>
                            </div>
                            <div style="font-weight:600;">{{ money($item['total']) }}</div>
                        </li>
                    @endforeach
                </ul>
                <div style="font-size:1.3rem;font-weight:700;">Total: {{ money($total) }}</div>
            </div>
        </section>
        <section class="card">
            <div class="card-body" style="gap:1rem;">
                <h2 style="margin:0;font-size:1.5rem;">Datos del {{ $type === 'registered' ? 'usuario' : 'invitado' }}</h2>
                @if($type === 'registered')
                    <p><strong>Nombre:</strong> {{ $customer->name }}</p>
                    <p><strong>Email:</strong> {{ $customer->email }}</p>
                    <p><strong>Dirección:</strong><br>{{ $customer->address }}</p>
                @else
                    <p><strong>Email:</strong> {{ $guest['email'] }}</p>
                    <p><strong>Dirección:</strong><br>{{ $guest['address'] }}</p>
                @endif
                <form method="post" action="{{ route('checkout.confirm') }}" style="display:flex;flex-direction:column;gap:1rem;">
                    @csrf
                    <button class="btn btn-primary" type="submit">Confirmar pedido</button>
                    <a class="inline-link" href="{{ $type === 'registered' ? route('checkout.registered') : route('checkout.guest') }}">Editar datos</a>
                </form>
            </div>
        </section>
    </div>
@endsection

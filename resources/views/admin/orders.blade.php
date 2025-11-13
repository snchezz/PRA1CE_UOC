@extends('layouts.app')

@section('title', 'Pedidos realizados')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h1 style="font-size:2rem;margin:0;">Pedidos</h1>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-secondary" type="submit">Cerrar sesión</button>
        </form>
    </div>
    <div class="card">
        <div class="card-body" style="gap:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tipo</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ optional($order->metadata)['process_type'] === 'registered' ? 'Registrado' : 'Invitado' }}</td>
                            <td>
                                @if($order->customer)
                                    {{ $order->customer->name }}<br><small>{{ $order->customer->email }}</small>
                                @else
                                    {{ $order->guest_email }}
                                @endif
                            </td>
                            <td>{{ money($order->total) }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td><a class="inline-link" href="{{ route('admin.orders.show', $order) }}">Ver detalle</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2rem;">Aún no hay pedidos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div>{{ $orders->links() }}</div>
        </div>
    </div>
@endsection

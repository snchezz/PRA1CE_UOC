@extends('layouts.app')

@section('title', 'Carrito de compra')

@section('content')
    <h1 style="font-size:2rem;margin-bottom:1.5rem;">Tu carrito</h1>
    @if($items->isEmpty())
        <p>Tu carrito está vacío. <a class="inline-link" href="{{ route('categories.index') }}">Descubre nuestros productos</a>.</p>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td style="display:flex;align-items:center;gap:1rem;">
                                @if($item['image'])
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" style="width:70px;height:70px;border-radius:0.5rem;object-fit:cover;">
                                @endif
                                <span>{{ $item['name'] }}</span>
                            </td>
                            <td>{{ $item['money'] }}</td>
                            <td>
                                <form action="{{ route('cart.update', $item['product_id']) }}" method="post" style="display:flex;align-items:center;gap:.5rem;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width:70px;">
                                    <button class="btn btn-secondary" type="submit">Actualizar</button>
                                </form>
                            </td>
                            <td>{{ $item['money_total'] }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $item['product_id']) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-secondary" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1.5rem;flex-wrap:wrap;gap:1rem;">
            <div style="font-size:1.5rem;font-weight:700;">Total: {{ money($total) }}</div>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <form action="{{ route('cart.clear') }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-secondary" type="submit">Vaciar carrito</button>
                </form>
                <a class="btn btn-primary" href="{{ route('checkout.index') }}">Continuar compra</a>
            </div>
        </div>
    @endif
@endsection

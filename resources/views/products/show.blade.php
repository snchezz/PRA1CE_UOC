@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a class="inline-link" href="{{ route('categories.show', $product->category) }}">&larr; Volver a {{ $product->category->name }}</a>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:2rem;margin-top:1.5rem;">
        <div>
            <img style="width:100%;border-radius:1rem;box-shadow:0 10px 30px -20px rgba(15,23,42,.45);object-fit:cover;max-height:420px;" src="{{ asset($product->primaryImage()?->path ?? 'images/products/placeholder.jpg') }}" alt="{{ $product->name }}">
            @if($product->images->count() > 1)
                <div style="display:flex;gap:0.75rem;margin-top:1rem;">
                    @foreach($product->images as $image)
                        <img style="width:80px;height:80px;border-radius:0.75rem;object-fit:cover;opacity:{{ $image->is_primary ? '1' : '.6' }};" src="{{ asset($image->path) }}" alt="{{ $product->name }}">
                    @endforeach
                </div>
            @endif
        </div>
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
            <div>
                <h1 style="margin:0;font-size:2rem;">{{ $product->name }}</h1>
                <div style="color:#6366f1;font-weight:700;font-size:1.75rem;margin-top:.5rem;">{{ money($product->price) }}</div>
            </div>
            <p style="margin:0;color:#4b5563;line-height:1.6;">{{ $product->description }}</p>
            <div style="background:#ecfdf5;border-radius:1rem;padding:1rem;display:flex;flex-direction:column;gap:.75rem;">
                <strong>Disponibilidad:</strong>
                <span>{{ $product->stock > 0 ? 'En stock' : 'Sin stock' }}</span>
            </div>
            <form action="{{ route('cart.store', $product) }}" method="post" style="display:flex;flex-direction:column;gap:1rem;">
                @csrf
                <div>
                    <label for="quantity">Cantidad</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" style="max-width:160px;">
                </div>
                <button class="btn btn-primary" type="submit">Añadir al carrito</button>
            </form>
        </div>
    </div>
@endsection

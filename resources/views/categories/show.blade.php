@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:2rem;">
        <a class="inline-link" href="{{ route('categories.index') }}">&larr; Volver a categorías</a>
        <h1 style="font-size:2.2rem;margin:0;">{{ $category->name }}</h1>
        <p style="margin:0;color:#4b5563;font-size:1.1rem;">{{ $category->description }}</p>
    </div>
    <div class="grid grid-3">
        @foreach($category->products as $product)
            <article class="card">
                <img src="{{ asset($product->primaryImage()?->path ?? 'images/products/placeholder.jpg') }}" alt="{{ $product->name }}">
                <div class="card-body">
                    <h2 style="margin:0;font-size:1.3rem;">{{ $product->name }}</h2>
                    <p style="margin:0;color:#4b5563;">{{ Str::limit($product->description, 120) }}</p>
                    <div style="font-weight:700;font-size:1.1rem;">{{ money($product->price) }}</div>
                    <a class="btn btn-secondary" href="{{ route('products.show', $product) }}">Ver detalle</a>
                </div>
            </article>
        @endforeach
    </div>
@endsection

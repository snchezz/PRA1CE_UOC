@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <h1 style="font-size:2rem;margin-bottom:1.5rem;">Explora nuestras categorías</h1>
    <div class="grid grid-3">
        @foreach($categories as $category)
            <article class="card">
                <img src="{{ asset($category->image_path) }}" alt="{{ $category->name }}">
                <div class="card-body">
                    <div class="badge">{{ $category->products_count }} productos</div>
                    <h2 style="margin:0;font-size:1.4rem;">{{ $category->name }}</h2>
                    <p style="margin:0;color:#4b5563;">{{ $category->headline }}</p>
                    <a class="btn btn-primary" href="{{ route('categories.show', $category) }}">Ver productos</a>
                </div>
            </article>
        @endforeach
    </div>
@endsection

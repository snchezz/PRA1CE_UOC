<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - @yield('title', 'Tienda')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f4f6fb;
            color: #1f2937;
        }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: #111827;
            color: #fff;
            padding: 1.5rem;
        }
        header .brand {
            font-weight: 700;
            font-size: 1.4rem;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: .75rem;
        }
        nav a {
            color: #e5e7eb;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover {
            color: #fff;
        }
        main {
            flex: 1;
            padding: 2.5rem 1.5rem 4rem;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .flash {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #047857;
            padding: 1rem 1.25rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
        footer {
            background: #111827;
            color: #9ca3af;
            text-align: center;
            padding: 1.5rem 1rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .75rem 1.5rem;
            border-radius: .75rem;
            border: none;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primary {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            color: #fff;
        }
        .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }
        .grid {
            display: grid;
            gap: 1.75rem;
        }
        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
        .card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 10px 30px -15px rgba(15, 23, 42, 0.35);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .badge {
            background: #eef2ff;
            color: #4338ca;
            border-radius: 999px;
            padding: .25rem .75rem;
            font-size: .8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table thead {
            background: #eef2ff;
            color: #312e81;
        }
        table th, table td {
            padding: 0.85rem;
            text-align: left;
        }
        table tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        form {
            display: contents;
        }
        input[type="text"], input[type="email"], input[type="password"], textarea, select {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #d1d5db;
            font-size: 1rem;
            box-sizing: border-box;
            background: #fff;
        }
        label {
            font-weight: 600;
            margin-bottom: 0.35rem;
            display: block;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-grid {
            display: grid;
            gap: 1.5rem;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        .error {
            color: #b91c1c;
            font-size: .85rem;
        }
        a.inline-link {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
<header>
    <div class="container">
        <div class="brand">{{ config('app.name', 'Laravel Store') }}</div>
        <nav>
            <a href="{{ route('categories.index') }}">Categorías</a>
            <a href="{{ route('cart.index') }}">Carrito</a>
            <a href="{{ route('checkout.index') }}">Comprar</a>
            <a href="{{ route('admin.login') }}">Panel admin</a>
        </nav>
    </div>
</header>
<main class="container">
    @if(session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
<footer>
    &copy; {{ now()->year }} {{ config('app.name') }}. Todos los derechos reservados.
</footer>
</body>
</html>

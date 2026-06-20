<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Estately</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="dash">
        <aside class="dash__side">
            <a href="{{ route('home') }}" class="brand"><span class="brand__mark">E</span> Estately</a>
            <nav class="dash__nav">
                <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.index') || request()->routeIs('dashboard.properties.*') ? 'is-active' : '' }}">Properties</a>
                <a href="{{ route('dashboard.inquiries.index') }}" class="{{ request()->routeIs('dashboard.inquiries.*') ? 'is-active' : '' }}">Inquiries</a>
                <a href="{{ route('properties.index') }}">View live site ↗</a>
            </nav>
        </aside>

        <main class="dash__main">
            @if (session('status'))
                <div class="alert alert--success">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>

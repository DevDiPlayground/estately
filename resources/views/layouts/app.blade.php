<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Estately — Find a place to love')</title>
    <meta name="description" content="Estately is a boutique real-estate marketplace for discovering homes for sale and rent across the country.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header" id="siteHeader">
        <div class="container site-header__inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand__mark">E</span> Estately
            </a>
            <nav class="nav" id="primaryNav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('properties.index') }}" class="{{ request()->routeIs('properties.*') ? 'is-active' : '' }}">Buy</a>
                <a href="{{ route('properties.index', ['status' => 'for_rent']) }}">Rent</a>
                <a href="{{ route('home') }}#how">How it works</a>
            </nav>
            <div class="header-actions">
                <a href="{{ route('dashboard.index') }}" class="btn btn--ghost btn--sm">Dashboard</a>
                <a href="{{ route('properties.index') }}" class="btn btn--primary btn--sm">Browse homes</a>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">☰</button>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="container" style="margin-top:1.5rem">
                <div class="alert alert--success">{{ session('status') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand"><span class="brand__mark">E</span> Estately</a>
                    <p style="margin-top:1rem;max-width:22rem">A boutique marketplace pairing thoughtful design with the homes people actually want to live in.</p>
                </div>
                <div>
                    <h4>Explore</h4>
                    <a href="{{ route('properties.index', ['status' => 'for_sale']) }}">Homes for sale</a>
                    <a href="{{ route('properties.index', ['status' => 'for_rent']) }}">Homes for rent</a>
                    <a href="{{ route('properties.index') }}">All listings</a>
                </div>
                <div>
                    <h4>Company</h4>
                    <a href="#">About us</a>
                    <a href="#">Careers</a>
                    <a href="#">Press</a>
                </div>
                <div>
                    <h4>Support</h4>
                    <a href="#">Contact</a>
                    <a href="#">Help center</a>
                    <a href="{{ route('dashboard.index') }}">Agent dashboard</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} Estately. A portfolio demo project.</span>
                <span>Built with Laravel · Controller–Service–Repository · Spatie Data</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>

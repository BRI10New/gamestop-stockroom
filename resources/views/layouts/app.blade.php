<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GameStop Stockroom')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="app-container">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">G</div>
            <div>
                <h2>GAMESTOP</h2>
                <span>STOCKROOM</span>
            </div>
        </div>

        <p class="nav-heading">MAIN MENU</p>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('products.index') }}"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span>▣</span> Inventory
            </a>

            <a href="{{ route('trade-ins.index') }}"
               class="{{ request()->routeIs('trade-ins.*') ? 'active' : '' }}">
                <span>⇄</span> Trade-Ins
            </a>
        </nav>

        <div class="sidebar-footer">
            <span class="status-dot"></span>
            Stockroom System
            <small>Portfolio Prototype</small>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h1>@yield('heading', 'Dashboard')</h1>
                <p>Inventory and trade-in management</p>
            </div>

            <div class="topbar-right">
                <span class="system-label">SYSTEM ONLINE</span>
                <div class="user-avatar">GS</div>
            </div>
        </header>

        <section class="page-content">

            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @yield('content')

        </section>
    </main>

</div>

</body>
</html>

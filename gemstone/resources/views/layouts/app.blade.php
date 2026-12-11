<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Gemstone'))</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

    <!-- Vite Assets (Bootstrap 5 SCSS + JS) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <div id="app" class="d-flex flex-column flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                    {{ config('app.name', 'Gemstone') }}
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#shop">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#contact">Contact</a>
                        </li>
                        @guest
                            <li class="nav-item ms-lg-2">
                                <a class="btn btn-outline-light btn-sm px-3 {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                            </li>
                        @else
                            <li class="nav-item dropdown ms-lg-2">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1 py-4">
            @yield('content')
        </main>

        <footer class="bg-dark text-light py-4 mt-auto">
            <div class="container">
                <div class="row align-items-center gy-2">
                    <div class="col-md-6 text-center text-md-start">
                        <span class="fw-semibold">{{ config('app.name', 'Gemstone') }}</span>
                        <span class="text-secondary ms-2">&copy; {{ date('Y') }} All rights reserved.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="{{ route('home') }}" class="text-secondary text-decoration-none me-3">Home</a>
                        <a href="{{ route('home') }}#shop" class="text-secondary text-decoration-none me-3">Shop</a>
                        <a href="{{ route('home') }}#about" class="text-secondary text-decoration-none me-3">About</a>
                        <a href="{{ route('home') }}#contact" class="text-secondary text-decoration-none">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>

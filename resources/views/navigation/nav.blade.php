<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Interactive Navbar</title>
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <!-- Logo -->
        <div class="logo-container">
            <img src="{{ asset('images/logo.png') }}" alt="logo" style="width:48px;height:48px;">

            <h1 class="site-title">
                <a href="/">
                    <img src="{{ asset('images/logo-text.png') }}" alt="logo-text"
                        style="height:30px;padding-top:10px;">
                </a>
            </h1>
        </div>

        <!-- Navigation -->
        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Home
            </a>

            <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'active' : '' }}">
                Explore
            </a>

            <a href="#trip">Trip</a>
            <a href="#about">About Us</a>
        </nav>

        <!-- Right Icons -->
        <div class="header-actions">

            <!-- User icon -->
            <button class="icon-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </button>

            <!-- Favorite icon -->
            <button class="icon-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23
                l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                </svg>

                <span class="badge">7</span>
            </button>

        </div>

    </header>

</body>

</html>

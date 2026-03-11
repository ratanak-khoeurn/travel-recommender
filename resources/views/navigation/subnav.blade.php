<!-- Header -->
<header class="header">
    <div class="logo-container">
        <img src="{{ asset('images/logo.png') }}" alt="logo" style="width:48px;height:48px;">

        <h1 class="site-title">
            <a href="/">
                <img src="{{ asset('images/logo-text.png') }}" alt="logo-text" style="height:30px;padding-top:10px;">
            </a>
        </h1>
    </div>

    <!-- Navigation -->
    <nav class="nav">
        <a href="/hotel" class="{{ request()->is('hotel') ? 'active' : '' }}">Hotel</a>
        <a href="/flight" class="{{ request()->is('flight') ? 'active' : '' }}">Flight</a>
        <a href="/budget" class="{{ request()->is('budget') ? 'active' : '' }}">Budget</a>
        <a href="/restaurant" class="{{ request()->is('restaurant') ? 'active' : '' }}">Restaurant</a>
        <a href="#" class="{{ request()->is('map') ? 'active' : '' }}">Map</a>
        <a href="/rating" class="{{ request()->is('rating') ? 'active' : '' }}">Rating</a>
    </nav>

    <!-- Right Icons -->
    <div class="header-actions">
        <button class="icon-button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
        </button>
        <button class="icon-button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path
                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
            </svg>
            <span class="badge">7</span>
        </button>
    </div>
</header>
<style>
    .logo-container {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        color: #ffffff;
        background-color: rgba(250, 241, 224, 0.705);
        padding: 5px 10px;
        border-radius: 50px;
    }

    /* Subnav */
    .subnav {
        display: flex;
        justify-content: center;
        gap: 30px;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(8px);
        padding: 10px 40px;
        position: sticky;
        top: 75px;
        /* Adjust below your header height */
        left: 50%;
        transform: translateX(-50%);
        width: fit-content;
        border-radius: 20px;
        z-index: 999;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    /* Links */
    .subnav a {
        text-decoration: none;
        color: #fff;
        font-weight: 500;
        font-size: 16px;
        position: relative;
        padding: 5px 0;
        transition: all 0.3s ease;
    }

    /* Hover effect */
    .subnav a:hover {
        color: #ffee35d1;
        transform: translateY(-2px);
    }

    /* Animated underline */
    .subnav a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -4px;
        width: 0%;
        height: 2px;
        background: #ffee35d1;
        transition: width 0.3s ease;
    }

    .subnav a:hover::after,
    .subnav a.active::after {
        width: 100%;
    }

    /* Active page */
    .subnav a.active {
        color: #ffee35d1;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .subnav {
            gap: 20px;
            padding: 8px 20px;
        }

        .subnav a {
            font-size: 15px;
        }
    }

    @media (max-width: 768px) {
        .subnav {
            gap: 15px;
            flex-wrap: wrap;
            justify-content: flex-start;
            padding: 6px 15px;
            border-radius: 15px;
        }

        .subnav a {
            font-size: 14px;
        }
    }
</style>

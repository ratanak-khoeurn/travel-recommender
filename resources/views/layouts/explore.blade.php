<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Trips</title>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/explore.css') }}">
</head>

<body>

    <!-- Navbar -->
    @include('navigation.nav')

    <!-- Hero Section -->
    <section class="hero-wrapper">
        @include('layouts.home')
    </section>

    <!-- Main Content -->
    <main class="main-content">

        <!-- ============================= -->
        <!-- Top Tour Categories -->
        <!-- ============================= -->
        <section class="tour-section">

            <div class="section-header">
                <div>
                    <h2 class="section-title">Top Categories of Tours</h2>
                    <p class="section-subtitle">
                        Favorite destinations based on customer reviews
                    </p>
                </div>

                <button class="view-more-btn">
                    View More
                    <svg width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </button>
            </div>

            <div class="tour-grid">

                <!-- Category Card -->
                <div class="tour-card">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4"
                        class="tour-card-image">

                    <div class="tour-card-content">
                        <h3 class="tour-card-title">Mountain</h3>
                        <p class="tour-card-subtitle">
                            240+ Destinations
                            <span class="tour-card-arrow">→</span>
                        </p>
                    </div>
                </div>

                <div class="tour-card">
                    <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801"
                        class="tour-card-image">

                    <div class="tour-card-content">
                        <h3 class="tour-card-title">Safari</h3>
                        <p class="tour-card-subtitle">
                            200+ Destinations
                            <span class="tour-card-arrow">→</span>
                        </p>
                    </div>
                </div>

                <div class="tour-card">
                    <img src="https://images.unsplash.com/photo-1509316785289-025f5b846b35"
                        class="tour-card-image">

                    <div class="tour-card-content">
                        <h3 class="tour-card-title">Desert</h3>
                        <p class="tour-card-subtitle">
                            150+ Destinations
                            <span class="tour-card-arrow">→</span>
                        </p>
                    </div>
                </div>

                <div class="tour-card">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
                        class="tour-card-image">

                    <div class="tour-card-content">
                        <h3 class="tour-card-title">Beach</h3>
                        <p class="tour-card-subtitle">
                            320+ Destinations
                            <span class="tour-card-arrow">→</span>
                        </p>
                    </div>
                </div>

            </div>

        </section>


        <!-- ============================= -->
        <!-- Hotel Section -->
        <!-- ============================= -->
        <section class="hotel-section">

            <div class="section-header">
                <div>
                    <h2 class="section-title">Hotels</h2>
                    <p class="section-subtitle">
                        Discover destinations based on outstanding reviews
                    </p>
                </div>
            </div>


            <div class="hotel-content-wrapper">

                <!-- Hotel List -->
                <div class="hotel-table">

                    <div class="hotel-row">
                        <div class="hotel-info">
                            <h4>Hotel A</h4>
                            <p>10:30 - 12:45 (2h 15m)</p>
                        </div>

                        <div class="hotel-destination">
                            <strong>Expo / ICRC</strong>
                            <p>Dubai → Paris</p>
                        </div>

                        <div class="hotel-price">
                            <div class="original">$318.25</div>
                            <div class="current">$299.58</div>
                        </div>

                        <div class="hotel-discount">
                            <div class="price">$199.10</div>
                        </div>

                        <button class="book-now-btn">Book Now</button>
                    </div>

                </div>


                <!-- Sidebar -->
                <aside class="sidebar">

                    <!-- Filter -->
                    <div class="filter-group">
                        <h3 class="filter-title">Cheap Cabin</h3>

                        <div class="filter-chips">
                            <button class="filter-chip active">All Cities</button>
                            <button class="filter-chip">Business</button>
                            <button class="filter-chip">First Class</button>
                            <button class="filter-chip">Free Seat</button>
                        </div>
                    </div>

                    <!-- Airlines -->
                    <div class="filter-group">

                        <h3 class="filter-title">Airlines</h3>

                        <div class="filter-checkbox">
                            <input type="checkbox" id="singapore">
                            <label for="singapore">Singapore Airlines</label>
                        </div>

                        <div class="filter-checkbox">
                            <input type="checkbox" id="qatar">
                            <label for="qatar">Qatar Airways</label>
                        </div>

                        <div class="filter-checkbox">
                            <input type="checkbox" id="emirates">
                            <label for="emirates">Fly Emirates</label>
                        </div>

                    </div>

                </aside>

            </div>

        </section>


        <!-- ============================= -->
        <!-- Restaurants -->
        <!-- ============================= -->
        <section class="restaurant-section">

            <div class="section-header">

                <div>
                    <h2 class="section-title">Top Restaurants</h2>
                    <p class="section-subtitle">
                        Favorite destinations based on customer reviews
                    </p>
                </div>

                <button class="view-more-btn">
                    View More
                </button>

            </div>

            <div class="tour-grid">

                <div class="tour-card">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5"
                        class="tour-card-image">

                    <div class="tour-card-content">
                        <h3 class="tour-card-title">Luxury Dining</h3>
                        <p class="tour-card-subtitle">180+ Restaurants</p>
                    </div>
                </div>

                <div class="tour-card">
                    <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9"
                        class="tour-card-image">

                    <div class="tour-card-content">
                        <h3 class="tour-card-title">Local Food</h3>
                        <p class="tour-card-subtitle">240+ Restaurants</p>
                    </div>
                </div>

            </div>

        </section>

    </main>

</body>
</html>
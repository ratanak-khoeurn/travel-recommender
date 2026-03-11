<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotels - Angkor Land Urban Boutique</title>
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>

<body>
    @include('navigation.subnav')
    <div class="hotel-container">

        <!-- Hotel Header -->
        <header class="hotel-header">
            <h1 class="hotel-page-title">Hotels</h1>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Where do you want to go?">
                <div class="search-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
        </header>

        <!-- Main Content Grid -->
        <main class="content-grid">
            <!-- Hotel Image -->
            <section class="hotel-image-section">
                <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&h=600&fit=crop"
                    alt="Angkor Land Urban Boutique" class="hotel-image">
            </section>

            <!-- Hotel Details -->
            <section class="hotel-details-section">
                <!-- Hotel Info -->
                <div class="hotel-info-card">
                    <h2 class="hotel-name">Angkor Land Urban Boutique</h2>

                    <div class="hotel-meta">
                        <div class="meta-item location">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>Siem Reap</span>
                        </div>

                        <div class="meta-item rating">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <polygon
                                    points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                            <span>4.2 (250 reviews)</span>
                        </div>
                    </div>

                    <div class="guest-info">
                        <div class="guest-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>4 Guests</span>
                        </div>
                        <div class="guest-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M2 4v16" />
                                <path d="M2 8h18a2 2 0 0 1 2 2v10" />
                                <path d="M2 17h20" />
                                <path d="M6 8v9" />
                            </svg>
                            <span>2 Beds</span>
                        </div>
                    </div>
                </div>

                <!-- Highlights -->
                <div class="highlights-card">
                    <h3 class="highlights-title">Highlights</h3>
                    <div class="highlights-grid">
                        <div class="highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7" />
                                <path d="M21 7 12 2 3 7" />
                                <path d="M12 12v5" />
                            </svg>
                            <span>Swimming Pool</span>
                        </div>
                        <div class="highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                                <path d="M12 18v-6" />
                                <path d="M9 15h6" />
                            </svg>
                            <span>Free Parking</span>
                        </div>
                        <div class="highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 8h1a4 4 0 0 1 0 8h-1" />
                                <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z" />
                                <line x1="6" y1="1" x2="6" y2="4" />
                                <line x1="10" y1="1" x2="10" y2="4" />
                                <line x1="14" y1="1" x2="14" y2="4" />
                            </svg>
                            <span>Breakfast</span>
                        </div>
                        <div class="highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12.55a11 11 0 0 1 14.08 0" />
                                <path d="M1.42 9a16 16 0 0 1 21.16 0" />
                                <path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
                                <line x1="12" y1="20" x2="12.01" y2="20" />
                            </svg>
                            <span>Wi-Fi</span>
                        </div>
                        <div class="highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z" />
                                <circle cx="12" cy="18" r="1.5" />
                            </svg>
                            <span>Air Conditioner</span>
                        </div>
                        <div class="highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 13h8" />
                                <path d="M15 13h6" />
                                <circle cx="12" cy="13" r="3" />
                                <path d="M12 3v7" />
                                <path d="M12 16v5" />
                            </svg>
                            <span>Hot Shower</span>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="pricing-card">
                    <div class="price-info">
                        <div class="price-total">$192 Total</div>
                        <div class="price-details">3 days - $64/night</div>
                    </div>
                    <button class="book-button">Book Now</button>
                </div>
            </section>
        </main>
    </div>
</body>

</html>
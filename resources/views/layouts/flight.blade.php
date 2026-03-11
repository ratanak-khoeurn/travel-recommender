<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flights - Trip Recommender</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flight.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>

<body>
    @include('navigation.subnav')
    <div class="flight-container">

        <!-- Header -->
        <div class="flight-header">
            <h1>Flights</h1>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Where do you want to go?">
                <div class="search-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Flight Search Card -->
        <div class="search-card">
            <div class="trip-toggle">
                <button class="toggle-btn">One-way</button>
                <button class="toggle-btn active">Round Trip</button>
                <button class="toggle-btn">Multi-city</button>
            </div>

            <div class="search-grid">
                <div class="input-box">
                    <small>From</small>
                    <input type="text" placeholder="City or Airport">
                </div>
                <div class="input-box">
                    <small>To</small>
                    <input type="text" placeholder="Destination">
                </div>
                <div class="input-box">
                    <small>Departure</small>
                    <input type="date">
                </div>
                <div class="input-box">
                    <small>Return</small>
                    <input type="date">
                </div>
                <div class="input-box">
                    <small>Passengers</small>
                    <input type="number" placeholder="1" min="1">
                </div>
                <button class="btn-search">Search Flight</button>
            </div>
        </div>

        <h3>Available Tickets</h3>
        <div class="flight-card">
            <!-- Flight Ticket Example -->
            <div class="ticket-card">
                <div class="airline-brand">
                    <img src="/images/flight.png" alt="Airline">
                    <div>Air Cambodia</div>
                </div>
                <div class="route-info">
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">KTI</div>
                        <div class="time-label">Tue, Dec 23/ 20:05</div>
                    </div>
                    <div style="color: #ddd; text-align:center;">
                        •••• ✈️ ••••<br><span style="font-size:10px;color:#aaa">50 min</span>
                    </div>
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">SAI</div>
                        <div class="time-label">Fri, Dec 26/ 20:55</div>
                    </div>
                </div>
                <div style="display:flex;text-align:center; align-items: center; gap: 10px;">
                    <div class="ticket-price">
                        <div style="font-size: 22px; font-weight: bold;">US $197</div>
                        <div style="font-size: 12px; color: #aaa;">Round-Trip</div>
                    </div>
                    <button class="select-btn">Select</button>
                </div>
            </div>
            <div class="ticket-card">
                <div class="airline-brand">
                    <img src="/images/flight.png" alt="Airline">
                    <div>Air Cambodia</div>
                </div>
                <div class="route-info">
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">KTI</div>
                        <div class="time-label">Tue, Dec 23/ 20:05</div>
                    </div>
                    <div style="color: #ddd; text-align:center;">
                        •••• ✈️ ••••<br><span style="font-size:10px;color:#aaa">50 min</span>
                    </div>
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">SAI</div>
                        <div class="time-label">Fri, Dec 26/ 20:55</div>
                    </div>
                </div>
                <div style="display:flex;text-align:center; align-items: center; gap: 10px;">
                    <div class="ticket-price">
                        <div style="font-size: 22px; font-weight: bold;">US $197</div>
                        <div style="font-size: 12px; color: #aaa;">Round-Trip</div>
                    </div>
                    <button class="select-btn">Select</button>
                </div>
            </div>
            <div class="ticket-card">
                <div class="airline-brand">
                    <img src="/images/flight.png" alt="Airline">
                    <div>Air Cambodia</div>
                </div>
                <div class="route-info">
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">KTI</div>
                        <div class="time-label">Tue, Dec 23/ 20:05</div>
                    </div>
                    <div style="color: #ddd; text-align:center;">
                        •••• ✈️ ••••<br><span style="font-size:10px;color:#aaa">50 min</span>
                    </div>
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">SAI</div>
                        <div class="time-label">Fri, Dec 26/ 20:55</div>
                    </div>
                </div>
                <div style="display:flex;text-align:center; align-items: center; gap: 10px;">
                    <div class="ticket-price">
                        <div style="font-size: 22px; font-weight: bold;">US $197</div>
                        <div style="font-size: 12px; color: #aaa;">Round-Trip</div>
                    </div>
                    <button class="select-btn">Select</button>
                </div>
            </div>
            <div class="ticket-card">
                <div class="airline-brand">
                    <img src="/images/flight.png" alt="Airline">
                    <div>Air Cambodia</div>
                </div>
                <div class="route-info">
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">KTI</div>
                        <div class="time-label">Tue, Dec 23/ 20:05</div>
                    </div>
                    <div style="color: #ddd; text-align:center;">
                        •••• ✈️ ••••<br><span style="font-size:10px;color:#aaa">50 min</span>
                    </div>
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">SAI</div>
                        <div class="time-label">Fri, Dec 26/ 20:55</div>
                    </div>
                </div>
                <div style="display:flex;text-align:center; align-items: center; gap: 10px;">
                    <div class="ticket-price">
                        <div style="font-size: 22px; font-weight: bold;">US $197</div>
                        <div style="font-size: 12px; color: #aaa;">Round-Trip</div>
                    </div>
                    <button class="select-btn">Select</button>
                </div>
            </div>
            <div class="ticket-card">
                <div class="airline-brand">
                    <img src="/images/flight.png" alt="Airline">
                    <div>Air Cambodia</div>
                </div>
                <div class="route-info">
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">KTI</div>
                        <div class="time-label">Tue, Dec 23/ 20:05</div>
                    </div>
                    <div style="color: #ddd; text-align:center;">
                        •••• ✈️ ••••<br><span style="font-size:10px;color:#aaa">50 min</span>
                    </div>
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">SAI</div>
                        <div class="time-label">Fri, Dec 26/ 20:55</div>
                    </div>
                </div>
                <div style="display:flex;text-align:center; align-items: center; gap: 10px;">
                    <div class="ticket-price">
                        <div style="font-size: 22px; font-weight: bold;">US $197</div>
                        <div style="font-size: 12px; color: #aaa;">Round-Trip</div>
                    </div>
                    <button class="select-btn">Select</button>
                </div>
            </div>
            <div class="ticket-card">
                <div class="airline-brand">
                    <img src="/images/flight.png" alt="Airline">
                    <div>Air Cambodia</div>
                </div>
                <div class="route-info">
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">KTI</div>
                        <div class="time-label">Tue, Dec 23/ 20:05</div>
                    </div>
                    <div style="color: #ddd; text-align:center;">
                        •••• ✈️ ••••<br><span style="font-size:10px;color:#aaa">50 min</span>
                    </div>
                    <div style="display: flex;flex-direction: column; justify-content: center;align-items: center;">
                        <div class="airport-code">SAI</div>
                        <div class="time-label">Fri, Dec 26/ 20:55</div>
                    </div>
                </div>
                <div style="display:flex;text-align:center; align-items: center; gap: 10px;">
                    <div class="ticket-price">
                        <div style="font-size: 22px; font-weight: bold;">US $197</div>
                        <div style="font-size: 12px; color: #aaa;">Round-Trip</div>
                    </div>
                    <button class="select-btn">Select</button>
                </div>
            </div>
        </div>

    </div>
</body>

</html>

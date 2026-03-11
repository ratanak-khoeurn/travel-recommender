<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Recommender</title>

    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="icon" type="image/png" href="images/logo.png">
</head>

<body>

    <!--Navbar -->
    @include('navigation.nav')

    <!-- Hero Section -->
    <main class="home-container">

        <div class="hero-content">

            <!-- Category Buttons -->
            <div class="categories">

                <button class="category-btn">
                    <span class="btn-link"><a href="/hotel">Hotel</a></span>
                </button>

                <button class="category-btn">
                    <span class="btn-link"><a href="/flight">Flight</a></span>
                </button>

                <button class="category-btn">
                    <span class="btn-link"><a href="/budget">Budget</a></span>
                </button>

                <button class="category-btn">
                    <span class="btn-link"><a href="/restaurant">Restaurant</a></span>
                </button>

                <button class="category-btn">
                    <span class="btn-link"><a href="#">Map</a></span>
                </button>

            </div>

            <!-- Search Form -->
            <div class="search-form">

                <div class="form-grid">

                    <!-- Destination -->
                    <div class="form-field">
                        <label class="field-label">Destination</label>
                        <input type="text" class="field-input" placeholder="City or Destination">
                    </div>

                    <!-- Check-In -->
                    <div class="form-field">
                        <label class="field-label">Check-In</label>
                        <input type="date" class="field-input">
                    </div>

                    <!-- Check-Out -->
                    <div class="form-field">
                        <label class="field-label">Check-Out</label>
                        <input type="date" class="field-input">
                    </div>

                    <!-- Travelers -->
                    <div class="form-field">
                        <label class="field-label">Travelers</label>
                        <input type="number" class="field-input" placeholder="Add Guests" min="1">
                    </div>

                </div>

            </div>

        </div>

    </main>

</body>

</html>

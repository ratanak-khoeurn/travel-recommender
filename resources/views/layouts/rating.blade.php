<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews & Ratings</title>
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rating.css') }}">
</head>

<body>
    @include('navigation.subnav')
    <div class="reviews-page">
        <h1 class="ratings-title">Reviews & Ratings</h1>

        <div class="reviews-container">
            <div class="left-section">
                <div class="attraction-card">
                    <div class="card-content">
                        <div class="card-image-wrapper">
                            <img src="https://cdn.britannica.com/49/94449-050-ECB0E7C2/Angkor-Wat-temple-complex-Cambodia.jpg"
                                alt="Angkor Wat Thumbnail">
                        </div>
                        <div class="card-text">
                            <h3>Angkor Wat</h3>
                            <p>Siem Reap, Cambodia</p>
                        </div>
                    </div>
                </div>

                <div class="rating-card">
                    <h2>How was the trip?</h2>
                    <div class="stars">
                        <span class="star active">★</span>
                        <span class="star active">★</span>
                        <span class="star active">★</span>
                        <span class="star active">★</span>
                        <span class="star active">★</span>
                    </div>
                    <p class="rating-description">Great 5 star! Can't get any better than that!</p>
                    <div class="recommendation-checkbox">
                        <input type="checkbox" id="recommend">
                        <label for="recommend">I recommend this attraction</label>
                    </div>
                </div>

                <button class="submit-button">Submit your Review</button>
            </div>

            <div class="right-section">
                <div class="review-text-card">
                    <h3>Write your review</h3>
                    <div class="textarea-wrapper">
                        <p>Review</p>
                        <textarea readonly>
                            Visiting Angkor Wat was truly an unforgettable experience and easily one of the highlights of my trip to Cambodia. The weather was perfect for exploring. Warm but comfortable with clear skies that made the temples even more breathtaking. Spending a full day there allowed us to really take in the scale, history, and beauty of the entire complex without feeling rushed.
                        </textarea>
                    </div>
                </div>

                <div class="photo-card">
                    <h3>Share some photos of your visit</h3>
                    <div class="photo-upload-grid">
                        <div class="photo-thumbnail">
                            <div class="thumbnail-image-wrapper">
                                <img src="https://cdn.britannica.com/49/94449-050-ECB0E7C2/Angkor-Wat-temple-complex-Cambodia.jpg"
                                    alt="Angkor Wat Temple">
                            </div>
                            <p>sth.jpg</p>
                        </div>
                        <div class="add-photo-button">
                            <svg viewBox="0 0 16 16" fill="currentColor">
                                <path
                                    d="M4 11V3h8v8H4zM1 1v14h14V1H1zm1 1h12v12H2V2zm1 4h10v6H3V6zM3 3h2v1H3V3zM3 11V7h2v4H3zM13 3h-2v1h2V3zM13 11V7h-2v4h2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

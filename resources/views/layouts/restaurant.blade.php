<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants & Courses</title>
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/restaurant.css') }}">
</head>

<body>
    @include('navigation.subnav')
    <div class="container">
        <div class="res-header">
            <h1 class="page-title">Restaurants & Courses</h1>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Search for restaurants or courses...">
                <div class="search-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="courses-grid">
            <div class="course-card">
                <div class="card-header purple">
                    <img src="https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?w=400&h=250&fit=crop"
                        alt="Web Design" class="card-image">
                    <div class="favorite-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        </svg>
                    </div>
                    <div class="category-badge web-design">Web Design</div>
                </div>
                <div class="card-body">
                    <h3 class="course-title">Mobile Graphics Special Course</h3>
                    <div class="course-meta">
                        <span class="course-price">1020$</span>
                        <div class="course-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="rating-text">5/5</span>
                        </div>
                    </div>
                    <div class="course-author">
                        <span class="author-label">Author:</span>
                        <span class="author-name">Rohan</span>
                    </div>
                    <div class="course-info">
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Lesson</span>
                                <span class="info-value">11 Lessons</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Duration</span>
                                <span class="info-value">6 Hours 00 Min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="course-card">
                <div class="card-header orange">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=250&fit=crop"
                        alt="Career" class="card-image">
                    <div class="favorite-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        </svg>
                    </div>
                    <div class="category-badge career">Career</div>
                </div>
                <div class="card-body">
                    <h3 class="course-title">Mobile Graphics Special Course</h3>
                    <div class="course-meta">
                        <span class="course-price">1020$</span>
                        <div class="course-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="rating-text">5/5</span>
                        </div>
                    </div>
                    <div class="course-author">
                        <span class="author-label">Author:</span>
                        <span class="author-name">Rohan</span>
                    </div>
                    <div class="course-info">
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Lesson</span>
                                <span class="info-value">11 Lessons</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Duration</span>
                                <span class="info-value">6 Hours 00 Min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="course-card">
                <div class="card-header dark-purple">
                    <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?w=400&h=250&fit=crop"
                        alt="Graphics Design" class="card-image">
                    <div class="favorite-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        </svg>
                    </div>
                    <div class="category-badge graphics">Graphics Design</div>
                </div>
                <div class="card-body">
                    <h3 class="course-title">Mobile Graphics Special Course</h3>
                    <div class="course-meta">
                        <span class="course-price">1020$</span>
                        <div class="course-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="rating-text">5/5</span>
                        </div>
                    </div>
                    <div class="course-author">
                        <span class="author-label">Author:</span>
                        <span class="author-name">Rohan</span>
                    </div>
                    <div class="course-info">
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Lesson</span>
                                <span class="info-value">11 Lessons</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Duration</span>
                                <span class="info-value">6 Hours 00 Min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="course-card">
                <div class="card-header beige">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=250&fit=crop"
                        alt="Communication" class="card-image">
                    <div class="favorite-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        </svg>
                    </div>
                    <div class="category-badge communication">Communication</div>
                </div>
                <div class="card-body">
                    <h3 class="course-title">Mobile Graphics Special Course</h3>
                    <div class="course-meta">
                        <span class="course-price">1020$</span>
                        <div class="course-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="rating-text">5/5</span>
                        </div>
                    </div>
                    <div class="course-author">
                        <span class="author-label">Author:</span>
                        <span class="author-name">Rohan</span>
                    </div>
                    <div class="course-info">
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Lesson</span>
                                <span class="info-value">11 Lessons</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <div class="info-content">
                                <span class="info-label">Duration</span>
                                <span class="info-value">6 Hours 00 Min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

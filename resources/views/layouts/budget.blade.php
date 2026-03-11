<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Recommender - Budget</title>
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/budget.css') }}">
</head>

<body>

    @include('navigation.subnav')

    <main class="container">
        <h1 class="page-title">Plan Your Budget</h1>

        <!-- Input Section -->
        <div class="input-grid">
            <div class="date-group">
                <input type="text" placeholder="Start Date" onfocus="(this.type='date')">
                <input type="text" placeholder="End Date" onfocus="(this.type='date')">
            </div>
            <div class="select-group">
                <select>
                    <option value="" disabled selected>Destination</option>
                    <option value="Paris">Paris</option>
                    <option value="Tokyo">Tokyo</option>
                    <option value="New York">New York</option>
                </select>
                <select>
                    <option value="" disabled selected>Budget Range</option>
                    <option value="500-1000">$500 - $1000</option>
                    <option value="1000-2000">$1000 - $2000</option>
                    <option value="2000+">$2000+</option>
                </select>
            </div>
        </div>

        <!-- Budget Display -->
        <section class="budget-display">
            <div class="chart-container">
                <h2>Estimated Budget Range</h2>
                <div class="donut-chart">
                    <span class="currency-symbol">$</span>
                    <div class="donut-inner">
                        <p class="donut-value">0</p>
                        <small>Total</small>
                    </div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-item">
                    <span>Accommodation</span>
                    <span>$0</span>
                </div>
                <div class="summary-item">
                    <span>Food</span>
                    <span>$0</span>
                </div>
                <div class="summary-item">
                    <span>Flights</span>
                    <span>$0</span>
                </div>
                <div class="summary-item total">
                    <span>Total</span>
                    <span>$0</span>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Optional: Animate donut chart value
        const donutValue = document.querySelector('.donut-value');
        let total = 0; // Replace with your dynamic calculation
        const interval = setInterval(() => {
            if (total >= 1500) clearInterval(interval); // example total
            total += 50;
            donutValue.textContent = total;
        }, 50);
    </script>

</body>

</html>

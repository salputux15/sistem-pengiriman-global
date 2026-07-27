<?php

$viewsDir = __DIR__ . '/resources/views';
if (!is_dir("$viewsDir/layouts")) {
    mkdir("$viewsDir/layouts", 0755, true);
}

$layout = '
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Supply Chain Risk Intelligence Platform</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: \'Inter\', sans-serif; background-color: #121212; color: #e0e0e0; }
        .card { background-color: #1e1e1e; border: 1px solid #333; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        .card-header { background-color: #252525; border-bottom: 1px solid #333; font-weight: bold; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #4dabf7; }
        #map { height: 400px; width: 100%; border-radius: 8px; }
        #portMap { height: 400px; width: 100%; border-radius: 8px; }
        .risk-high { color: #ff6b6b; }
        .risk-medium { color: #fcc419; }
        .risk-low { color: #51cf66; }
        .sidebar { min-height: 100vh; background-color: #1a1a1a; border-right: 1px solid #333; padding: 20px; }
        .nav-link { color: #adb5bd; }
        .nav-link:hover, .nav-link.active { color: #fff; background-color: #333; border-radius: 5px; }
        
        /* Smooth transitions */
        .card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.5); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar">
            <div class="position-sticky">
                <h4 class="text-white mb-4">Risk Intel Platform</h4>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Compare Countries</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Port Locator</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Watchlist</a></li>
                    <li class="nav-item mt-4"><a class="nav-link text-warning" href="#">Admin Settings</a></li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            @yield(\'content\')
        </main>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@yield(\'scripts\')
</body>
</html>
';

$dashboard = '
@extends(\'layouts.app\')

@section(\'content\')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom border-secondary">
    <h1 class="h2">Global Country Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <select class="form-select form-select-sm bg-dark text-white border-secondary" id="countrySelect">
            <option value="US" selected>United States</option>
            <option value="DE">Germany</option>
            <option value="CN">China</option>
            <option value="ID">Indonesia</option>
            <option value="AU">Australia</option>
        </select>
        <button class="btn btn-sm btn-outline-info ms-2" id="btnRefresh">Refresh Data</button>
    </div>
</div>

<!-- Top Stats -->
<div class="row">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Total Risk Score</h6>
                <div class="stat-value" id="valRiskScore">-</div>
                <div id="valRiskLabel">Loading...</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">GDP (Current US$)</h6>
                <div class="stat-value text-success" id="valGdp">-</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Inflation Rate</h6>
                <div class="stat-value text-warning" id="valInflation">-</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Exchange Rate (vs USD)</h6>
                <div class="stat-value" id="valCurrency">-</div>
            </div>
        </div>
    </div>
</div>

<!-- Maps and Charts -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Global Weather Monitoring (Leaflet)</div>
            <div class="card-body p-0">
                <div id="map"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Data Visualization (Trends)</div>
            <div class="card-body">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">Risk Breakdown</div>
            <div class="card-body">
                <canvas id="riskPieChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- News Intelligence -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">News Intelligence & Sentiment Analysis</div>
            <div class="card-body" id="newsContainer">
                <div class="text-center text-muted">Loading latest supply chain news...</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section(\'scripts\')
<script>
    // Initialize Leaflet Map
    const map = L.map(\'map\').setView([20, 0], 2);
    L.tileLayer(\'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png\', {
        attribution: \'&copy; OpenStreetMap contributors &copy; CARTO\'
    }).addTo(map);

    let trendChart = null;
    let riskPieChart = null;

    function initCharts() {
        const ctxTrend = document.getElementById(\'trendChart\').getContext(\'2d\');
        trendChart = new Chart(ctxTrend, {
            type: \'line\',
            data: {
                labels: [\'2020\', \'2021\', \'2022\', \'2023\', \'2024\'],
                datasets: [{
                    label: \'Inflation Trend\',
                    data: [1, 2, 4, 3, 2], // Dummy initial
                    borderColor: \'#fcc419\',
                    tension: 0.4
                }]
            },
            options: { responsive: true, plugins: { legend: { labels: { color: \'#fff\' } } }, scales: { x: { ticks: { color: \'#aaa\' } }, y: { ticks: { color: \'#aaa\' } } } }
        });

        const ctxRisk = document.getElementById(\'riskPieChart\').getContext(\'2d\');
        riskPieChart = new Chart(ctxRisk, {
            type: \'doughnut\',
            data: {
                labels: [\'Weather\', \'Inflation\', \'Exchange\', \'News\'],
                datasets: [{
                    data: [25, 25, 25, 25],
                    backgroundColor: [\'#4dabf7\', \'#fcc419\', \'#51cf66\', \'#ff6b6b\']
                }]
            },
            options: { responsive: true, plugins: { legend: { position: \'bottom\', labels: { color: \'#fff\' } } } }
        });
    }

    function loadDashboardData(countryCode) {
        // Fetch API Data
        fetch(`/api/risk/${countryCode}`)
            .then(res => res.json())
            .then(data => {
                // Update stats
                document.getElementById(\'valRiskScore\').innerText = Math.round(data.risk.total_risk);
                let label = "Low Risk";
                let colorClass = "risk-low";
                if(data.risk.total_risk > 30) { label = "Medium Risk"; colorClass = "risk-medium"; }
                if(data.risk.total_risk > 60) { label = "High Risk"; colorClass = "risk-high"; }
                
                const labelEl = document.getElementById(\'valRiskLabel\');
                labelEl.innerText = label;
                labelEl.className = colorClass + " fw-bold";

                document.getElementById(\'valGdp\').innerText = data.inflation && data.inflation[1] ? (data.inflation[1][0].value || "N/A") + "%" : "N/A"; // using inflation as placeholder for now
                document.getElementById(\'valInflation\').innerText = data.inflation && data.inflation[1] ? (data.inflation[1][0].value || "N/A") + "%" : "N/A";

                // Update charts
                riskPieChart.data.datasets[0].data = [
                    data.risk.weather_risk,
                    data.risk.inflation_risk,
                    data.risk.exchange_rate_risk,
                    data.risk.news_risk
                ];
                riskPieChart.update();
                
                // Add Marker to Map (dummy coords for demo)
                L.marker([51.5, -0.09]).addTo(map)
                    .bindPopup(`<b>${data.country.name}</b><br>Risk: ${Math.round(data.risk.total_risk)}`)
                    .openPopup();
                
                // Render News
                renderNews(data.news);
            })
            .catch(err => console.error(err));
            
        // Fetch Currency
        fetch(`/api/currency`)
            .then(res => res.json())
            .then(data => {
                // Dummy logic
                document.getElementById(\'valCurrency\').innerText = data.rates ? "Data loaded" : "N/A";
            });
    }

    function renderNews(articles) {
        let html = \'<div class="list-group list-group-flush">\';
        if (articles.length === 0) {
            html += \'<div class="list-group-item bg-transparent text-white">No news found or API key required.</div>\';
        }
        articles.forEach(a => {
            let badgeClass = "bg-secondary";
            if(a.sentiment_analysis.sentiment === "Positive") badgeClass = "bg-success";
            if(a.sentiment_analysis.sentiment === "Negative") badgeClass = "bg-danger";
            
            html += `
            <a href="${a.url}" target="_blank" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1">${a.title}</h6>
                    <small><span class="badge ${badgeClass}">${a.sentiment_analysis.sentiment}</span></small>
                </div>
                <p class="mb-1 small text-muted">${a.description}</p>
            </a>`;
        });
        html += \'</div>\';
        document.getElementById(\'newsContainer\').innerHTML = html;
    }

    document.addEventListener("DOMContentLoaded", () => {
        initCharts();
        loadDashboardData(document.getElementById(\'countrySelect\').value);
        
        document.getElementById(\'countrySelect\').addEventListener(\'change\', (e) => {
            loadDashboardData(e.target.value);
        });
        
        document.getElementById(\'btnRefresh\').addEventListener(\'click\', () => {
            loadDashboardData(document.getElementById(\'countrySelect\').value);
        });
    });
</script>
@endsection
';

file_put_contents("$viewsDir/layouts/app.blade.php", $layout);
file_put_contents("$viewsDir/dashboard.blade.php", $dashboard);

$webRoutes = '
<?php

use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("dashboard");
});
';

file_put_contents(__DIR__ . '/routes/web.php', ltrim($webRoutes));
echo "Created views and updated routes/web.php\n";

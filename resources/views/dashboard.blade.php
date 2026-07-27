@extends('layouts.app')

@section('content')

<!-- Global Loader -->
<div id="globalLoader" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(255,255,255,0.85); backdrop-filter:blur(6px); z-index:9999; justify-content:center; align-items:center; flex-direction:column;">
    <div class="spinner-border text-primary" role="status" style="width:3.5rem; height:3.5rem; color:#6366f1 !important;">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="mt-3 fw-bold" style="letter-spacing:1px; color:#1e293b;">Mengambil data terbaru...</div>
</div>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <h1 class="h3 fw-800" style="color: #0f172a;">Dashboard Global</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <select class="form-select form-select-sm" id="countrySelect" style="border-radius: 10px; padding: 8px 16px; font-weight: 600; color: #475569; border-color: #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            @foreach($countries as $c)
                <option value="{{ $c->code }}" {{ $c->code == 'ID' ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<style>
    .stat-cards-row { gap: 1rem; margin-bottom: 24px; }

    .stat-card-min {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 20px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .stat-card-min:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }

    .stat-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .icon-box {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
    }

    /* Minimalist Accents */
    .acc-risk .icon-box { background: rgba(244, 63, 94, 0.1); color: #f43f5e; box-shadow: 0 0 12px rgba(244, 63, 94, 0.2); }
    .acc-gdp  .icon-box { background: rgba(16, 185, 129, 0.1); color: #10b981; box-shadow: 0 0 12px rgba(16, 185, 129, 0.2); }
    .acc-inf  .icon-box { background: rgba(245, 158, 11, 0.1); color: #f59e0b; box-shadow: 0 0 12px rgba(245, 158, 11, 0.2); }
    .acc-exc  .icon-box { background: rgba(99, 102, 241, 0.1); color: #6366f1; box-shadow: 0 0 12px rgba(99, 102, 241, 0.2); }
    .acc-wx   .icon-box { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; box-shadow: 0 0 12px rgba(14, 165, 233, 0.2); }

    .stat-label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.5px;
        margin: 0;
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    
    .stat-sub {
        font-size: 0.8rem;
        color: #94a3b8;
        font-weight: 500;
    }

    /* Badges */
    .badge-soft-success { background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 6px; font-weight: 600; }
    .badge-soft-warning { background: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 6px; font-weight: 600; }
    .badge-soft-danger  { background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 6px; font-weight: 600; }
</style>

<div class="row stat-cards-row">
    <!-- Risk Score -->
    <div class="col-xl col-md-4 col-sm-6 mb-3 mb-xl-0">
        <div class="stat-card-min acc-risk">
            <div class="stat-header">
                <div class="icon-box"><i class="ph-fill ph-warning-circle"></i></div>
                <h3 class="stat-label">Skor Risiko</h3>
            </div>
            <div>
                <div class="stat-value" id="valRiskScore">—</div>
                <div id="valRiskLabel" class="stat-sub">Memuat...</div>
            </div>
        </div>
    </div>
    
    <!-- GDP -->
    <div class="col-xl col-md-4 col-sm-6 mb-3 mb-xl-0">
        <div class="stat-card-min acc-gdp">
            <div class="stat-header">
                <div class="icon-box"><i class="ph-fill ph-bank"></i></div>
                <h3 class="stat-label">PDB Negara</h3>
            </div>
            <div>
                <div class="stat-value" id="valGdp">—</div>
                <div class="stat-sub">Dolar AS (USD)</div>
            </div>
        </div>
    </div>
    
    <!-- Inflation -->
    <div class="col-xl col-md-4 col-sm-6 mb-3 mb-xl-0">
        <div class="stat-card-min acc-inf">
            <div class="stat-header">
                <div class="icon-box"><i class="ph-fill ph-trend-up"></i></div>
                <h3 class="stat-label">Tingkat Inflasi</h3>
            </div>
            <div>
                <div class="stat-value" id="valInflation">—</div>
                <div class="stat-sub">Tahunan (YoY)</div>
            </div>
        </div>
    </div>
    
    <!-- Exchange Rate -->
    <div class="col-xl col-md-6 col-sm-6 mb-3 mb-xl-0">
        <div class="stat-card-min acc-exc">
            <div class="stat-header">
                <div class="icon-box"><i class="ph-fill ph-currency-circle-dollar"></i></div>
                <h3 class="stat-label">Nilai Tukar</h3>
            </div>
            <div>
                <div class="stat-value" id="valCurrency">—</div>
                <div class="stat-sub" id="valCurrencyLabel">vs USD</div>
            </div>
        </div>
    </div>
    
    <!-- Weather -->
    <div class="col-xl col-md-6 col-sm-12 mb-3 mb-xl-0">
        <div class="stat-card-min acc-wx">
            <div class="stat-header">
                <div class="icon-box"><i class="ph-fill ph-cloud-sun"></i></div>
                <h3 class="stat-label">Cuaca Lokal</h3>
            </div>
            <div>
                <div class="stat-value" id="valWeatherTemp">—</div>
                <div class="stat-sub" id="valWeatherWind">Angin: —</div>
            </div>
        </div>
    </div>
</div>

<!-- Maps and Content -->
<div class="row g-4">
    <!-- Map Section -->
    <div class="col-lg-8">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-800 mb-0 text-dark"><i class="ph-fill ph-map-pin text-primary me-2"></i> Pemantauan Geografis & Pelabuhan</h5>
                <span class="badge bg-light text-dark border"><i class="ph ph-arrows-out"></i> Live View</span>
            </div>
            <div class="card-body p-4 pt-2">
                <div id="map" style="border-radius: 16px; border: 1px solid #e2e8f0; height: 450px;"></div>
            </div>
        </div>
    </div>
    
    <!-- Right Sidebar (Charts & News) -->
    <div class="col-lg-4">
        <!-- Pie Chart -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h6 class="fw-bold mb-0 text-dark">Distribusi Risiko</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 220px; position: relative;">
                    <canvas id="riskPieChart"></canvas>
                </div>
            </div>
        </div>

        <!-- News Intelligence -->
        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0 text-dark"><i class="ph-fill ph-newspaper text-primary me-2"></i> Intelijen Berita</h6>
            </div>
            <div class="card-body p-0">
                <div id="newsContainer" style="max-height: 300px; overflow-y: auto;">
                    <div class="text-center text-muted p-4">Memuat berita terkini...</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Initialize Leaflet Map
    const weatherMap = L.map('map').setView([20, 0], 2);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(weatherMap);

    let riskPieChart = null;
    let portMarkers = [];

    function initCharts() {
        const ctxRisk = document.getElementById('riskPieChart').getContext('2d');
        riskPieChart = new Chart(ctxRisk, {
            type: 'doughnut',
            data: {
                labels: ['Cuaca', 'Inflasi', 'Kurs', 'Berita'],
                datasets: [{
                    data: [25, 25, 25, 25],
                    backgroundColor: ['#0ea5e9', '#f59e0b', '#6366f1', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { 
                    legend: { position: 'right', labels: { usePointStyle: true, padding: 20, font: { family: "'Outfit', sans-serif" } } } 
                } 
            }
        });
    }

    async function loadData(countryCode) {
        document.getElementById('globalLoader').style.display = 'flex';
        try {
            // Fetch API Data
            const riskRes = await fetch(`/api/risk/${countryCode}`);
            const data = await riskRes.json();
            
            // Update stats
            document.getElementById('valRiskScore').innerText = Math.round(data.risk.total_risk);
            let label = "Risiko Rendah";
            let badgeClass = "badge-soft-success";
            if(data.risk.total_risk > 30) { label = "Risiko Sedang"; badgeClass = "badge-soft-warning"; }
            if(data.risk.total_risk > 60) { label = "Risiko Tinggi"; badgeClass = "badge-soft-danger"; }
            
            // Add map panning
            if (data.country.latitude && data.country.longitude) {
                weatherMap.flyTo([data.country.latitude, data.country.longitude], 5, { duration: 1.5 });
            }

            const labelEl = document.getElementById('valRiskLabel');
            labelEl.innerHTML = `<span class="${badgeClass}">${label}</span>`;

            // Format GDP (convert to Billions/Trillions)
            let gdpText = "N/A";
            if (data.gdp && data.gdp[1] && data.gdp[1][0] && data.gdp[1][0].value) {
                let gdpVal = data.gdp[1][0].value;
                if (gdpVal > 1000000000000) {
                    gdpText = "$" + (gdpVal / 1000000000000).toFixed(2) + "T";
                } else if (gdpVal > 1000000000) {
                    gdpText = "$" + (gdpVal / 1000000000).toFixed(2) + "B";
                } else {
                    gdpText = "$" + gdpVal.toLocaleString();
                }
            }
            document.getElementById('valGdp').innerText = gdpText;

            document.getElementById('valInflation').innerText = data.inflation && data.inflation[1] && data.inflation[1][0] ? parseFloat(data.inflation[1][0].value).toFixed(2) + "%" : "N/A";

            // Format Weather
            if (data.weather && data.weather.current_weather) {
                document.getElementById('valWeatherTemp').innerText = data.weather.current_weather.temperature + "°C";
                document.getElementById('valWeatherWind').innerText = "Angin: " + data.weather.current_weather.windspeed + " km/h";
            } else {
                document.getElementById('valWeatherTemp').innerText = "N/A";
                document.getElementById('valWeatherWind').innerText = "Angin: N/A";
            }

            // Update charts
            riskPieChart.data.datasets[0].data = [
                data.risk.weather_risk,
                data.risk.inflation_risk,
                data.risk.exchange_rate_risk,
                data.risk.news_risk
            ];
            riskPieChart.update();
            
            // Render News
            renderNews(data.news);

            // Fetch Currency
            const countryCurrency = data.country.currency;
            try {
                const curRes = await fetch(`/api/currency?base=USD`);
                const curData = await curRes.json();
                let rate = "N/A";
                if (curData.conversion_rates && countryCurrency) {
                    rate = curData.conversion_rates[countryCurrency];
                    if (rate) rate = rate.toFixed(2);
                }
                document.getElementById('valCurrency').innerText = rate ? rate : "N/A";
                document.getElementById('valCurrencyLabel').innerText = countryCurrency ? `${countryCurrency} vs USD` : "vs USD";
            } catch(e) {
                document.getElementById('valCurrency').innerText = "Error";
            }

            // Fetch and show ports for the selected country
            try {
                const portsRes = await fetch("/api/ports");
                const ports = await portsRes.json();
                
                // Clear old markers
                portMarkers.forEach(m => weatherMap.removeLayer(m));
                portMarkers = [];
                
                // Filter ports for the selected country
                const countryPorts = ports.filter(p => p.country_code === countryCode);
                countryPorts.forEach(p => {
                    // Create custom marker icon using Phosphor
                    const customIcon = L.divIcon({
                        className: 'custom-port-marker',
                        html: '<div style="background:#6366f1; color:white; width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 8px rgba(99,102,241,0.5);"><i class="ph-fill ph-anchor"></i></div>',
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });

                    const marker = L.marker([p.latitude, p.longitude], {icon: customIcon}).addTo(weatherMap)
                        .bindPopup(`<div style="font-family:\'Outfit\',sans-serif; text-align:center;"><b>${p.name}</b><br><span style="color:#64748b; font-size:12px;">Pelabuhan Logistik</span></div>`);
                    portMarkers.push(marker);
                });
            } catch(e) {
                console.error("Failed to load ports", e);
            }
        } catch(err) {
            console.error(err);
        } finally {
            document.getElementById('globalLoader').style.display = 'none';
        }
    }

    function renderNews(articles) {
        let html = '<div class="list-group list-group-flush">';
        if (!articles || articles.length === 0) {
            html += '<div class="list-group-item bg-transparent text-center text-muted p-4">Tidak ada berita terbaru.</div>';
        } else {
            articles.forEach(a => {
                let badgeClass = "badge-soft-warning";
                let sentText = a.sentiment_analysis?.sentiment || "Netral";
                if(sentText === "Positive") { sentText = "Positif"; badgeClass = "badge-soft-success"; }
                if(sentText === "Negative") { sentText = "Negatif"; badgeClass = "badge-soft-danger"; }
                
                html += `
                <a href="${a.url}" target="_blank" class="list-group-item list-group-item-action px-4 py-3 border-bottom" style="transition: background 0.2s;">
                    <div class="d-flex w-100 justify-content-between mb-1">
                        <h6 class="mb-0 fw-bold" style="font-size: 0.95rem; color: #0f172a; line-height:1.4;">${a.title}</h6>
                    </div>
                    <div class="mt-2 d-flex align-items-center justify-content-between">
                        <span class="${badgeClass}" style="font-size: 0.75rem;">${sentText}</span>
                        <small class="text-muted" style="font-size: 0.75rem;"><i class="ph ph-arrow-square-out me-1"></i> Baca selengkapnya</small>
                    </div>
                </a>`;
            });
        }
        html += '</div>';
        document.getElementById('newsContainer').innerHTML = html;
    }

    document.addEventListener("DOMContentLoaded", () => {
        initCharts();
        
        const urlParams = new URLSearchParams(window.location.search);
        const countryParam = urlParams.get('country');
        const countrySelect = document.getElementById('countrySelect');
        
        if (countryParam) {
            let optionExists = [...countrySelect.options].some(o => o.value === countryParam);
            if(optionExists) {
                countrySelect.value = countryParam;
            }
        }

        loadData(countrySelect.value);
        
        countrySelect.addEventListener('change', (e) => {
            loadData(e.target.value);
        });
    });
</script>
<style>
    /* Custom Scrollbar for News */
    #newsContainer::-webkit-scrollbar { width: 6px; }
    #newsContainer::-webkit-scrollbar-track { background: #f1f5f9; }
    #newsContainer::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    #newsContainer::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
@endsection

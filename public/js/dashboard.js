/**
 * Dashboard JavaScript - Global Supply Chain Monitoring
 * Features: Leaflet Peta, Chart.js Visualisasi, Risk Scoring, Lexicon Sentiment, Smart Filters, Admin CRUD Mockup
 */

// Global State
let map;
let mapRoutes = [];
let mapMarkers = [];
let charts = {};
let favoriteCountries = ['Indonesia', 'Germany'];
let activeWeatherMarker = null;

// Lexicon Dictionaries for Sentiment Analysis (matches reference PDF)
const positiveWords = ['growth', 'increase', 'profit', 'stable', 'improve', 'success', 'recovery', 'strong', 'stabil', 'meningkat', 'aman', 'lancar', 'untung', 'pulih'];
const negativeWords = ['war', 'crisis', 'inflation', 'delay', 'disaster', 'conflict', 'decrease', 'strike', 'risk', 'tariff', 'congestion', 'drop', 'perang', 'krisis', 'inflasi', 'terlambat', 'bencana', 'konflik', 'menurun', 'mogok', 'risiko', 'kemacetan', 'turun'];

document.addEventListener('DOMContentLoaded', function () {
    // 1. Initialize Tabs navigation
    initTabs();

    // 2. Initialize Leaflet Map
    initMap();

    // 3. Initialize Charts (Chart.js)
    initCharts();

    // 4. Load Sparklines
    initSparklines();

    // 5. Initialize Smart Filters
    initSmartFilters();

    // 5b. Initialize Main Country Selector
    initMainCountrySelector();

    // 6. Setup Shipment Table Expandables
    initShipmentExpandables();

    // 7. Setup Country Intel Dashboard & Comparison
    initCountryIntel();

    // 8. Setup Currency Impact Dashboard
    initCurrencyImpact();

    // 9. Setup News Sentiment Analysis
    initNewsSentinel();

    // 10. Setup Favorites Watchlist
    renderFavorites();

    // 11. Setup Admin Dashboard Simulation
    initAdminConsole();
});

/* ==========================================================================
   TABS SWITCHING SYSTEM
   ========================================================================== */
function initTabs() {
    const menuLinks = document.querySelectorAll('.sidebar-menu .menu-link');
    menuLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            
            // Remove active class from menu items
            document.querySelectorAll('.sidebar-menu .menu-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to clicked menu item
            this.parentElement.classList.add('active');
            
            // Hide all tab panels
            document.querySelectorAll('.tab-content-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            
            // Show corresponding panel
            const tabId = this.getAttribute('data-tab');
            const targetPanel = document.getElementById(tabId + '-tab');
            if (targetPanel) {
                targetPanel.classList.add('active');
                
                // Recalculate Leaflet map size if map tab is active (prevents grey tile bugs)
                if (tabId === 'control-center' && map) {
                    setTimeout(() => {
                        map.invalidateSize();
                    }, 200);
                }
            }

            // Update Top Header Page Title
            document.getElementById('header-page-title').innerText = this.querySelector('span').innerText;
        });
    });
}

/* ==========================================================================
   GEOSPATIAL VISUALIZATION (LEAFLET.JS MAP)
   ========================================================================== */
function initMap() {
    const mapElement = document.getElementById('map-container');
    if (!mapElement) return;

    // Center map around a neutral location (e.g. South East Asia/Central)
    map = L.map('map-container', {
        center: [15.0, 60.0],
        zoom: 2,
        minZoom: 2,
        maxZoom: 8,
        zoomControl: true,
        attributionControl: false
    });

    // Minimalist monochrome vector style map tiles (CartoDB Positron)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    // Load markers and routes
    renderMapData();
}

function renderMapData() {
    // Clear existing
    mapRoutes.forEach(r => map.removeLayer(r));
    mapMarkers.forEach(m => map.removeLayer(m));
    mapRoutes = [];
    mapMarkers = [];

    // 1. Plot Ports (from global dataset)
    globalPortsData.forEach(port => {
        let statusColor = '#84CC16'; // Lime Electric (Smooth)
        if (port.status === 'Congested') statusColor = '#F97316'; // Electric Orange (Congested)
        if (port.status === 'Critical') statusColor = '#8B5CF6'; // Electric Violet (Critical/Customs Issues)

        // Custom pulsing divIcon for premium glow effect
        const glowIcon = L.divIcon({
            className: 'custom-div-icon',
            html: `<div style="
                width: 14px; 
                height: 14px; 
                background-color: ${statusColor}; 
                border: 2px solid #ffffff; 
                border-radius: 50%; 
                box-shadow: 0 0 10px ${statusColor}, 0 0 20px ${statusColor};"
                class="map-pulse-marker"></div>`,
            iconSize: [14, 14],
            iconAnchor: [7, 7]
        });

        const marker = L.marker([port.lat, port.lng], { icon: glowIcon }).addTo(map);
        
        // Popup
        marker.bindPopup(`
            <div class="p-1">
                <h6 class="mb-1 text-white font-weight-bold" style="font-size:0.9rem">${port.name} (${port.code})</h6>
                <div class="text-secondary small mb-1">Negara: <span class="text-white">${port.country}</span></div>
                <div class="text-secondary small">Status Pelabuhan: 
                    <span style="color:${statusColor}; font-weight:bold">${port.status}</span>
                </div>
            </div>
        `);

        // Hover Tooltip
        marker.bindTooltip(`${port.name} (${port.code})`, {
            direction: 'top',
            offset: [0, -10],
            opacity: 0.9
        });

        mapMarkers.push(marker);
    });

    // 2. Draw Curved Routes for Active Shipments
    globalShipmentsData.forEach(shipment => {
        // Find if this shipment matches current filters
        if (!shouldShowShipment(shipment)) return;

        let statusColor = '#84CC16'; // Lime Electric (In-Transit / Customs Cleared)
        if (shipment.status === 'Port Congestion') statusColor = '#F97316'; // Electric Orange (Congestion)
        if (shipment.status === 'Demurrage Risk' || shipment.risk_level === 'High Risk') statusColor = '#8B5CF6'; // Electric Violet

        const start = [shipment.origin_lat, shipment.origin_lng];
        const end = [shipment.dest_lat, shipment.dest_lng];

        // Draw curved bezier line points
        const curvePoints = getBezierPoints(start, end);
        
        const polyline = L.polyline(curvePoints, {
            color: statusColor,
            weight: 3.5,
            opacity: 0.85,
            dashArray: shipment.status === 'In-Transit' ? '8, 8' : null, // Dashed line for in-transit
            lineJoin: 'round'
        }).addTo(map);

        // Bind interactive popup
        polyline.bindPopup(`
            <div class="p-1">
                <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom border-secondary">
                    <span class="text-white font-weight-bold" style="font-family:var(--font-mono)">${shipment.id}</span>
                    <span class="badge" style="background-color:${statusColor}; color:#fff; font-size:0.7rem">${shipment.status}</span>
                </div>
                <div class="text-secondary small mb-1">Rute: <span class="text-white">${shipment.origin} &rarr; ${shipment.dest}</span></div>
                <div class="text-secondary small mb-1">ETA: <span class="text-white">${shipment.eta}</span></div>
                <div class="text-secondary small">Skor Risiko: <span class="text-white font-weight-bold">${shipment.risk_score}%</span></div>
            </div>
        `);

        // Pulse / Hover effect on route lines
        polyline.on('mouseover', function(e) {
            this.setStyle({ weight: 5, opacity: 1.0 });
        });
        polyline.on('mouseout', function(e) {
            this.setStyle({ weight: 3.5, opacity: 0.85 });
        });

        mapRoutes.push(polyline);
    });
}

/**
 * Calculates intermediate coordinates along a quadratic Bezier curve
 */
function getBezierPoints(start, end) {
    let midLat = (start[0] + end[0]) / 2;
    let midLng = (start[1] + end[1]) / 2;
    
    let dx = end[1] - start[1];
    let dy = end[0] - start[0];
    let dist = Math.sqrt(dx * dx + dy * dy);
    
    // Curvature factor - scale with distance
    let offset = dist * 0.15;
    
    // Perpendicular vector for the curve bump
    let px = -dy;
    let py = dx;
    let plen = Math.sqrt(px * px + py * py);
    
    let pNLat = midLat + (px / plen) * offset;
    let pNLng = midLng + (py / plen) * offset;
    
    // Generate points along quadratic Bezier curve
    let points = [];
    for (let t = 0; t <= 1.001; t += 0.05) {
        let lat = (1 - t) * (1 - t) * start[0] + 2 * (1 - t) * t * pNLat + t * t * end[0];
        let lng = (1 - t) * (1 - t) * start[1] + 2 * (1 - t) * t * pNLng + t * t * end[1];
        points.push([lat, lng]);
    }
    return points;
}

/* ==========================================================================
   SMART FILTERS LOGIC
   ========================================================================== */
let activeFilters = {
    continent: 'All',
    mode: 'All',
    risk: 'All'
};

function initSmartFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            // Find peers in the same filter group
            const group = this.closest('.filter-group').getAttribute('data-filter-group');
            const groupButtons = this.closest('.filter-group').querySelectorAll('.filter-btn');
            
            groupButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Update filter state
            activeFilters[group] = this.getAttribute('data-value');
            
            // Execute filter
            applyFilters();
        });
    });
}

function shouldShowShipment(shipment) {
    // 1. Filter by Continent
    if (activeFilters.continent !== 'All') {
        const destPort = globalPortsData.find(p => shipment.dest.includes(p.name));
        const originPort = globalPortsData.find(p => shipment.origin.includes(p.name));
        const matchesDest = destPort && destPort.continent === activeFilters.continent;
        const matchesOrigin = originPort && originPort.continent === activeFilters.continent;
        if (!matchesDest && !matchesOrigin) return false;
    }
    
    // 2. Filter by Mode
    if (activeFilters.mode !== 'All' && shipment.mode !== activeFilters.mode) {
        return false;
    }
    
    // 3. Filter by Risk
    if (activeFilters.risk !== 'All') {
        const riskClass = shipment.risk_level.split(' ')[0] + ' Risk'; // "Low Risk", "Medium Risk", "High Risk"
        if (riskClass !== activeFilters.risk) return false;
    }
    
    return true;
}

function applyFilters() {
    const rows = document.querySelectorAll('#shipments-table-body tr.cargo-row');
    let totalActive = 0;
    let customsCleared = 0;
    let activeAnomalies = 0;

    rows.forEach(row => {
        const cargoId = row.getAttribute('data-cargo-id');
        const shipment = globalShipmentsData.find(s => s.id === cargoId);
        
        if (shipment && shouldShowShipment(shipment)) {
            row.style.display = '';
            
            // Increment counters
            totalActive++;
            if (shipment.status === 'Customs Cleared') customsCleared++;
            if (shipment.status === 'Port Congestion' || shipment.status === 'Demurrage Risk') activeAnomalies++;
        } else {
            row.style.display = 'none';
            // Hide details row if visible
            const detailRow = document.getElementById('detail-' + cargoId);
            if (detailRow) {
                detailRow.classList.remove('show');
            }
        }
    });

    // Update Overview Cards dynamically!
    document.getElementById('ov-total-shipments').innerText = totalActive;
    document.getElementById('ov-customs-cleared').innerText = customsCleared;
    document.getElementById('ov-active-anomalies').innerText = activeAnomalies;

    // Refresh Map routes based on filters
    renderMapData();
}

/* ==========================================================================
   SHIPMENT TABLE & SPARKLINE GRAPH RENDERINGS
   ========================================================================== */
function initShipmentExpandables() {
    const tableBody = document.getElementById('shipments-table-body');
    if (!tableBody) return;

    tableBody.addEventListener('click', function (e) {
        const cargoRow = e.target.closest('tr.cargo-row');
        if (!cargoRow) return;

        const cargoId = cargoRow.getAttribute('data-cargo-id');
        const detailRow = document.getElementById('detail-' + cargoId);
        
        if (detailRow) {
            const isCurrentlyShown = detailRow.classList.contains('show');
            
            // Hide all other detail rows first
            document.querySelectorAll('.row-detail').forEach(row => {
                row.classList.remove('show');
            });

            if (!isCurrentlyShown) {
                detailRow.classList.add('show');
                // Redraw sparkline for container temp inside expanded details
                const shipment = globalShipmentsData.find(s => s.id === cargoId);
                if (shipment) {
                    setTimeout(() => {
                        drawSparkline('sparkline-detail-' + cargoId, shipment.sparkline, '#3B82F6');
                    }, 50);
                }
            }
        }
    });
}

function initSparklines() {
    globalShipmentsData.forEach(shipment => {
        let statusColor = '#3B82F6'; // default Electric Blue
        if (shipment.status === 'Customs Cleared') statusColor = '#84CC16'; // Lime
        if (shipment.status === 'Port Congestion') statusColor = '#F97316'; // Orange
        if (shipment.status === 'Demurrage Risk') statusColor = '#8B5CF6'; // Violet
        
        drawSparkline('sparkline-' + shipment.id, shipment.sparkline, statusColor);
    });
}

/**
 * Draws a lightweight sparkline graph on HTML5 canvas 
 */
function drawSparkline(canvasId, points, color) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    
    // Handle retina display scaling
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);

    ctx.clearRect(0, 0, rect.width, rect.height);

    const max = Math.max(...points);
    const min = Math.min(...points);
    const range = max - min || 1;

    ctx.beginPath();
    ctx.strokeStyle = color;
    ctx.lineWidth = 1.75;
    ctx.lineJoin = 'round';
    ctx.lineCap = 'round';

    for (let i = 0; i < points.length; i++) {
        let x = (i / (points.length - 1)) * rect.width;
        let y = rect.height - ((points[i] - min) / range) * (rect.height - 4) - 2;
        if (i === 0) {
            ctx.moveTo(x, y);
        } else {
            ctx.lineTo(x, y);
        }
    }
    ctx.stroke();
    
    // Draw area fill
    ctx.lineTo(rect.width, rect.height);
    ctx.lineTo(0, rect.height);
    ctx.closePath();
    
    const gradient = ctx.createLinearGradient(0, 0, 0, rect.height);
    gradient.addColorStop(0, hexToRgbA(color, 0.15));
    gradient.addColorStop(1, hexToRgbA(color, 0));
    ctx.fillStyle = gradient;
    ctx.fill();
}

function hexToRgbA(hex, alpha){
    let c;
    if(/^#([A-Fa-f0-9]{3}){1,2}$/.test(hex)){
        c= hex.substring(1).split('');
        if(c.length== 3){
            c= [c[0], c[0], c[1], c[1], c[2], c[2]];
        }
        c= '0x' + c.join('');
        return 'rgba('+[(c>>16)&255, (c>>8)&255, c&255].join(',')+','+alpha+')';
    }
    return 'rgba(0, 0, 0, ' + alpha + ')';
}

/* ==========================================================================
   COUNTRY HUB & RISK SCORING ENGINE
   ========================================================================== */
function initCountryIntel() {
    const countrySelect = document.getElementById('intel-country-select');
    if (!countrySelect) return;

    countrySelect.addEventListener('change', function () {
        updateCountryIntelView(this.value);
    });

    // Search Country Trigger
    const searchBtn = document.getElementById('search-country-btn');
    const searchInput = document.getElementById('search-country-input');
    if (searchBtn && searchInput) {
        searchBtn.addEventListener('click', function () {
            const query = searchInput.value.trim().toLowerCase();
            if (!query) return;

            // Find matching country
            const matchedKey = Object.keys(globalCountriesData).find(name => name.toLowerCase().includes(query));
            if (matchedKey) {
                countrySelect.value = matchedKey;
                updateCountryIntelView(matchedKey);
                searchInput.value = '';
            } else {
                alert('Negara tidak ditemukan dalam dataset monitoring.');
            }
        });
    }

    // Compare trigger buttons
    const triggerCompare = document.getElementById('compare-trigger-btn');
    if (triggerCompare) {
        triggerCompare.addEventListener('click', runComparison);
    }

    // Set Initial Country
    updateCountryIntelView('Indonesia');
}

function updateCountryIntelView(countryName) {
    const data = globalCountriesData[countryName];
    if (!data) return;

    // 1. Basic Stats
    document.getElementById('ct-gdp').innerText = data.gdp;
    document.getElementById('ct-inflation').innerText = data.inflation;
    document.getElementById('ct-population').innerText = data.population;
    document.getElementById('ct-currency').innerText = data.currency + " (" + data.exchange_rate.split(' ')[0] + ")";
    document.getElementById('ct-language').innerText = data.language;
    document.getElementById('ct-region').innerText = data.region;

    // 2. Weather conditions
    document.getElementById('wt-temp').innerText = data.weather.temp + '°C';
    document.getElementById('wt-rain').innerText = data.weather.rain + ' mm';
    document.getElementById('wt-wind').innerText = data.weather.wind + ' km/h';
    
    let stormIconClass = 'fa-sun text-warning';
    if (data.weather.storm === 'Medium') stormIconClass = 'fa-cloud-sun-rain text-primary';
    if (data.weather.storm === 'High') stormIconClass = 'fa-cloud-showers-heavy text-danger';
    
    document.getElementById('wt-storm').innerHTML = `<i class="fas ${stormIconClass} mr-1"></i> ${data.weather.storm} Risk`;

    // 3. Compute Risk Score dynamically
    const scores = calculateRiskScore(data);
    
    // Display Meter
    const scoreValEl = document.getElementById('risk-score-value');
    scoreValEl.innerText = scores.total + '%';
    
    // Gauge Coloring
    let riskColor = 'var(--lime-electric)';
    let riskLabel = 'Low Risk';
    if (scores.total >= 30 && scores.total < 60) {
        riskColor = 'var(--electric-orange)';
        riskLabel = 'Medium Risk';
    } else if (scores.total >= 60) {
        riskColor = '#EF4444'; // Red
        riskLabel = 'High Risk';
    }
    
    scoreValEl.style.color = riskColor;
    document.getElementById('risk-score-label').innerText = riskLabel;
    
    // Update individual factors list
    document.getElementById('rf-weather').innerText = scores.weather + '%';
    document.getElementById('rf-inflation').innerText = scores.inflation + '%';
    document.getElementById('rf-currency').innerText = scores.currency + '%';
    document.getElementById('rf-sentiment').innerText = scores.sentiment + '%';

    // 4. Update favorites button status
    const favBtn = document.getElementById('add-watchlist-btn');
    if (favBtn) {
        if (favoriteCountries.includes(countryName)) {
            favBtn.innerHTML = '<i class="fas fa-star text-warning mr-1"></i> Ditambahkan';
            favBtn.classList.remove('btn-outline-secondary');
            favBtn.classList.add('btn-light');
        } else {
            favBtn.innerHTML = '<i class="far fa-star mr-1"></i> Tambah ke Favorit';
            favBtn.classList.remove('btn-light');
            favBtn.classList.add('btn-outline-secondary');
        }

        // Click handler to toggle favorite state
        favBtn.onclick = function() {
            toggleFavorite(countryName);
        };
    }
}

/**
 * Calculates weighted risk score based on parameters
 */
function calculateRiskScore(countryData) {
    let weatherRisk = 5; // default low
    if (countryData.weather.storm === 'Medium') weatherRisk = 15;
    if (countryData.weather.storm === 'High') weatherRisk = 30;

    let infRate = parseFloat(countryData.inflation);
    let inflationRisk = 5;
    if (infRate >= 2.0 && infRate < 3.5) inflationRisk = 15;
    if (infRate >= 3.5) inflationRisk = 25;

    // Currency risk based on exchange rate magnitude
    let currencyRisk = 10;
    if (countryData.currency === 'IDR' || countryData.currency === 'INR') currencyRisk = 20; // more volatile compared to USD/EUR

    // Sentiment risk (Negative sentiment generates high risk score)
    let sentimentRisk = 5;
    if (countryData.sentiment.negative >= 20 && countryData.sentiment.negative < 30) sentimentRisk = 15;
    if (countryData.sentiment.negative >= 30) sentimentRisk = 30;

    let totalScore = weatherRisk + inflationRisk + currencyRisk + sentimentRisk;
    
    return {
        total: Math.min(totalScore, 100),
        weather: weatherRisk,
        inflation: inflationRisk,
        currency: currencyRisk,
        sentiment: sentimentRisk
    };
}

function toggleFavorite(countryName) {
    const idx = favoriteCountries.indexOf(countryName);
    if (idx > -1) {
        favoriteCountries.splice(idx, 1);
    } else {
        favoriteCountries.push(countryName);
    }
    
    // Refresh views
    updateCountryIntelView(countryName);
    renderFavorites();
}

function renderFavorites() {
    const container = document.getElementById('favorites-container');
    if (!container) return;

    if (favoriteCountries.length === 0) {
        container.innerHTML = `<div class="text-center py-4 text-slate-gray small">Tidak ada negara yang dipantau.</div>`;
        return;
    }

    container.innerHTML = '';
    favoriteCountries.forEach(name => {
        const data = globalCountriesData[name];
        if (!data) return;

        const scores = calculateRiskScore(data);
        let statusBadgeClass = 'risk-low';
        let statusText = 'Low Risk';
        if (scores.total >= 30 && scores.total < 60) {
            statusBadgeClass = 'risk-medium';
            statusText = 'Med Risk';
        } else if (scores.total >= 60) {
            statusBadgeClass = 'risk-high';
            statusText = 'High Risk';
        }

        const card = document.createElement('div');
        card.className = 'fav-card';
        card.innerHTML = `
            <div>
                <h6 class="mb-1 font-weight-bold" style="font-size:0.9rem">${data.name}</h6>
                <div class="small text-slate-gray">
                    <span class="mr-2"><i class="fas fa-temperature-high mr-1"></i>${data.weather.temp}°C</span>
                    <span>Kurs: ${data.currency}</span>
                </div>
            </div>
            <div class="text-right">
                <span class="badge-risk ${statusBadgeClass} d-block text-center mb-1" style="font-size: 0.7rem">${statusText}</span>
                <span class="text-mono font-weight-bold small">${scores.total}%</span>
            </div>
        `;

        // Click to view in intel panel
        card.style.cursor = 'pointer';
        card.addEventListener('click', () => {
            // Activate country tab
            document.querySelector('.sidebar-menu a[data-tab="country-intel"]').click();
            document.getElementById('intel-country-select').value = name;
            updateCountryIntelView(name);
        });

        container.appendChild(card);
    });
}

function runComparison() {
    const countryA = document.getElementById('compare-select-a').value;
    const countryB = document.getElementById('compare-select-b').value;
    
    if (countryA === countryB) {
        alert('Silakan pilih dua negara yang berbeda untuk dibandingkan.');
        return;
    }

    const dataA = globalCountriesData[countryA];
    const dataB = globalCountriesData[countryB];
    if (!dataA || !dataB) return;

    const scoresA = calculateRiskScore(dataA);
    const scoresB = calculateRiskScore(dataB);

    // Render comparison cells
    document.getElementById('comp-name-a').innerText = dataA.name;
    document.getElementById('comp-name-b').innerText = dataB.name;

    // GDP Comparison
    const gdpValA = parseFloat(dataA.gdp.replace(/,/g, ''));
    const gdpValB = parseFloat(dataB.gdp.replace(/,/g, ''));
    fillCompareRow('comp-gdp-a', 'comp-gdp-b', dataA.gdp, dataB.gdp, gdpValA > gdpValB);

    // Inflation Comparison (lower is winner)
    const infValA = parseFloat(dataA.inflation);
    const infValB = parseFloat(dataB.inflation);
    fillCompareRow('comp-inf-a', 'comp-inf-b', dataA.inflation, dataB.inflation, infValA < infValB);

    // Weather Storm Risk (lower score is winner)
    fillCompareRow('comp-wt-a', 'comp-wt-b', dataA.weather.storm + " Risk", dataB.weather.storm + " Risk", scoresA.weather < scoresB.weather);

    // Exchange Rate Currency comparison
    document.getElementById('comp-curr-a').innerText = dataA.exchange_rate;
    document.getElementById('comp-curr-b').innerText = dataB.exchange_rate;

    // Risk Score comparison (lower is winner)
    fillCompareRow('comp-risk-a', 'comp-risk-b', scoresA.total + '%', scoresB.total + '%', scoresA.total < scoresB.total);
}

function fillCompareRow(idA, idB, textA, textB, isAWinner) {
    const cellA = document.getElementById(idA);
    const cellB = document.getElementById(idB);
    
    cellA.innerText = textA;
    cellB.innerText = textB;

    cellA.className = 'compare-val';
    cellB.className = 'compare-val';

    if (isAWinner) {
        cellA.classList.add('winner');
    } else {
        cellB.classList.add('winner');
    }
}

/* ==========================================================================
   CURRENCY IMPACT & ANALYTICAL CHARTS (CHART.JS)
   ========================================================================== */
function initCharts() {
    // 1. GDP Comparison Chart (Bar Chart)
    const ctxGdp = document.getElementById('chart-gdp');
    if (ctxGdp) {
        const countryNames = Object.keys(globalCountriesData);
        const gdpValues = countryNames.map(name => parseFloat(globalCountriesData[name].gdp.replace(/,/g, '')));
        
        charts.gdp = new Chart(ctxGdp, {
            type: 'bar',
            data: {
                labels: countryNames,
                datasets: [{
                    label: 'GDP (Miliar USD)',
                    data: gdpValues,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'var(--electric-blue)',
                    borderWidth: 1.5,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        grid: { color: '#E2E8F0' },
                        ticks: { color: 'var(--slate-gray)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: 'var(--slate-gray)' }
                    }
                }
            }
        });
    }

    // 2. Inflation & Risk Trend (Line Combo Chart)
    const ctxTrend = document.getElementById('chart-trends');
    if (ctxTrend) {
        const countryNames = Object.keys(globalCountriesData);
        const inflationValues = countryNames.map(name => parseFloat(globalCountriesData[name].inflation));
        const riskValues = countryNames.map(name => calculateRiskScore(globalCountriesData[name]).total);

        charts.trend = new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: countryNames,
                datasets: [
                    {
                        label: 'Skor Risiko (%)',
                        data: riskValues,
                        borderColor: 'var(--electric-violet)',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Inflasi (%)',
                        data: inflationValues,
                        borderColor: 'var(--electric-orange)',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointStyle: 'rectRot',
                        radius: 5,
                        tension: 0.1,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        position: 'left',
                        grid: { color: '#E2E8F0' },
                        ticks: { color: 'var(--slate-gray)' },
                        title: { display: true, text: 'Risiko %' }
                    },
                    y1: {
                        position: 'right',
                        grid: { display: false },
                        ticks: { color: 'var(--slate-gray)' },
                        title: { display: true, text: 'Inflasi %' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: 'var(--slate-gray)' }
                    }
                }
            }
        });
    }
}

function initCurrencyImpact() {
    const calcInput = document.getElementById('curr-usd-amount');
    const calcSelect = document.getElementById('curr-target-select');
    const calcResultVal = document.getElementById('curr-calc-result');
    const calcResultText = document.getElementById('curr-calc-text');
    
    if (calcInput && calcSelect && calcResultVal) {
        const updateConvert = () => {
            const amount = parseFloat(calcInput.value) || 0;
            const targetCountry = calcSelect.value;
            const countryData = globalCountriesData[targetCountry];
            
            if (countryData) {
                const converted = amount * countryData.rate_val;
                
                // Formatter
                let formattedResult = new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: countryData.currency
                }).format(converted);
                
                calcResultVal.innerText = formattedResult;
                calcResultText.innerText = `${amount} USD = ${formattedResult} (${countryData.currency}) dengan kurs 1 USD = ${countryData.exchange_rate.split(' ')[0]} ${countryData.currency}`;
            }
        };

        calcInput.addEventListener('input', updateConvert);
        calcSelect.addEventListener('change', updateConvert);
        
        // Init trigger conversion
        updateConvert();
    }
}

/* ==========================================================================
   NEWS SENTINEL (LEXICON SENTIMENT ANALYSIS)
   ========================================================================== */
function initNewsSentinel() {
    const newsContainer = document.getElementById('news-sentinel-container');
    if (!newsContainer) return;

    // Load news feed list
    renderNewsFeed();

    // Word dictionary analysis view triggers
    const newsModal = document.getElementById('news-analysis-modal');
    if (newsModal) {
        // Modal logic (Bootstrap automatic modals)
    }
}

function renderNewsFeed() {
    const container = document.getElementById('news-sentinel-container');
    if (!container) return;

    container.innerHTML = '';
    globalNewsData.forEach(article => {
        // Compute sentiment for this snippet
        const analysis = runLexiconAnalysis(article.title + " " + article.snippet);

        const card = document.createElement('div');
        card.className = 'news-item';
        card.innerHTML = `
            <div class="news-meta">
                <span class="news-category">${article.category}</span>
                <span>${article.date}</span>
                <span>&bull;</span>
                <span class="text-charcoal font-weight-bold">${article.country}</span>
            </div>
            <h5 class="news-title">${article.title}</h5>
            <p class="news-snippet">${article.snippet}</p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="news-sentiment-badge sentiment-${analysis.sentiment.toLowerCase()}">
                    <i class="fas ${analysis.sentiment === 'Positive' ? 'fa-smile text-success' : (analysis.sentiment === 'Negative' ? 'fa-frown text-danger' : 'fa-meh text-secondary')}"></i>
                    Sentimen: ${analysis.sentiment}
                </span>
                <button class="btn btn-sm btn-outline-primary" onclick="showNewsAnalysisDetails(${article.id})">
                    <i class="fas fa-brain mr-1"></i> Analisis Lexicon
                </button>
            </div>
        `;
        container.appendChild(card);
    });
}

/**
 * Lexicon analysis function matching PDF business logic
 */
function runLexiconAnalysis(text) {
    const cleanWords = text.toLowerCase()
        .replace(/[.,\/#!$%\^&\*;:{}=\-_`~()?"']/g, "")
        .split(/\s+/);
        
    let posScore = 0;
    let negScore = 0;
    let posMatched = [];
    let negMatched = [];

    cleanWords.forEach(word => {
        if (positiveWords.includes(word)) {
            posScore++;
            posMatched.push(word);
        }
        if (negativeWords.includes(word)) {
            negScore++;
            negMatched.push(word);
        }
    });

    let sentiment = 'Neutral';
    if (posScore > negScore) {
        sentiment = 'Positive';
    } else if (negScore > posScore) {
        sentiment = 'Negative';
    }

    return {
        sentiment: sentiment,
        positiveScore: posScore,
        negativeScore: negScore,
        positiveWordsMatched: [...new Set(posMatched)],
        negativeWordsMatched: [...new Set(negMatched)]
    };
}

// Global modal trigger helper
window.showNewsAnalysisDetails = function(articleId) {
    const article = globalNewsData.find(n => n.id === articleId);
    if (!article) return;

    const analysis = runLexiconAnalysis(article.title + " " + article.snippet);

    document.getElementById('an-news-title').innerText = article.title;
    document.getElementById('an-news-snippet').innerText = `"${article.snippet}"`;
    
    // Scores
    document.getElementById('an-pos-score').innerText = analysis.positiveScore;
    document.getElementById('an-neg-score').innerText = analysis.negativeScore;
    document.getElementById('an-final-sentiment').innerText = analysis.sentiment;
    
    // Set colors
    const sentimentBadge = document.getElementById('an-final-sentiment');
    sentimentBadge.className = 'badge px-3 py-2 text-white';
    if (analysis.sentiment === 'Positive') sentimentBadge.style.backgroundColor = 'var(--lime-electric)';
    if (analysis.sentiment === 'Neutral') sentimentBadge.style.backgroundColor = 'var(--slate-gray)';
    if (analysis.sentiment === 'Negative') sentimentBadge.style.backgroundColor = '#EF4444';

    // Word matched lists
    const posList = document.getElementById('an-pos-words');
    const negList = document.getElementById('an-neg-words');

    posList.innerHTML = analysis.positiveWordsMatched.length === 0 
        ? '<span class="text-muted small">None</span>'
        : analysis.positiveWordsMatched.map(w => `<span class="badge bg-success text-white m-1">${w}</span>`).join('');
        
    negList.innerHTML = analysis.negativeWordsMatched.length === 0 
        ? '<span class="text-muted small">None</span>'
        : analysis.negativeWordsMatched.map(w => `<span class="badge bg-danger text-white m-1">${w}</span>`).join('');

    // Trigger Bootstrap Modal manually
    const modalEl = document.getElementById('news-analysis-modal');
    const modalInstance = new bootstrap.Modal(modalEl);
    modalInstance.show();
};

/* ==========================================================================
   ADMIN DASHBOARD SIMULATION CONTROL
   ========================================================================== */
function initAdminConsole() {
    // 1. Manage Port Dataset Status changes
    const portTable = document.getElementById('admin-port-table-body');
    if (portTable) {
        renderAdminPortTable();
    }

    // 2. Add custom news article form
    const newsForm = document.getElementById('admin-news-form');
    if (newsForm) {
        newsForm.addEventListener('submit', function (e) {
            e.preventDefault();
            
            const title = document.getElementById('adm-title').value.trim();
            const country = document.getElementById('adm-country').value;
            const category = document.getElementById('adm-category').value;
            const snippet = document.getElementById('adm-snippet').value.trim();

            if (!title || !snippet) {
                alert('Silakan lengkapi judul dan cuplikan berita.');
                return;
            }

            const newId = globalNewsData.length + 1;
            const newArticle = {
                id: newId,
                title: title,
                country: country,
                category: category,
                snippet: snippet,
                date: new Date().toISOString().split('T')[0]
            };

            // Push to state
            globalNewsData.unshift(newArticle);
            
            // Clear form
            newsForm.reset();
            alert('Artikel analisis berita baru berhasil ditambahkan!');

            // Refresh news feeds
            renderNewsFeed();
            
            // Switch tab to News Sentinel to show results
            document.querySelector('.sidebar-menu a[data-tab="news-sentinel"]').click();
        });
    }

    // 3. User Table Simulator
    const userTable = document.getElementById('admin-user-table-body');
    if (userTable) {
        renderAdminUsers();
    }
}

function renderAdminPortTable() {
    const tbody = document.getElementById('admin-port-table-body');
    if (!tbody) return;

    tbody.innerHTML = '';
    globalPortsData.forEach(port => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="text-mono font-weight-bold">${port.code}</td>
            <td>${port.name}</td>
            <td>${port.country}</td>
            <td>
                <select class="form-select form-select-sm font-weight-bold" onchange="changePortStatus(${port.id}, this.value)" style="width: 140px">
                    <option value="Smooth" ${port.status === 'Smooth' ? 'selected' : ''} class="text-success">Smooth</option>
                    <option value="Congested" ${port.status === 'Congested' ? 'selected' : ''} class="text-warning">Congested</option>
                    <option value="Critical" ${port.status === 'Critical' ? 'selected' : ''} class="text-danger">Critical</option>
                </select>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

window.changePortStatus = function(portId, newStatus) {
    const port = globalPortsData.find(p => p.id === portId);
    if (port) {
        port.status = newStatus;
        
        // Also update any shipments heading to this port status
        globalShipmentsData.forEach(shipment => {
            if (shipment.dest.includes(port.name)) {
                if (newStatus === 'Congested') {
                    shipment.status = 'Port Congestion';
                    shipment.risk_level = 'Medium Risk';
                    shipment.risk_score = Math.min(shipment.risk_score + 20, 95);
                } else if (newStatus === 'Critical') {
                    shipment.status = 'Demurrage Risk';
                    shipment.risk_level = 'High Risk';
                    shipment.risk_score = Math.min(shipment.risk_score + 35, 99);
                } else {
                    shipment.status = 'In-Transit';
                    shipment.risk_level = 'Low Risk';
                    shipment.risk_score = Math.max(shipment.risk_score - 20, 15);
                }
            }
        });

        // Re-apply filters, redraw sparklines, and redraw map routes!
        applyFilters();
        initSparklines();
        renderMapData();
        renderAdminPortTable();
    }
};

let adminUsersList = [
    { name: 'Salsabila Putri', email: 'salsabila@globalshipment.com', role: 'Super Admin' },
    { name: 'Ahmad Faisal', email: 'ahmad@globalshipment.com', role: 'Customs Officer' },
    { name: 'Rian Hidayat', email: 'rian@globalshipment.com', role: 'Port Operator' }
];

function renderAdminUsers() {
    const tbody = document.getElementById('admin-user-table-body');
    if (!tbody) return;

    tbody.innerHTML = '';
    adminUsersList.forEach(user => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${user.name}</td>
            <td class="text-mono">${user.email}</td>
            <td><span class="badge bg-secondary text-white">${user.role}</span></td>
        `;
        tbody.appendChild(tr);
    });
}

// Add user helper
window.addUserSim = function() {
    const name = prompt("Masukkan nama pengguna baru:");
    if (!name) return;
    const email = prompt("Masukkan email:");
    if (!email) return;
    const role = prompt("Masukkan peran (e.g. Customs Officer, Logistics Planner):");
    if (!role) return;

    adminUsersList.push({ name, email, role });
    renderAdminUsers();
};

/* ==========================================================================
   MAIN DASHBOARD COUNTRY METEO & RISK INTEGRATION
   ========================================================================== */
function initMainCountrySelector() {
    const mainSelect = document.getElementById('main-country-select');
    if (!mainSelect) return;
    
    mainSelect.addEventListener('change', function() {
        const countryName = this.value;
        updateMainCountryWeatherInfo(countryName);
    });
}

function updateMainCountryWeatherInfo(countryName) {
    const countryData = globalCountriesData[countryName];
    if (!countryData) return;

    // Show info div, hide placeholder
    document.getElementById('main-country-info').style.display = 'block';
    document.getElementById('main-country-placeholder').style.display = 'none';

    // Calculate risk
    const scores = calculateRiskScore(countryData);
    let riskColor = 'var(--lime-electric)';
    let riskLabel = 'Low Risk';
    let badgeClass = 'risk-low';
    if (scores.total >= 30 && scores.total < 60) {
        riskColor = 'var(--electric-orange)';
        riskLabel = 'Medium Risk';
        badgeClass = 'risk-medium';
    } else if (scores.total >= 60) {
        riskColor = '#EF4444';
        riskLabel = 'High Risk';
        badgeClass = 'risk-high';
    }

    // Set values
    document.getElementById('main-country-name').innerText = countryData.name + " (" + countryData.code + ")";
    const badge = document.getElementById('main-country-risk-badge');
    badge.innerText = `${scores.total}% - ${riskLabel}`;
    badge.className = `badge ${badgeClass}`;
    badge.style.backgroundColor = riskColor;

    document.getElementById('main-country-gdp').innerText = countryData.gdp;
    document.getElementById('main-country-inf').innerText = countryData.inflation;
    document.getElementById('main-country-ex').innerText = countryData.exchange_rate;

    document.getElementById('main-country-temp').innerText = countryData.weather.temp + '°C';
    document.getElementById('main-country-rain').innerText = countryData.weather.rain + ' mm';
    document.getElementById('main-country-wind').innerText = countryData.weather.wind + ' km/h';
    document.getElementById('main-country-storm').innerText = countryData.weather.storm + ' Risk';

    // Update Map View
    const port = globalPortsData.find(p => p.country === countryName);
    if (port && map) {
        // Fly to coordinate
        map.flyTo([port.lat, port.lng], 4, {
            animate: true,
            duration: 1.5
        });

        // Add visual weather overlay marker at the port location
        if (activeWeatherMarker) {
            map.removeLayer(activeWeatherMarker);
        }

        let weatherIconHtml = '';
        let weatherColor = 'var(--lime-electric)';
        if (countryData.weather.storm === 'High') {
            weatherIconHtml = '<i class="fas fa-cloud-showers-heavy text-danger"></i>';
            weatherColor = '#EF4444';
        } else if (countryData.weather.storm === 'Medium') {
            weatherIconHtml = '<i class="fas fa-cloud-sun-rain text-warning"></i>';
            weatherColor = 'var(--electric-orange)';
        } else {
            weatherIconHtml = '<i class="fas fa-sun text-success"></i>';
            weatherColor = 'var(--lime-electric)';
        }

        // Custom div icon for weather warning
        const weatherIcon = L.divIcon({
            className: 'custom-weather-icon',
            html: `<div style="
                background-color: rgba(15, 23, 42, 0.95);
                border: 2px solid ${weatherColor};
                color: #ffffff;
                padding: 6px 10px;
                border-radius: 8px;
                font-size: 0.8rem;
                font-family: var(--font-sans);
                box-shadow: 0 4px 10px rgba(0,0,0,0.3);
                display: flex;
                align-items: center;
                gap: 6px;
                white-space: nowrap;
            ">
                ${weatherIconHtml}
                <div>
                    <div style="font-weight:bold; font-size:0.75rem; color:#fff;">CUACA: ${countryData.weather.temp}°C</div>
                    <div style="font-size:0.65rem; color:#94A3B8;">Hujan: ${countryData.weather.rain}mm | Angin: ${countryData.weather.wind}km/h</div>
                </div>
            </div>`,
            iconSize: [120, 45],
            iconAnchor: [60, 55] // draw above the port marker
        });

        activeWeatherMarker = L.marker([port.lat, port.lng], { icon: weatherIcon }).addTo(map);
    }
}

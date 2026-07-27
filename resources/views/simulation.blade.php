@extends('layouts.app')

@section('content')
<style>
    #map-container {
        height: 650px;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        position: relative;
        border: 1px solid #e2e8f0;
    }
    #map {
        height: 100%;
        width: 100%;
        z-index: 1;
    }
    
    .glass-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    
    .panel-header-custom {
        padding: 24px 30px;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }

    /* Custom Leaflet Markers */
    .custom-port-marker {
        background: #0f172a;
        color: #ffffff;
        width: 32px !important;
        height: 32px !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.3);
        border: 2px solid #ffffff;
    }
    .custom-dest-marker {
        background: #6366f1;
        color: #ffffff;
        width: 32px !important;
        height: 32px !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        border: 2px solid #ffffff;
    }
    
    .custom-ship-marker {
        background: #ffffff;
        color: #6366f1;
        width: 36px !important;
        height: 36px !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.6);
        border: 2px solid #6366f1;
        transition: transform 0.1s linear;
        z-index: 1000 !important;
    }
    
    /* Pulse effect for ship */
    .ship-marker-active::after {
        content: '';
        position: absolute;
        top: -4px; left: -4px; right: -4px; bottom: -4px;
        border-radius: 50%;
        border: 2px solid #6366f1;
        animation: pulse 1.5s infinite;
        opacity: 0;
    }
    @keyframes pulse {
        0% { transform: scale(1); opacity: 0.8; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    .custom-select {
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        padding: 14px 20px;
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        background: #ffffff;
        transition: all 0.3s ease;
        appearance: none;
        cursor: pointer;
    }
    .custom-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        outline: none;
    }

    .btn-simulate {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border: none;
        color: white;
        border-radius: 14px;
        padding: 16px;
        font-weight: 800;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
    }
    .btn-simulate:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.6);
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        color: white;
    }
    
    .result-badge {
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 0.75rem;
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Simulasi Pengiriman</h1>
        <p class="text-muted mb-0">Analisis risiko rute rantai pasok secara *real-time* berbasis data AI.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Panel Kontrol -->
    <div class="col-lg-4">
        <div class="glass-panel h-100">
            <div class="panel-header-custom">
                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                    <i class="ph-fill ph-sliders text-primary"></i> Konfigurasi Rute
                </h5>
            </div>
            
            <div class="card-body p-4 p-xl-5">
                <div class="mb-3 position-relative">
                    <label class="form-label text-muted fw-bold small text-uppercase" style="letter-spacing: 1px;">Pelabuhan Asal</label>
                    <select id="origin" class="form-select custom-select">
                        <option value="">-- Pilih Pelabuhan Keberangkatan --</option>
                        @foreach($ports as $port)
                            <option value="{{ $port->id }}" data-lat="{{ $port->latitude }}" data-lng="{{ $port->longitude }}" data-cc="{{ $port->country_code }}">{{ $port->name }} ({{ $port->country_code }})</option>
                        @endforeach
                    </select>
                    <i class="ph-bold ph-caret-down text-muted" style="position: absolute; right: 20px; bottom: 18px; pointer-events: none;"></i>
                </div>
                
                <div class="d-flex justify-content-center my-3">
                    <div style="width: 32px; height: 32px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #94a3b8; transform: rotate(90deg);">
                        <i class="ph-bold ph-arrows-left-right"></i>
                    </div>
                </div>
                
                <div class="mb-5 position-relative">
                    <label class="form-label text-muted fw-bold small text-uppercase" style="letter-spacing: 1px;">Pelabuhan Tujuan</label>
                    <select id="destination" class="form-select custom-select">
                        <option value="">-- Pilih Pelabuhan Kedatangan --</option>
                        @foreach($ports as $port)
                            <option value="{{ $port->id }}" data-lat="{{ $port->latitude }}" data-lng="{{ $port->longitude }}" data-cc="{{ $port->country_code }}">{{ $port->name }} ({{ $port->country_code }})</option>
                        @endforeach
                    </select>
                    <i class="ph-bold ph-caret-down text-muted" style="position: absolute; right: 20px; bottom: 18px; pointer-events: none;"></i>
                </div>
                
                <button id="btnStart" class="btn btn-simulate w-100 d-flex justify-content-center align-items-center gap-2">
                    <i class="ph-fill ph-rocket-launch" style="font-size: 1.2rem;"></i> Mulai Simulasi
                </button>
                
                <!-- Hasil Analisis -->
                <div id="resultsPanel" style="display: none; opacity: 0; transition: opacity 0.5s ease;">
                    <hr class="my-5" style="border-color: #e2e8f0;">
                    <h5 class="fw-bold mb-4 text-dark d-flex align-items-center gap-2">
                        <i class="ph-fill ph-chart-polar text-primary"></i> Hasil Analisis Rute
                    </h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-medium">Jarak Estimasi</span>
                        <span id="resDistance" class="fw-bold text-dark" style="font-size: 1.1rem;">0 km</span>
                    </div>
                    <div class="d-none justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-medium">Risiko Asal</span>
                        <span id="resOriginRisk" class="result-badge bg-secondary text-white">Menghitung...</span>
                    </div>
                    <div class="d-none justify-content-between align-items-center mb-4">
                        <span class="text-muted fw-medium">Risiko Tujuan</span>
                        <span id="resDestRisk" class="result-badge bg-secondary text-white">Menghitung...</span>
                    </div>
                    
                    <div class="p-4 text-center mt-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 20px; border: 1px solid #e2e8f0; position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -20px; right: -20px; color: #cbd5e1; opacity: 0.3;">
                            <i class="ph-fill ph-shield-warning" style="font-size: 6rem;"></i>
                        </div>
                        <span class="text-muted d-block mb-1 fw-bold small text-uppercase" style="letter-spacing: 1px; position: relative; z-index: 2;">Skor Risiko Rute (Agregat)</span>
                        <h2 id="resOverallRisk" class="mb-0 fw-900" style="color: #6366f1; font-size: 3rem; position: relative; z-index: 2; letter-spacing: -1px;">-</h2>
                        <small id="resStatus" class="text-primary mt-2 d-inline-block fw-bold bg-primary bg-opacity-10 px-3 py-1 rounded-pill position-relative z-index-2">
                            <i class="ph-bold ph-hourglass-high me-1"></i> Menunggu...
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Peta -->
    <div class="col-lg-8">
        <div id="map-container">
            <div id="map"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Peta
        const map = L.map('map').setView([20, 0], 3);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);
        
        let originMarker, destMarker, routeLine, shipMarker;
        let animationFrame;
        
        // Custom Icons
        const originIcon = L.divIcon({
            html: '<i class="ph-fill ph-anchor" style="font-size: 1rem;"></i>',
            className: 'custom-port-marker',
            iconSize: [32, 32], iconAnchor: [16, 16], popupAnchor: [0, -16]
        });
        
        const destIcon = L.divIcon({
            html: '<i class="ph-fill ph-flag-checkered" style="font-size: 1rem;"></i>',
            className: 'custom-dest-marker',
            iconSize: [32, 32], iconAnchor: [16, 16], popupAnchor: [0, -16]
        });
        
        const shipIcon = L.divIcon({
            html: '<i class="ph-fill ph-boat" style="font-size: 1.2rem;"></i>',
            className: 'custom-ship-marker ship-marker-active',
            iconSize: [36, 36], iconAnchor: [18, 18]
        });

        const btnStart = document.getElementById('btnStart');
        const originSelect = document.getElementById('origin');
        const destSelect = document.getElementById('destination');
        const resultsPanel = document.getElementById('resultsPanel');
        const resStatus = document.getElementById('resStatus');
        
        // Haversine Distance Calculator
        function getDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; 
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2); 
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)); 
            return R * c;
        }

        // Fetch Risk Score Helper
        async function fetchRisk(countryCode) {
            try {
                const res = await fetch(`/api/risk/${countryCode}`);
                if (!res.ok) return 0;
                const data = await res.json();
                return data.risk ? (data.risk.total_risk || 0) : 0;
            } catch (e) {
                return 0;
            }
        }

        function getRiskBadge(score) {
            if (score >= 70) return `<span class="result-badge bg-danger text-white">${score.toFixed(1)} (Tinggi)</span>`;
            if (score >= 40) return `<span class="result-badge bg-warning text-dark">${score.toFixed(1)} (Sedang)</span>`;
            return `<span class="result-badge bg-success text-white">${score.toFixed(1)} (Rendah)</span>`;
        }

        btnStart.addEventListener('click', async function() {
            if (!originSelect.value || !destSelect.value) {
                alert('Silakan pilih pelabuhan Asal dan Tujuan.');
                return;
            }
            if (originSelect.value === destSelect.value) {
                alert('Pelabuhan asal dan tujuan tidak boleh sama.');
                return;
            }

            const originOpt = originSelect.options[originSelect.selectedIndex];
            const destOpt = destSelect.options[destSelect.selectedIndex];
            
            const oLat = parseFloat(originOpt.getAttribute('data-lat'));
            const oLng = parseFloat(originOpt.getAttribute('data-lng'));
            const oCc = originOpt.getAttribute('data-cc');
            
            const dLat = parseFloat(destOpt.getAttribute('data-lat'));
            const dLng = parseFloat(destOpt.getAttribute('data-lng'));
            const dCc = destOpt.getAttribute('data-cc');

            // Clear previous elements
            if (originMarker) map.removeLayer(originMarker);
            if (destMarker) map.removeLayer(destMarker);
            if (routeLine) map.removeLayer(routeLine);
            if (shipMarker) map.removeLayer(shipMarker);
            if (animationFrame) cancelAnimationFrame(animationFrame);

            // Draw new elements
            originMarker = L.marker([oLat, oLng], {icon: originIcon}).bindPopup('<div class="fw-bold px-2 py-1">Origin: ' + originOpt.text + '</div>').addTo(map);
            destMarker = L.marker([dLat, dLng], {icon: destIcon}).bindPopup('<div class="fw-bold px-2 py-1">Dest: ' + destOpt.text + '</div>').addTo(map);
            
            // Draw route
            routeLine = L.polyline([[oLat, oLng], [dLat, dLng]], {
                color: '#6366f1',
                weight: 4,
                dashArray: '12, 12',
                opacity: 0.6,
                lineCap: 'round'
            }).addTo(map);

            map.fitBounds(routeLine.getBounds(), { padding: [80, 80] });

            // Show UI Panel
            resultsPanel.style.display = 'block';
            setTimeout(() => { resultsPanel.style.opacity = '1'; }, 50);
            
            document.getElementById('resOriginRisk').innerHTML = '<span class="result-badge bg-secondary text-white"><i class="ph-bold ph-spinner-gap ph-spin"></i> Menghitung</span>';
            document.getElementById('resDestRisk').innerHTML = '<span class="result-badge bg-secondary text-white"><i class="ph-bold ph-spinner-gap ph-spin"></i> Menghitung</span>';
            document.getElementById('resOverallRisk').innerText = '-';
            document.getElementById('resOverallRisk').style.color = '#94a3b8';
            resStatus.innerHTML = '<i class="ph-bold ph-boat me-1"></i> Kapal berlayar...';
            resStatus.className = 'text-indigo mt-2 d-inline-block fw-bold bg-indigo bg-opacity-10 px-3 py-1 rounded-pill position-relative z-index-2';
            
            const dist = getDistance(oLat, oLng, dLat, dLng);
            document.getElementById('resDistance').innerText = dist.toLocaleString('id-ID', {maximumFractionDigits:0}) + ' km';

            btnStart.disabled = true;
            btnStart.innerHTML = '<i class="ph-bold ph-spinner-gap ph-spin me-2"></i> Mensimulasikan...';

            // Fetch Risks Concurrently
            const [oRisk, dRisk] = await Promise.all([
                fetchRisk(oCc),
                fetchRisk(dCc)
            ]);

            document.getElementById('resOriginRisk').innerHTML = getRiskBadge(oRisk);
            document.getElementById('resDestRisk').innerHTML = getRiskBadge(dRisk);
            
            const overallRisk = (oRisk + dRisk) / 2;
            let riskColor = '#10b981'; // Green
            if (overallRisk >= 70) riskColor = '#ef4444'; // Red
            else if (overallRisk >= 40) riskColor = '#f59e0b'; // Yellow

            document.getElementById('resOverallRisk').style.color = riskColor;
            document.getElementById('resOverallRisk').innerText = overallRisk.toFixed(1);

            // Animation Logic
            shipMarker = L.marker([oLat, oLng], {icon: shipIcon, zIndexOffset: 1000}).addTo(map);
            
            let startTime = null;
            const duration = 5000; // 5 seconds animation

            function animateShip(timestamp) {
                if (!startTime) startTime = timestamp;
                const progress = (timestamp - startTime) / duration;

                if (progress < 1) {
                    const currentLat = oLat + (dLat - oLat) * progress;
                    const currentLng = oLng + (dLng - oLng) * progress;
                    
                    shipMarker.setLatLng([currentLat, currentLng]);
                    
                    // Rotate icon
                    const angle = Math.atan2(dLng - oLng, dLat - oLat) * 180 / Math.PI;
                    const el = shipMarker.getElement();
                    if(el) {
                        el.style.transform = `${el.style.transform} rotate(${angle}deg)`;
                    }

                    animationFrame = requestAnimationFrame(animateShip);
                } else {
                    shipMarker.setLatLng([dLat, dLng]);
                    resStatus.innerHTML = '<i class="ph-bold ph-check-circle me-1"></i> Tiba di Tujuan';
                    resStatus.className = 'text-success mt-2 d-inline-block fw-bold bg-success bg-opacity-10 px-3 py-1 rounded-pill position-relative z-index-2';
                    btnStart.disabled = false;
                    btnStart.innerHTML = '<i class="ph-fill ph-rocket-launch"></i> Ulangi Simulasi';
                }
            }

            animationFrame = requestAnimationFrame(animateShip);
        });
    });
</script>
<style>
    .text-indigo { color: #6366f1 !important; }
    .bg-indigo { background-color: #6366f1 !important; }
    .z-index-2 { z-index: 2 !important; }
    @keyframes ph-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(359deg); }
    }
    .ph-spin {
        animation: ph-spin 2s infinite linear;
        display: inline-block;
    }
</style>
@endsection

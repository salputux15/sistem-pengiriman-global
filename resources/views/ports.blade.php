@extends('layouts.app')

@section('content')

<style>
    /* Full Map Container */
    .map-container {
        position: relative;
        width: 100%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 24px;
        margin-top: 16px;
    }
    
    #fullPortMap {
        height: 600px;
        width: 100%;
        border-radius: 16px;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.03);
        z-index: 1;
    }

    /* Custom Phosphor Marker */
    .custom-anchor-marker {
        background: #0f172a;
        color: #ffffff;
        width: 34px !important;
        height: 34px !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.4);
        border: 2px solid #ffffff;
        transition: transform 0.2s ease;
    }
    .custom-anchor-marker:hover {
        transform: scale(1.15);
        background: #6366f1;
        box-shadow: 0 6px 16px rgba(99, 102, 241, 0.5);
    }
    
    /* Stats Header Overlay */
    .map-stats-header {
        position: absolute;
        top: 40px;
        right: 40px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 16px 24px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        border: 1px solid rgba(255,255,255,0.4);
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .stat-mini {
        display: flex;
        flex-direction: column;
    }
    .stat-mini-val { font-size: 1.4rem; font-weight: 800; color: #0f172a; line-height: 1; margin-bottom: 4px; }
    .stat-mini-lbl { font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-2 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Peta Pelabuhan Logistik</h1>
        <p class="text-muted mb-0">Pantau persebaran infrastruktur pelabuhan utama di berbagai wilayah di seluruh dunia.</p>
    </div>
</div>

<div class="map-container">
    <div class="map-stats-header">
        <div class="d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; border-radius: 12px; background: #eef2ff; color: #6366f1;">
            <i class="ph-fill ph-anchor" style="font-size: 1.6rem;"></i>
        </div>
        <div class="stat-mini">
            <span class="stat-mini-val" id="totalPorts">0</span>
            <span class="stat-mini-lbl">Total Pelabuhan</span>
        </div>
        <div style="width: 1px; height: 30px; background: #e2e8f0;"></div>
        <div class="stat-mini">
            <span class="stat-mini-val" id="totalCountries">0</span>
            <span class="stat-mini-lbl">Negara Terdaftar</span>
        </div>
    </div>
    
    <div id="fullPortMap"></div>
</div>

@endsection

@section('scripts')
<script>
    // Inisialisasi Leaflet
    const map = L.map('fullPortMap').setView([20, 0], 3);
    
    // Basemap elegan (Carto Light)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
    }).addTo(map);

    async function loadAllPorts() {
        try {
            const res = await fetch("/api/ports");
            const ports = await res.json();
            
            // Hitung statistik
            document.getElementById('totalPorts').innerText = ports.length;
            const uniqueCountries = [...new Set(ports.map(p => p.country_code))];
            document.getElementById('totalCountries').innerText = uniqueCountries.length;

            // Tambahkan marker ke peta
            ports.forEach(p => {
                const customIcon = L.divIcon({
                    className: 'custom-anchor-marker',
                    html: '<i class="ph-fill ph-anchor" style="font-size: 1.1rem;"></i>',
                    iconSize: [34, 34],
                    iconAnchor: [17, 17],
                    popupAnchor: [0, -17]
                });

                const popupHtml = `
                    <div style="font-family:'Outfit',sans-serif; text-align:center; min-width: 120px;">
                        <span class="badge" style="background:#eef2ff; color:#6366f1; border:1px solid #c7d2fe; margin-bottom:8px;">${p.country_code || 'N/A'}</span>
                        <h6 style="font-weight:800; font-size:1rem; margin-bottom:4px; color:#0f172a;">${p.name}</h6>
                        <span style="color:#64748b; font-size:0.75rem;">Terminal Logistik & Kargo</span>
                    </div>
                `;

                L.marker([p.latitude, p.longitude], {icon: customIcon})
                 .addTo(map)
                 .bindPopup(popupHtml);
            });
            
        } catch(e) {
            console.error("Gagal memuat pelabuhan:", e);
        }
    }

    document.addEventListener("DOMContentLoaded", loadAllPorts);
</script>
@endsection

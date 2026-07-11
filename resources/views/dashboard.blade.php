<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Supply Chain Risk Intelligence Platform</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- FontAwesome 6 icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
    
    <!-- Leaflet.js Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="anonymous">
    
    <!-- Custom Style System -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <!-- SIDEBAR NAVIGASI (DEEP NAVY BASE) -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-cubes-stacked"></i>
            <span class="sidebar-brand">SupplyChain IQ</span>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-item active">
                <a href="#" class="menu-link" data-tab="control-center">
                    <i class="fas fa-ship"></i>
                    <span>Control Center</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link" data-tab="country-intel">
                    <i class="fas fa-globe"></i>
                    <span>Intel Negara</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link" data-tab="currency-trends">
                    <i class="fas fa-chart-line"></i>
                    <span>Kurs &amp; Tren Analitik</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link" data-tab="news-sentinel">
                    <i class="fas fa-brain"></i>
                    <span>Sentimen Berita</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link" data-tab="admin-console">
                    <i class="fas fa-sliders-h"></i>
                    <span>Konsol Admin</span>
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <div>Global Logistics v1.2</div>
            <div class="text-white-50">Enterprise Edition</div>
        </div>
    </div>

    <!-- MAIN APP CONTENT AREA (SOFT SLATE BACKGROUND) -->
    <div class="main-wrapper">
        
        <!-- HEADER TOPBAR -->
        <header class="top-header">
            <h1 class="page-title" id="header-page-title">Control Center</h1>
            <div class="header-status">
                <div class="status-badge">
                    <span class="status-dot active"></span>
                    <span>Monitoring Sistem: Aktif</span>
                </div>
                <div class="d-none d-md-flex align-items-center gap-2">
                    <i class="far fa-clock text-slate-gray"></i>
                    <span class="small text-slate-gray" id="header-clock">{{ now()->format('H:i') }} WIB</span>
                </div>
            </div>
        </header>

        <!-- DASHBOARD CONTAINER -->
        <main class="content-body">

            <!-- TAB 1: LOGISTICS CONTROL CENTER -->
            <div class="tab-content-panel active" id="control-center-tab">
                <div class="row">
                    <!-- PANEL KIRI RINGKAS: OVERVIEW & SMART FILTERS -->
                    <div class="col-xl-3 col-lg-4 mb-4">
                        
                        <!-- Global Overview Card -->
                        <div class="card-premium mb-4">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-chart-pie"></i> Global Overview</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="row g-2">
                                    <div class="col-6 mb-2">
                                        <div class="p-3 bg-light rounded text-center border">
                                            <div class="small text-slate-gray mb-1">Total Kargo</div>
                                            <h4 class="font-weight-bold mb-0 text-mono" id="ov-total-shipments">{{ count($shipments) }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="p-3 bg-light rounded text-center border">
                                            <div class="small text-slate-gray mb-1">Bea Cukai</div>
                                            <h4 class="font-weight-bold mb-0 text-mono text-success" id="ov-customs-cleared">
                                                {{ collect($shipments)->where('status', 'Customs Cleared')->count() }}
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 bg-light rounded text-center border">
                                            <div class="small text-slate-gray mb-1">Anomali Logistik</div>
                                            <h4 class="font-weight-bold mb-0 text-mono text-warning" id="ov-active-anomalies">
                                                {{ collect($shipments)->whereIn('status', ['Port Congestion', 'Demurrage Risk'])->count() }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Pintar Card -->
                        <div class="card-premium mb-4">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-filter"></i> Filter Pintar</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="filter-group" data-filter-group="continent">
                                    <div class="filter-label">Benua Rute</div>
                                    <div class="filter-btn-group">
                                        <button class="filter-btn active" data-value="All">Semua</button>
                                        <button class="filter-btn" data-value="Asia">Asia</button>
                                        <button class="filter-btn" data-value="Europe">Eropa</button>
                                        <button class="filter-btn" data-value="Oceania">Oceania</button>
                                    </div>
                                </div>
                                <div class="filter-group" data-filter-group="mode">
                                    <div class="filter-label">Moda Transportasi</div>
                                    <div class="filter-btn-group">
                                        <button class="filter-btn active" data-value="All">Semua</button>
                                        <button class="filter-btn" data-value="Sea"><i class="fas fa-ship"></i> Laut</button>
                                        <button class="filter-btn" data-value="Air"><i class="fas fa-plane"></i> Udara</button>
                                    </div>
                                </div>
                                <div class="filter-group" data-filter-group="risk">
                                    <div class="filter-label">Tingkat Risiko</div>
                                    <div class="filter-btn-group">
                                        <button class="filter-btn active" data-value="All">Semua</button>
                                        <button class="filter-btn" data-value="Low Risk">Rendah</button>
                                        <button class="filter-btn" data-value="Medium Risk">Sedang</button>
                                        <button class="filter-btn" data-value="High Risk">Tinggi</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sorotan & Cuaca Negara (Meteo) -->
                        <div class="card-premium mb-4">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-cloud-meatball"></i> Cuaca &amp; Risiko Negara</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="mb-3">
                                    <select class="form-select form-custom" id="main-country-select">
                                        <option value="" disabled selected>Pilih Negara Fokus...</option>
                                        @foreach(array_keys($countries) as $name)
                                        <option value="{{ $name }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="main-country-info" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <span class="fw-bold text-charcoal" id="main-country-name">-</span>
                                        <span class="badge" id="main-country-risk-badge" style="font-size:0.75rem;">-</span>
                                    </div>
                                    <div class="small mb-1 d-flex justify-content-between">
                                        <span class="text-slate-gray">PDB / GDP (Bank Dunia):</span>
                                        <span class="fw-semibold text-mono" id="main-country-gdp">-</span>
                                    </div>
                                    <div class="small mb-1 d-flex justify-content-between">
                                        <span class="text-slate-gray">Inflasi Lokal:</span>
                                        <span class="fw-semibold text-mono text-danger" id="main-country-inf">-</span>
                                    </div>
                                    <div class="small mb-2 d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-slate-gray">Nilai Tukar:</span>
                                        <span class="fw-semibold text-mono text-charcoal" id="main-country-ex">-</span>
                                    </div>
                                    <!-- Weather Parameters (Open-Meteo) -->
                                    <div class="small mb-1 d-flex justify-content-between">
                                        <span class="text-slate-gray"><i class="fas fa-thermometer-half text-primary mr-1"></i> Suhu:</span>
                                        <span class="fw-semibold text-mono" id="main-country-temp">-</span>
                                    </div>
                                    <div class="small mb-1 d-flex justify-content-between">
                                        <span class="text-slate-gray"><i class="fas fa-tint text-primary mr-1"></i> Curah Hujan:</span>
                                        <span class="fw-semibold text-mono" id="main-country-rain">-</span>
                                    </div>
                                    <div class="small mb-1 d-flex justify-content-between">
                                        <span class="text-slate-gray"><i class="fas fa-wind text-primary mr-1"></i> Kecepatan Angin:</span>
                                        <span class="fw-semibold text-mono" id="main-country-wind">-</span>
                                    </div>
                                    <div class="small d-flex justify-content-between">
                                        <span class="text-slate-gray"><i class="fas fa-bolt text-danger mr-1"></i> Risiko Badai:</span>
                                        <span class="fw-semibold text-danger" id="main-country-storm">-</span>
                                    </div>
                                </div>
                                <div id="main-country-placeholder" class="text-center py-2 text-slate-gray small">
                                    Pilih negara untuk memantau cuaca (Open-Meteo) &amp; risiko logistik di peta.
                                </div>
                            </div>
                        </div>

                        <!-- Watchlist Cepat Widget -->
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-star text-warning"></i> Pemantauan Favorit</h5>
                            </div>
                            <div class="card-premium-body p-2" id="favorites-container">
                                <!-- Populated dynamically by javascript -->
                            </div>
                        </div>

                    </div>

                    <!-- ELEMEN VISUAL UTAMA (TENGAH): PETA DUNIA VEKTOR MINIMALIS -->
                    <div class="col-xl-9 col-lg-8 mb-4">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-map-marked-alt"></i> Peta Aliran Logistik Rantai Pasok Global</h5>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">Glow on Hover</span>
                                </div>
                            </div>
                            <div class="card-premium-body p-0">
                                <div id="map-container"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AREA INFORMASI UTAMA: TABEL DATA MENDALAM -->
                <div class="row">
                    <div class="col-12">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-list"></i> Manifest Pengiriman Kargo &amp; Dokumen</h5>
                                <span class="text-slate-gray small text-right d-none d-md-inline"><i class="fas fa-info-circle mr-1"></i> Klik baris kargo untuk menampilkan checklist dokumen, status cuaca, dan risiko kontainer.</span>
                            </div>
                            <div class="card-premium-body p-0">
                                <div class="table-responsive table-responsive-custom">
                                    <table class="table-custom" id="shipments-table">
                                        <thead>
                                            <tr>
                                                <th>ID Kargo</th>
                                                <th>Alur Logistik (Asal &rarr; Tujuan)</th>
                                                <th>Moda</th>
                                                <th>Estimasi Kedatangan (ETA)</th>
                                                <th>Status Berkas</th>
                                                <th>Suhu Kontainer (Sparkline)</th>
                                                <th>Status Logistik</th>
                                            </tr>
                                        </thead>
                                        <tbody id="shipments-table-body">
                                            @foreach($shipments as $cargo)
                                            <!-- Main Row -->
                                            <tr class="cargo-row" data-cargo-id="{{ $cargo['id'] }}">
                                                <td class="text-mono font-weight-bold text-charcoal">{{ $cargo['id'] }}</td>
                                                <td>
                                                    <span class="fw-semibold">{{ $cargo['origin'] }}</span> 
                                                    <i class="fas fa-arrow-right text-slate-gray mx-2" style="font-size: 0.8rem;"></i> 
                                                    <span class="fw-semibold text-slate-gray">{{ $cargo['dest'] }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($cargo['mode'] == 'Sea')
                                                        <i class="fas fa-ship text-slate-gray" title="Kapal Laut"></i>
                                                    @else
                                                        <i class="fas fa-plane text-slate-gray" title="Kargo Udara"></i>
                                                    @endif
                                                </td>
                                                <td class="text-mono text-slate-gray">{{ $cargo['eta'] }}</td>
                                                <td>
                                                    @if($cargo['doc_status'] == 'Complete')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle font-weight-bold">Berkas Lengkap</span>
                                                    @elseif($cargo['doc_status'] == 'Pending Verification')
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle font-weight-bold">Verifikasi Berkas</span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-weight-bold">Berkas Kurang</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <canvas id="sparkline-{{ $cargo['id'] }}" class="sparkline-canvas"></canvas>
                                                </td>
                                                <td>
                                                    @php
                                                        $statusClass = 'status-in-transit';
                                                        if($cargo['status'] == 'Customs Cleared') $statusClass = 'status-customs-cleared';
                                                        elseif($cargo['status'] == 'Port Congestion') $statusClass = 'status-port-congestion';
                                                        elseif($cargo['status'] == 'Demurrage Risk') $statusClass = 'status-demurrage-risk';
                                                    @endphp
                                                    <span class="badge-status {{ $statusClass }}">
                                                        {{ $cargo['status'] }}
                                                    </span>
                                                </td>
                                            </tr>

                                            <!-- Expanded Detail Row -->
                                            <tr class="row-detail" id="detail-{{ $cargo['id'] }}">
                                                <td colspan="7">
                                                    <div class="row-detail-content">
                                                        <div class="row g-4">
                                                            
                                                            <!-- Checklist Dokumen Bea Cukai -->
                                                            <div class="col-md-4">
                                                                <h6 class="font-weight-bold mb-3 text-charcoal border-bottom pb-2">
                                                                    <i class="fas fa-folder-open text-primary mr-1"></i> Daftar Periksa Dokumen Bea Cukai
                                                                </h6>
                                                                <div class="checklist-container">
                                                                    <div class="checklist-item {{ $cargo['docs']['bol'] ? 'verified' : 'missing' }}">
                                                                        <span>Bill of Lading (Konosemen)</span>
                                                                        <i class="fas {{ $cargo['docs']['bol'] ? 'fa-check-circle verified' : 'fa-times-circle missing' }} checklist-icon"></i>
                                                                    </div>
                                                                    <div class="checklist-item {{ $cargo['docs']['coo'] ? 'verified' : 'missing' }}">
                                                                        <span>Sertifikat Asal (COO)</span>
                                                                        <i class="fas {{ $cargo['docs']['coo'] ? 'fa-check-circle verified' : 'fa-times-circle missing' }} checklist-icon"></i>
                                                                    </div>
                                                                    <div class="checklist-item {{ $cargo['docs']['pl'] ? 'verified' : 'missing' }}">
                                                                        <span>Packing List Kontainer</span>
                                                                        <i class="fas {{ $cargo['docs']['pl'] ? 'fa-check-circle verified' : 'fa-times-circle missing' }} checklist-icon"></i>
                                                                    </div>
                                                                    <div class="checklist-item {{ $cargo['docs']['ci'] ? 'verified' : 'missing' }}">
                                                                        <span>Commercial Invoice</span>
                                                                        <i class="fas {{ $cargo['docs']['ci'] ? 'fa-check-circle verified' : 'fa-times-circle missing' }} checklist-icon"></i>
                                                                    </div>
                                                                    <div class="checklist-item {{ $cargo['docs']['cd'] ? 'verified' : 'missing' }}">
                                                                        <span>Import Declaration (Customs)</span>
                                                                        <i class="fas {{ $cargo['docs']['cd'] ? 'fa-check-circle verified' : 'fa-times-circle missing' }} checklist-icon"></i>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Data Cuaca Pelabuhan Tujuan (Open-Meteo) -->
                                                            <div class="col-md-4">
                                                                <h6 class="font-weight-bold mb-3 text-charcoal border-bottom pb-2">
                                                                    <i class="fas fa-cloud-sun text-primary mr-1"></i> Parameter Cuaca Tujuan (Open-Meteo)
                                                                </h6>
                                                                <div class="p-3 bg-white border rounded">
                                                                    <div class="d-flex justify-content-between mb-2">
                                                                        <span class="text-slate-gray">Temperatur:</span>
                                                                        <span class="fw-semibold text-charcoal">{{ $countries[$cargo['dest_country']]['weather']['temp'] }}&deg;C</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between mb-2">
                                                                        <span class="text-slate-gray">Curah Hujan:</span>
                                                                        <span class="fw-semibold text-charcoal">{{ $countries[$cargo['dest_country']]['weather']['rain'] }} mm</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between mb-2">
                                                                        <span class="text-slate-gray">Kecepatan Angin:</span>
                                                                        <span class="fw-semibold text-charcoal">{{ $countries[$cargo['dest_country']]['weather']['wind'] }} km/h</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between">
                                                                        <span class="text-slate-gray">Risiko Badai Laut:</span>
                                                                        <span class="fw-semibold text-danger">{{ $countries[$cargo['dest_country']]['weather']['storm'] }} Risk</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Evaluasi Kondisi Kargo (Sparkline Detil) -->
                                                            <div class="col-md-4">
                                                                <h6 class="font-weight-bold mb-3 text-charcoal border-bottom pb-2">
                                                                    <i class="fas fa-chart-line text-primary mr-1"></i> Analisis Riwayat Suhu Kontainer
                                                                </h6>
                                                                <div class="p-3 bg-white border rounded">
                                                                    <div class="text-center mb-2">
                                                                        <canvas id="sparkline-detail-{{ $cargo['id'] }}" style="width: 100%; height: 60px;"></canvas>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between small border-top pt-2">
                                                                        <span class="text-slate-gray">Skor Risiko Rantai Pasok:</span>
                                                                        <span class="fw-bold text-mono {{ $cargo['risk_score'] > 60 ? 'text-danger' : 'text-primary' }}">{{ $cargo['risk_score'] }}%</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: HUB INTEL NEGARA & COMPARISON -->
            <div class="tab-content-panel" id="country-intel-tab">
                <div class="row">
                    <!-- KONTROL NEGARA -->
                    <div class="col-md-4 mb-4">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-globe-asia"></i> Pilih Negara Pemantauan</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="mb-3">
                                    <label for="intel-country-select" class="form-label text-slate-gray small fw-bold">Negara</label>
                                    <select class="form-select form-custom" id="intel-country-select">
                                        @foreach(array_keys($countries) as $name)
                                        <option value="{{ $name }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-slate-gray small fw-bold">Cari Berdasarkan Nama</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control form-custom" id="search-country-input" placeholder="Ketik nama negara...">
                                        <button class="btn btn-electric" id="search-country-btn">Cari</button>
                                    </div>
                                </div>
                                <button class="btn btn-outline-secondary w-100 mt-2" id="add-watchlist-btn">
                                    <i class="far fa-star mr-1"></i> Tambah ke Favorit
                                </button>
                            </div>
                        </div>

                        <!-- Perbandingan Negara Selector -->
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-balance-scale"></i> Perbandingan Negara Dagang</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="compare-selector">
                                    <select class="form-select form-custom" id="compare-select-a">
                                        @foreach(array_keys($countries) as $name)
                                        <option value="{{ $name }}" {{ $loop->index == 1 ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="compare-vs">VS</span>
                                    <select class="form-select form-custom" id="compare-select-b">
                                        @foreach(array_keys($countries) as $name)
                                        <option value="{{ $name }}" {{ $loop->index == 3 ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="btn btn-electric w-100" id="compare-trigger-btn">
                                    <i class="fas fa-play mr-1"></i> Bandingkan Indikator
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- HASIL TAMPILAN INTEL NEGARA -->
                    <div class="col-md-8 mb-4">
                        <div class="row">
                            <!-- Indikator Makro World Bank & REST Countries -->
                            <div class="col-lg-6 mb-4">
                                <div class="card-premium h-100">
                                    <div class="card-premium-header">
                                        <h5 class="card-premium-title"><i class="fas fa-university"></i> Indikator Ekonomi Makro (World Bank)</h5>
                                    </div>
                                    <div class="card-premium-body">
                                        <table class="table table-borderless mb-0">
                                            <tbody>
                                                <tr class="border-bottom">
                                                    <td class="text-slate-gray py-2">Produk Domestik Bruto (GDP)</td>
                                                    <td class="text-end fw-bold text-mono" id="ct-gdp">-</td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="text-slate-gray py-2">Tingkat Inflasi Tahunan</td>
                                                    <td class="text-end fw-bold text-mono text-danger" id="ct-inflation">-</td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="text-slate-gray py-2">Populasi Total</td>
                                                    <td class="text-end fw-bold text-mono" id="ct-population">-</td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="text-slate-gray py-2">Mata Uang Acuan</td>
                                                    <td class="text-end fw-bold" id="ct-currency">-</td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="text-slate-gray py-2">Bahasa Resmi</td>
                                                    <td class="text-end fw-bold" id="ct-language">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-slate-gray py-2">Wilayah Kontinental</td>
                                                    <td class="text-end fw-bold text-slate-gray" id="ct-region">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Weather monitoring (Open-Meteo) & Risk Score Engine -->
                            <div class="col-lg-6 mb-4">
                                <div class="card-premium h-100">
                                    <div class="card-premium-header">
                                        <h5 class="card-premium-title"><i class="fas fa-shield-virus"></i> Analitik Mesin Risiko Intelijen</h5>
                                    </div>
                                    <div class="card-premium-body">
                                        <div class="risk-gauge-container">
                                            <div class="risk-gauge-val" id="risk-score-value">0%</div>
                                            <div class="text-slate-gray small font-weight-bold" id="risk-score-label">Calculating...</div>
                                        </div>
                                        
                                        <div class="border-top pt-3">
                                            <h6 class="small font-weight-bold text-slate-gray text-uppercase mb-2">Faktor Risiko Kontribusi</h6>
                                            <div class="d-flex justify-content-between mb-1 small">
                                                <span>Faktor Cuaca Buruk (Meteo)</span>
                                                <span class="text-mono fw-bold" id="rf-weather">0%</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1 small">
                                                <span>Faktor Inflasi Lokal (World Bank)</span>
                                                <span class="text-mono fw-bold" id="rf-inflation">0%</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1 small">
                                                <span>Nilai Tukar Fluktuasi (Exchange Rate)</span>
                                                <span class="text-mono fw-bold" id="rf-currency">0%</span>
                                            </div>
                                            <div class="d-flex justify-content-between small">
                                                <span>Sentimen Berita Terkait (Lexicon AI)</span>
                                                <span class="text-mono fw-bold" id="rf-sentiment">0%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Weather Dashboard Parameter Detail -->
                            <div class="col-12 mb-4">
                                <div class="card-premium">
                                    <div class="card-premium-header">
                                        <h5 class="card-premium-title"><i class="fas fa-wind"></i> Kondisi Cuaca Saat Ini (Open-Meteo)</h5>
                                    </div>
                                    <div class="card-premium-body">
                                        <div class="row">
                                            <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                                                <div class="weather-item">
                                                    <div class="weather-icon-wrapper"><i class="fas fa-thermometer-half"></i></div>
                                                    <div>
                                                        <div class="small text-slate-gray">Temperatur</div>
                                                        <div class="fw-bold text-charcoal text-mono" id="wt-temp">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                                                <div class="weather-item">
                                                    <div class="weather-icon-wrapper"><i class="fas fa-cloud-showers-heavy"></i></div>
                                                    <div>
                                                        <div class="small text-slate-gray">Curah Hujan</div>
                                                        <div class="fw-bold text-charcoal text-mono" id="wt-rain">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                                                <div class="weather-item">
                                                    <div class="weather-icon-wrapper"><i class="fas fa-wind"></i></div>
                                                    <div>
                                                        <div class="small text-slate-gray">Kecepatan Angin</div>
                                                        <div class="fw-bold text-charcoal text-mono" id="wt-wind">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="weather-item">
                                                    <div class="weather-icon-wrapper"><i class="fas fa-bolt"></i></div>
                                                    <div>
                                                        <div class="small text-slate-gray">Risiko Badai</div>
                                                        <div class="fw-bold text-charcoal" id="wt-storm">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HASIL PERBANDINGAN BERSISIAN -->
                <div class="row">
                    <div class="col-12">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-chart-bar"></i> Hasil Komparasi Indikator Negara</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead>
                                            <tr class="table-dark text-center">
                                                <th style="width: 35%" id="comp-name-a">Negara A</th>
                                                <th style="width: 30%">Indikator Perbandingan</th>
                                                <th style="width: 35%" id="comp-name-b">Negara B</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="compare-row-style">
                                                <td id="comp-gdp-a" class="compare-val">-</td>
                                                <td class="compare-label text-center">GDP Nominal</td>
                                                <td id="comp-gdp-b" class="compare-val">-</td>
                                            </tr>
                                            <tr class="compare-row-style">
                                                <td id="comp-inf-a" class="compare-val">-</td>
                                                <td class="compare-label text-center">Inflasi Tahunan</td>
                                                <td id="comp-inf-b" class="compare-val">-</td>
                                            </tr>
                                            <tr class="compare-row-style">
                                                <td id="comp-wt-a" class="compare-val">-</td>
                                                <td class="compare-label text-center">Risiko Badai</td>
                                                <td id="comp-wt-b" class="compare-val">-</td>
                                            </tr>
                                            <tr class="compare-row-style">
                                                <td id="comp-curr-a" class="compare-val text-mono">-</td>
                                                <td class="compare-label text-center">Nilai Kurs Kontra USD</td>
                                                <td id="comp-curr-b" class="compare-val text-mono">-</td>
                                            </tr>
                                            <tr class="compare-row-style">
                                                <td id="comp-risk-a" class="compare-val text-mono">-</td>
                                                <td class="compare-label text-center">Skor Risiko Kumulatif</td>
                                                <td id="comp-risk-b" class="compare-val text-mono">-</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: FINANCIAL & TREND ANALYTICS (CHART.JS) -->
            <div class="tab-content-panel" id="currency-trends-tab">
                <!-- Currency Calculator -->
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-calculator"></i> Kalkulator Nilai Kurs Kargo Terhadap USD</h5>
                            </div>
                            <div class="card-premium-body">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-slate-gray font-weight-bold">USD</span>
                                            <input type="number" class="form-control form-custom" id="curr-usd-amount" value="1000" min="1">
                                        </div>
                                    </div>
                                    <div class="col-md-1 text-center font-weight-bold text-slate-gray">
                                        <i class="fas fa-exchange-alt fa-lg"></i>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-select form-custom" id="curr-target-select">
                                            @foreach($countries as $name => $data)
                                            <option value="{{ $name }}">{{ $name }} ({{ $data['currency'] }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="p-3 bg-light rounded border border-primary-subtle text-center">
                                            <h3 class="mb-1 text-primary text-mono font-weight-bold" id="curr-calc-result">-</h3>
                                            <span class="small text-slate-gray" id="curr-calc-text">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visualisation charts (Chart.js) -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card-premium h-100">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-chart-bar"></i> Perbandingan GDP Nominal Negara Mitra (World Bank)</h5>
                            </div>
                            <div class="card-premium-body">
                                <div style="height: 320px;">
                                    <canvas id="chart-gdp"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card-premium h-100">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-project-diagram"></i> Korelasi Inflasi Lokal &amp; Indeks Risiko Rantai Pasok</h5>
                            </div>
                            <div class="card-premium-body">
                                <div style="height: 320px;">
                                    <canvas id="chart-trends"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: NEWS SENTINEL (SENTIMENT ANALYSIS AI) -->
            <div class="tab-content-panel" id="news-sentinel-tab">
                <div class="row">
                    
                    <!-- NEWS ARTICLES SCROLL FEED -->
                    <div class="col-lg-8 mb-4">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-newspaper"></i> Intelijen Berita Logistik &amp; Ekonomi Global</h5>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-weight-bold px-2 py-1">Kamus Sentiment Aktif</span>
                            </div>
                            <div class="card-premium-body p-0" id="news-sentinel-container">
                                <!-- Populated dynamically by javascript -->
                            </div>
                        </div>
                    </div>

                    <!-- LOGISTICS LEXICON CRITERIA SIDEBAR -->
                    <div class="col-lg-4 mb-4">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-book"></i> Kamus Analisis Lexicon</h5>
                            </div>
                            <div class="card-premium-body">
                                <p class="small text-slate-gray">Mesin sentimen membaca setiap cuplikan berita dan mencocokkan kata dengan kamus lokal di bawah ini. Klasifikasi sentimen bergantung pada skor yang lebih tinggi:</p>
                                
                                <div class="mb-3">
                                    <h6 class="small font-weight-bold text-success border-bottom pb-1"><i class="fas fa-plus-circle mr-1"></i> Kata Kunci Positif (+1)</h6>
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">growth</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">increase</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">profit</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">stable</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">improve</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">success</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">recovery</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">strong</span>
                                    </div>
                                </div>

                                <div>
                                    <h6 class="small font-weight-bold text-danger border-bottom pb-1"><i class="fas fa-minus-circle mr-1"></i> Kata Kunci Negatif (-1)</h6>
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">war</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">crisis</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">inflation</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">delay</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">disaster</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">conflict</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">decrease</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">strike</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">congestion</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 5: ADMIN CONSOLE -->
            <div class="tab-content-panel" id="admin-console-tab">
                <div class="row">
                    <!-- Port dataset status modifier -->
                    <div class="col-lg-7 mb-4">
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-anchor"></i> Dataset Pelabuhan Global (World Port Index)</h5>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle font-weight-bold px-2 py-1">Pembaruan Peta Dinamis</span>
                            </div>
                            <div class="card-premium-body p-0">
                                <div class="table-responsive">
                                    <table class="table admin-table mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th>Kode UN/LOCODE</th>
                                                <th>Nama Pelabuhan</th>
                                                <th>Negara</th>
                                                <th>Status Logistik</th>
                                            </tr>
                                        </thead>
                                        <tbody id="admin-port-table-body">
                                            <!-- Filled dynamically by JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User and analysis writer controls -->
                    <div class="col-lg-5 mb-4">
                        <!-- User list CRUD Mockup -->
                        <div class="card-premium mb-4">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-users-cog"></i> Pengelolaan Pengguna Sistem</h5>
                                <button class="btn btn-sm btn-electric" onclick="addUserSim()"><i class="fas fa-plus mr-1"></i> Tambah</button>
                            </div>
                            <div class="card-premium-body p-0">
                                <table class="table mb-0 align-middle">
                                    <thead>
                                        <tr class="table-dark">
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Peran</th>
                                        </tr>
                                    </thead>
                                    <tbody id="admin-user-table-body">
                                        <!-- Filled dynamically by JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Add custom analysis articles -->
                        <div class="card-premium">
                            <div class="card-premium-header">
                                <h5 class="card-premium-title"><i class="fas fa-file-signature"></i> Tulis Laporan Analisis / Berita Baru</h5>
                            </div>
                            <div class="card-premium-body">
                                <form id="admin-news-form">
                                    <div class="mb-3">
                                        <label for="adm-title" class="form-label text-slate-gray small fw-bold">Judul Berita/Analisis</label>
                                        <input type="text" class="form-control form-custom" id="adm-title" placeholder="Contoh: Badai kargo menghambat Tanjung Priok..." required>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label for="adm-country" class="form-label text-slate-gray small fw-bold">Negara Terkait</label>
                                            <select class="form-select form-custom" id="adm-country">
                                                @foreach(array_keys($countries) as $name)
                                                <option value="{{ $name }}">{{ $name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label for="adm-category" class="form-label text-slate-gray small fw-bold">Kategori</label>
                                            <select class="form-select form-custom" id="adm-category">
                                                <option value="Logistics">Logistics</option>
                                                <option value="Trade">Trade</option>
                                                <option value="Shipping">Shipping</option>
                                                <option value="Economy">Economy</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="adm-snippet" class="form-label text-slate-gray small fw-bold">Cuplikan Informasi</label>
                                        <textarea class="form-control form-custom" id="adm-snippet" rows="3" placeholder="Masukkan ringkasan berita..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-electric-orange w-100">
                                        <i class="fas fa-paper-plane mr-1"></i> Rilis Artikel
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- LEXICON SENTIMENT ANALYSIS DETAILS MODAL -->
    <div class="modal fade" id="news-analysis-modal" tabindex="-1" aria-labelledby="newsAnalysisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content text-charcoal">
                <div class="modal-header bg-deep-navy text-white">
                    <h5 class="modal-title font-weight-bold" id="newsAnalysisModalLabel"><i class="fas fa-brain text-info mr-2"></i> Rincian Perhitungan Analisis Sentimen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <h5 class="fw-bold mb-1" id="an-news-title">Judul Berita</h5>
                    <p class="text-slate-gray small font-italic mb-3" id="an-news-snippet">"Cuplikan..."</p>
                    
                    <div class="row text-center mb-4">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-slate-gray mb-1">Skor Positif</div>
                                <h3 class="fw-bold text-success mb-0 text-mono" id="an-pos-score">0</h3>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-slate-gray mb-1">Skor Negatif</div>
                                <h3 class="fw-bold text-danger mb-0 text-mono" id="an-neg-score">0</h3>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-slate-gray mb-1">Kesimpulan Sentimen</div>
                                <div class="fw-bold py-1" id="an-final-sentiment">-</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-success border-bottom pb-1"><i class="fas fa-smile mr-1"></i> Kata Positif yang Terdeteksi</h6>
                            <div id="an-pos-words" class="d-flex flex-wrap p-2 border rounded bg-light" style="min-height: 50px;">
                                <!-- Tags JS -->
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-danger border-bottom pb-1"><i class="fas fa-frown mr-1"></i> Kata Negatif yang Terdeteksi</h6>
                            <div id="an-neg-words" class="d-flex flex-wrap p-2 border rounded bg-light" style="min-height: 50px;">
                                <!-- Tags JS -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup Analisis</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DUMMY DATA SERIALIZATION FOR JS LAYER -->
    <script>
        const globalPortsData = @json($ports);
        const globalCountriesData = @json($countries);
        const globalShipmentsData = @json($shipments);
        const globalNewsData = @json($news);
    </script>

    <!-- Bootstrap 5 Bundle JS CDN (including Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Leaflet.js Map Library -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="anonymous"></script>
    
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Frontend App JS -->
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>

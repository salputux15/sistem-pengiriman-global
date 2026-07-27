@extends("layouts.app")
@section("content")

<style>
    /* Dropdown */
    .country-select-wrap {
        position: relative;
        margin-bottom: 24px;
    }
    .country-select-wrap select {
        width: 100%;
        padding: 14px 20px;
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        appearance: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }
    .country-select-wrap select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
    }
    .select-arrow {
        position: absolute;
        right: 18px; top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
        font-size: 1rem;
    }

    /* Panel Card */
    .compare-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        min-height: 380px;
    }
    .compare-panel:hover { 
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08); 
    }

    /* Panel Header */
    .panel-head {
        padding: 30px 30px 24px;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }
    .panel-country-name {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
        letter-spacing: -0.5px;
    }
    .panel-country-sub {
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 500;
    }

    /* Risk Score Badge */
    .risk-badge-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 24px;
    }
    .risk-score-circle {
        width: 68px; height: 68px;
        border-radius: 50%;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        font-weight: 900;
        font-size: 1.4rem;
        line-height: 1;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .risk-score-circle small {
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        opacity: 0.85;
    }
    /* Updated Colors for Premium Look */
    .risk-low-circle    { background: #10b981; color: #ffffff; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .risk-medium-circle { background: #f59e0b; color: #ffffff; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    .risk-high-circle   { background: #f43f5e; color: #ffffff; box-shadow: 0 4px 12px rgba(244, 63, 94, 0.3); }
    
    .risk-score-label { font-weight: 800; font-size: 1.05rem; color: #1e293b; }
    .risk-score-desc  { font-size: 0.8rem; color: #64748b; margin-top: 2px; }

    /* Risk Progress Bar */
    .risk-bar-wrap {
        margin-top: 8px;
        background: #e2e8f0;
        border-radius: 99px;
        height: 6px;
        overflow: hidden;
        width: 140px;
    }
    .risk-bar-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 0.8s cubic-bezier(.4,0,.2,1);
    }
    .risk-bar-low    { background: #10b981; }
    .risk-bar-medium { background: #f59e0b; }
    .risk-bar-high   { background: #f43f5e; }

    /* Stats Grid */
    .panel-body { padding: 24px 30px 30px; }
    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .stat-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-item:hover { 
        background: #f8fafc; 
        border-color: #cbd5e1; 
    }
    .stat-icon {
        font-size: 1.2rem;
        margin-bottom: 8px;
        display: inline-block;
    }
    .stat-item-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .stat-item-value {
        font-size: 1.4rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .stat-item-sub {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 2px;
        font-weight: 500;
    }
    .stat-meter {
        margin-top: 12px;
        background: #f1f5f9;
        border-radius: 99px;
        height: 4px;
        overflow: hidden;
    }
    .stat-meter-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 0.7s ease;
    }

    /* Placeholder */
    .panel-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 60px 24px;
        color: #cbd5e1;
        text-align: center;
        min-height: 380px;
    }
    .panel-placeholder-icon {
        font-size: 3.5rem;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    .panel-placeholder-text {
        font-size: 1rem;
        font-weight: 600;
        color: #94a3b8;
    }

    /* VS Badge */
    .vs-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 90px;
    }
    .vs-badge {
        background: #0f172a;
        border: 4px solid #ffffff;
        border-radius: 50%;
        width: 50px; height: 50px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800;
        font-size: 1rem;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        z-index: 10;
        position: relative;
    }

    /* Loading skeleton */
    .skeleton {
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 8px;
        height: 20px;
        margin-bottom: 12px;
    }
    @keyframes shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Komparasi Negara</h1>
        <p class="text-muted mb-0">Bandingkan profil risiko dan data ekonomi antara dua negara secara langsung.</p>
    </div>
</div>

<div class="row justify-content-center mt-2">
    <div class="col-lg-9 col-xl-8">
        {{-- Negara 1 --}}
        <div class="country-select-wrap">
            <select id="country1">
                @foreach($countries as $c)
                    <option value="{{ $c->code }}" {{ $c->code == "US" ? "selected" : "" }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <i class="ph-bold ph-caret-down select-arrow"></i>
        </div>
        <div class="compare-panel" id="panel1">
            <div class="panel-placeholder">
                <i class="ph-fill ph-globe-hemisphere-west panel-placeholder-icon text-primary"></i>
                <div class="panel-placeholder-text">Memuat data negara...</div>
            </div>
        </div>

        {{-- VS Badge --}}
        <div class="d-flex justify-content-center my-4 position-relative" style="z-index: 10;">
            <div style="width: 2px; height: 100%; background: #e2e8f0; position: absolute; top: 0; left: 50%; transform: translateX(-50%); z-index: -1;"></div>
            <div class="vs-badge">VS</div>
        </div>

        {{-- Negara 2 --}}
        <div class="country-select-wrap">
            <select id="country2">
                @foreach($countries as $c)
                    <option value="{{ $c->code }}" {{ $c->code == "CN" ? "selected" : "" }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <i class="ph-bold ph-caret-down select-arrow"></i>
        </div>
        <div class="compare-panel" id="panel2">
            <div class="panel-placeholder">
                <i class="ph-fill ph-globe-hemisphere-east panel-placeholder-icon text-primary"></i>
                <div class="panel-placeholder-text">Memuat data negara...</div>
            </div>
        </div>
    </div>
</div>

@endsection
@section("scripts")
<script>
    function getRiskClass(score) {
        if (score > 60) return { circle: 'risk-high-circle', bar: 'risk-bar-high', label: 'Risiko Tinggi' };
        if (score > 30) return { circle: 'risk-medium-circle', bar: 'risk-bar-medium', label: 'Risiko Sedang' };
        return { circle: 'risk-low-circle', bar: 'risk-bar-low', label: 'Risiko Rendah' };
    }

    function meterWidth(val, max = 100) {
        return Math.min(100, Math.max(0, (val / max) * 100)).toFixed(1);
    }

    function renderPanel(data, panelId) {
        const risk = Math.round(data.risk.total_risk);
        const rc = getRiskClass(risk);
        const inflation = data.inflation && data.inflation[1] && data.inflation[1][0]
            ? parseFloat(data.inflation[1][0].value).toFixed(2) + '%'
            : 'N/A';
        const weatherRisk = Math.round(data.risk.weather_risk ?? 0);
        const newsRisk    = Math.round(data.risk.news_risk ?? 0);
        const infRisk     = Math.round(data.risk.inflation_risk ?? 0);
        const excRisk     = Math.round(data.risk.exchange_rate_risk ?? 0);

        const html = `
        <div class="panel-head">
            <div class="panel-country-name">${data.country.name}</div>
            <div class="panel-country-sub d-flex align-items-center gap-1"><i class="ph ph-map-pin"></i> ${data.country.region ?? 'Wilayah Tidak Diketahui'} &bull; ${data.country.currency ?? ''}</div>
            <div class="risk-badge-wrap">
                <div class="risk-score-circle ${rc.circle}">
                    ${risk}<small>/100</small>
                </div>
                <div>
                    <div class="risk-score-label">${rc.label}</div>
                    <div class="risk-score-desc">Skor Risiko Keseluruhan</div>
                    <div class="risk-bar-wrap">
                        <div class="risk-bar-fill ${rc.bar}" style="width:${risk}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-body">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-item-label text-warning"><i class="ph-fill ph-trend-up"></i> Inflasi</div>
                    <div class="stat-item-value">${inflation}</div>
                    <div class="stat-item-sub">CPI Tahunan</div>
                    <div class="stat-meter"><div class="stat-meter-fill" style="width:${meterWidth(infRisk)}%; background: linear-gradient(90deg, #fcd34d, #f59e0b);"></div></div>
                </div>
                <div class="stat-item">
                    <div class="stat-item-label text-info"><i class="ph-fill ph-cloud-sun"></i> Risiko Cuaca</div>
                    <div class="stat-item-value">${weatherRisk}<small style="font-size:0.8rem;font-weight:600;color:#94a3b8;">/100</small></div>
                    <div class="stat-item-sub">Kondisi Alam & Iklim</div>
                    <div class="stat-meter"><div class="stat-meter-fill" style="width:${meterWidth(weatherRisk)}%; background: linear-gradient(90deg, #7dd3fc, #0ea5e9);"></div></div>
                </div>
                <div class="stat-item">
                    <div class="stat-item-label text-danger"><i class="ph-fill ph-newspaper"></i> Risiko Berita</div>
                    <div class="stat-item-value">${newsRisk}<small style="font-size:0.8rem;font-weight:600;color:#94a3b8;">/100</small></div>
                    <div class="stat-item-sub">Sentimen Media Negatif</div>
                    <div class="stat-meter"><div class="stat-meter-fill" style="width:${meterWidth(newsRisk)}%; background: linear-gradient(90deg, #fda4af, #e11d48);"></div></div>
                </div>
                <div class="stat-item">
                    <div class="stat-item-label text-indigo"><i class="ph-fill ph-currency-circle-dollar"></i> Risiko Kurs</div>
                    <div class="stat-item-value">${excRisk}<small style="font-size:0.8rem;font-weight:600;color:#94a3b8;">/100</small></div>
                    <div class="stat-item-sub">Volatilitas Valuta Asing</div>
                    <div class="stat-meter"><div class="stat-meter-fill" style="width:${meterWidth(excRisk)}%; background: linear-gradient(90deg, #c7d2fe, #6366f1);"></div></div>
                </div>
            </div>
        </div>`;

        document.getElementById(panelId).innerHTML = html;
    }

    function showLoading(panelId) {
        document.getElementById(panelId).innerHTML = `
        <div class="panel-head">
            <div class="skeleton" style="width:70%;height:32px;border-radius:12px;"></div>
            <div class="skeleton" style="width:40%;height:16px;"></div>
            <div class="d-flex gap-3 mt-4">
                <div class="skeleton" style="width:68px;height:68px;border-radius:50%;"></div>
                <div class="flex-grow-1">
                    <div class="skeleton" style="width:50%;height:20px;margin-top:10px;"></div>
                    <div class="skeleton" style="width:80%;height:14px;"></div>
                </div>
            </div>
        </div>
        <div class="panel-body">
            <div class="stats-grid">
                <div class="stat-item" style="height:100px;"><div class="skeleton w-100 h-100 m-0" style="background:transparent;"></div></div>
                <div class="stat-item" style="height:100px;"><div class="skeleton w-100 h-100 m-0" style="background:transparent;"></div></div>
                <div class="stat-item" style="height:100px;"><div class="skeleton w-100 h-100 m-0" style="background:transparent;"></div></div>
                <div class="stat-item" style="height:100px;"><div class="skeleton w-100 h-100 m-0" style="background:transparent;"></div></div>
            </div>
        </div>`;
    }

    function loadCompare() {
        let c1 = document.getElementById("country1").value;
        let c2 = document.getElementById("country2").value;
        showLoading("panel1");
        showLoading("panel2");
        fetch(`/api/risk/${c1}`).then(r=>r.json()).then(d => renderPanel(d, "panel1")).catch(() => {
            document.getElementById("panel1").innerHTML = '<div class="panel-placeholder"><i class="ph-fill ph-warning-circle panel-placeholder-icon text-danger"></i><div class="panel-placeholder-text">Gagal memuat data negara</div></div>';
        });
        fetch(`/api/risk/${c2}`).then(r=>r.json()).then(d => renderPanel(d, "panel2")).catch(() => {
            document.getElementById("panel2").innerHTML = '<div class="panel-placeholder"><i class="ph-fill ph-warning-circle panel-placeholder-icon text-danger"></i><div class="panel-placeholder-text">Gagal memuat data negara</div></div>';
        });
    }

    document.getElementById("country1").addEventListener("change", loadCompare);
    document.getElementById("country2").addEventListener("change", loadCompare);
    loadCompare();
</script>
<style>
    .text-indigo { color: #6366f1; }
</style>
@endsection

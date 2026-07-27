@extends('layouts.app')

@section('content')
<style>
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

    .currency-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .currency-card:hover {
        transform: translateY(-4px);
        border-color: #cbd5e1;
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        background: #f8fafc;
    }
    .curr-code {
        font-weight: 800;
        color: #0f172a;
        font-size: 1.15rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .curr-val {
        font-size: 1.7rem;
        font-weight: 800;
        color: #6366f1;
        line-height: 1.1;
        margin-top: 12px;
    }
    
    .custom-input {
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        padding: 14px 20px;
        font-size: 1.05rem;
        font-weight: 600;
        color: #1e293b;
        background: #ffffff;
        transition: all 0.3s ease;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }
    .custom-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        outline: none;
    }
    
    .status-badge-custom {
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Komparasi & Konversi Kurs</h1>
        <p class="text-muted mb-0">Pantau nilai tukar mata uang global secara *real-time* untuk analisis risiko finansial.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Panel Kalkulator -->
    <div class="col-lg-4">
        <div class="glass-panel h-100">
            <div class="panel-header-custom">
                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                    <i class="ph-fill ph-calculator text-primary"></i> Kalkulator Konversi
                </h5>
            </div>
            <div class="card-body p-4 p-xl-5">
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold small text-uppercase letter-spacing-1">Nominal (Jumlah)</label>
                    <input type="number" id="amount" class="form-control custom-input" value="1" min="0">
                </div>
                
                <div class="mb-4 position-relative">
                    <label class="form-label text-muted fw-bold small text-uppercase letter-spacing-1">Mata Uang Dasar (Base)</label>
                    <select id="baseCurrency" class="form-select custom-input" style="appearance: none; cursor: pointer;">
                        <option value="IDR">IDR - Indonesian Rupiah</option>
                        <option value="USD">USD - US Dollar</option>
                        <option value="EUR">EUR - Euro</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="JPY">JPY - Japanese Yen</option>
                        <option value="SGD">SGD - Singapore Dollar</option>
                        <option value="MYR">MYR - Malaysian Ringgit</option>
                        <option value="AUD">AUD - Australian Dollar</option>
                        <option value="CNY">CNY - Chinese Yuan</option>
                    </select>
                    <i class="ph-bold ph-caret-down text-muted" style="position: absolute; right: 20px; bottom: 18px; pointer-events: none;"></i>
                </div>
                
                <div class="p-4 mt-5 text-center" style="background: #f8fafc; border-radius: 16px; border: 1px dashed #cbd5e1;">
                    <small class="text-muted d-block fw-bold mb-2 text-uppercase" style="letter-spacing: 1px;">Status Update API</small>
                    <span id="updateStatus" class="status-badge-custom bg-success text-white">
                        <i class="ph-bold ph-check-circle me-1"></i> Diperbarui Baru Saja
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hasil Komparasi -->
    <div class="col-lg-8">
        <div class="glass-panel h-100">
            <div class="panel-header-custom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="ph-fill ph-chart-line-up text-primary"></i> Nilai Tukar terhadap <span id="lblBase" class="text-primary mx-1">IDR</span>
                </h5>
                <div class="spinner-border text-primary spinner-border-sm" role="status" id="loadingSpinner" style="display: none;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            
            <div class="card-body p-4 p-xl-5">
                <div class="row g-3 g-xl-4" id="ratesContainer">
                    <!-- Cards will be generated by JS -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.getElementById('amount');
        const baseSelect = document.getElementById('baseCurrency');
        const lblBase = document.getElementById('lblBase');
        const ratesContainer = document.getElementById('ratesContainer');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const updateStatus = document.getElementById('updateStatus');
        
        // Target currencies to display
        const targetCurrencies = ['USD', 'EUR', 'GBP', 'JPY', 'SGD', 'MYR', 'AUD', 'CNY', 'KRW', 'THB', 'INR', 'CAD'];
        
        // Custom icons mapping for currencies (using text for simplicity or flags if we had them)
        const currIcons = {
            'USD': '💲', 'EUR': '💶', 'GBP': '💷', 'JPY': '💴', 
            'SGD': 'S$', 'MYR': 'RM', 'AUD': 'A$', 'CNY': '¥', 
            'KRW': '₩', 'THB': '฿', 'INR': '₹', 'CAD': 'C$'
        };
        
        let currentRates = {};

        async function fetchRates() {
            const base = baseSelect.value;
            lblBase.innerText = base;
            loadingSpinner.style.display = 'inline-block';
            
            updateStatus.className = 'status-badge-custom bg-secondary text-white';
            updateStatus.innerHTML = '<i class="ph-bold ph-arrows-clockwise me-1"></i> Mengambil data...';
            
            try {
                const response = await fetch(`/api/currency?base=${base}`);
                const data = await response.json();
                
                if(data && data.conversion_rates) {
                    currentRates = data.conversion_rates;
                    renderRates();
                    updateStatus.className = 'status-badge-custom bg-success text-white';
                    updateStatus.innerHTML = '<i class="ph-bold ph-check-circle me-1"></i> Data Terkini (Real-time)';
                } else {
                    throw new Error("Invalid format");
                }
            } catch (error) {
                console.error("Error fetching rates:", error);
                updateStatus.className = 'status-badge-custom bg-danger text-white';
                updateStatus.innerHTML = '<i class="ph-bold ph-warning-circle me-1"></i> Gagal mengambil data';
            } finally {
                loadingSpinner.style.display = 'none';
            }
        }

        function renderRates() {
            const amount = parseFloat(amountInput.value) || 0;
            const base = baseSelect.value;
            
            ratesContainer.innerHTML = '';
            
            targetCurrencies.forEach(code => {
                if(code === base) return; // Skip if same as base
                
                const rate = currentRates[code];
                if(rate) {
                    const converted = (amount * rate);
                    
                    // Format number
                    let formattedVal = converted.toLocaleString(undefined, {
                        minimumFractionDigits: (converted < 10) ? 4 : 2,
                        maximumFractionDigits: (converted < 10) ? 4 : 2
                    });
                    
                    let currIcon = currIcons[code] || '💵';
                    
                    const col = document.createElement('div');
                    col.className = 'col-md-6 col-xxl-4';
                    col.innerHTML = `
                        <div class="currency-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="curr-code">
                                    <div style="width:28px;height:28px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.8rem;color:#64748b;">${currIcon}</div>
                                    ${code}
                                </span>
                                <span class="badge" style="background:#eef2ff;color:#6366f1;border:1px solid #c7d2fe;font-weight:700;">Rate: ${rate.toFixed(4)}</span>
                            </div>
                            <div class="curr-val text-end" title="${converted}">${formattedVal}</div>
                        </div>
                    `;
                    ratesContainer.appendChild(col);
                }
            });
        }

        // Listeners
        baseSelect.addEventListener('change', fetchRates);
        amountInput.addEventListener('input', renderRates);

        // Initial fetch
        fetchRates();
    });
</script>
@endsection

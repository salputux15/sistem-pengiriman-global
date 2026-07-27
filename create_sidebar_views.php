<?php
$viewsDir = __DIR__ . '/resources/views';

$compare = '
@extends("layouts.app")
@section("content")
<h2 class="mb-4">Compare Countries</h2>
<div class="row">
    <div class="col-md-6">
        <select class="form-select mb-3 bg-dark text-white border-secondary" id="country1">
            @foreach($countries as $c)
                <option value="{{ $c->code }}" {{ $c->code == "US" ? "selected" : "" }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <div class="card p-3" id="panel1">Select a country to compare</div>
    </div>
    <div class="col-md-6">
        <select class="form-select mb-3 bg-dark text-white border-secondary" id="country2">
            @foreach($countries as $c)
                <option value="{{ $c->code }}" {{ $c->code == "CN" ? "selected" : "" }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <div class="card p-3" id="panel2">Select a country to compare</div>
    </div>
</div>
@endsection
@section("scripts")
<script>
    function renderPanel(data, panelId) {
        let html = `
            <h4>${data.country.name}</h4>
            <hr class="border-secondary">
            <p><strong>Total Risk Score:</strong> <span class="fs-5">${Math.round(data.risk.total_risk)}</span></p>
            <p><strong>GDP Growth/Inflation:</strong> ${data.inflation && data.inflation[1] ? parseFloat(data.inflation[1][0].value).toFixed(2)+"%" : "N/A"}</p>
            <p><strong>Weather Risk:</strong> ${data.risk.weather_risk}</p>
            <p><strong>News Risk:</strong> ${data.risk.news_risk}</p>
        `;
        document.getElementById(panelId).innerHTML = html;
    }
    function loadCompare() {
        let c1 = document.getElementById("country1").value;
        let c2 = document.getElementById("country2").value;
        fetch(`/api/risk/${c1}`).then(r=>r.json()).then(d => renderPanel(d, "panel1"));
        fetch(`/api/risk/${c2}`).then(r=>r.json()).then(d => renderPanel(d, "panel2"));
    }
    document.getElementById("country1").addEventListener("change", loadCompare);
    document.getElementById("country2").addEventListener("change", loadCompare);
    loadCompare();
</script>
@endsection
';
file_put_contents("$viewsDir/compare.blade.php", $compare);

$ports = '
@extends("layouts.app")
@section("content")
<h2 class="mb-4">Global Port Locator</h2>
<div class="card">
    <div class="card-body p-0">
        <div id="fullMap" style="height: 600px; width:100%; border-radius: 8px;"></div>
    </div>
</div>
@endsection
@section("scripts")
<script>
    const pmap = L.map("fullMap").setView([20, 0], 2);
    L.tileLayer("https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png").addTo(pmap);
    fetch("/api/ports")
        .then(res => res.json())
        .then(data => {
            data.forEach(p => {
                L.marker([p.latitude, p.longitude]).addTo(pmap)
                    .bindPopup(`<b>${p.name}</b><br>Country: ${p.country_code}`);
            });
        });
</script>
@endsection
';
file_put_contents("$viewsDir/ports.blade.php", $ports);

$watchlist = '
@extends("layouts.app")
@section("content")
<h2 class="mb-4">Favorite Monitoring List</h2>
<div class="alert alert-info bg-dark border-info text-info">
    This feature is coming soon! You will be able to save your favorite countries here for quick access.
</div>
@endsection
';
file_put_contents("$viewsDir/watchlist.blade.php", $watchlist);

$admin = '
@extends("layouts.app")
@section("content")
<h2 class="mb-4">Admin Dashboard</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Positive Words Dictionary</div>
            <div class="card-body">
                <span class="badge bg-success me-1 mb-1">growth</span>
                <span class="badge bg-success me-1 mb-1">increase</span>
                <span class="badge bg-success me-1 mb-1">profit</span>
                <span class="badge bg-success me-1 mb-1">stable</span>
                <span class="badge bg-success me-1 mb-1">improve</span>
                <hr class="border-secondary">
                <button class="btn btn-sm btn-outline-success">+ Add Word</button>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Negative Words Dictionary</div>
            <div class="card-body">
                <span class="badge bg-danger me-1 mb-1">war</span>
                <span class="badge bg-danger me-1 mb-1">crisis</span>
                <span class="badge bg-danger me-1 mb-1">inflation</span>
                <span class="badge bg-danger me-1 mb-1">delay</span>
                <span class="badge bg-danger me-1 mb-1">disaster</span>
                <hr class="border-secondary">
                <button class="btn btn-sm btn-outline-danger">+ Add Word</button>
            </div>
        </div>
    </div>
</div>
@endsection
';
file_put_contents("$viewsDir/admin.blade.php", $admin);

$routes = '
<?php
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    $countries = \App\Models\Country::orderBy("name")->get();
    return view("dashboard", compact("countries"));
});

Route::get("/compare", function () {
    $countries = \App\Models\Country::orderBy("name")->get();
    return view("compare", compact("countries"));
});

Route::get("/ports", function () {
    return view("ports");
});

Route::get("/watchlist", function () {
    return view("watchlist");
});

Route::get("/admin", function () {
    return view("admin");
});
';
file_put_contents(__DIR__ . '/routes/web.php', ltrim($routes));
echo "Views and routes created.\n";


@extends("layouts.app")
@section("content")
<h2 class="mb-4">Pengaturan Admin</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Kamus Kata Positif</div>
            <div class="card-body">
                <span class="badge bg-success me-1 mb-1">growth</span>
                <span class="badge bg-success me-1 mb-1">increase</span>
                <span class="badge bg-success me-1 mb-1">profit</span>
                <span class="badge bg-success me-1 mb-1">stable</span>
                <span class="badge bg-success me-1 mb-1">improve</span>
                <hr>
                <button class="btn btn-sm btn-outline-success">+ Tambah Kata</button>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Kamus Kata Negatif</div>
            <div class="card-body">
                <span class="badge bg-danger me-1 mb-1">war</span>
                <span class="badge bg-danger me-1 mb-1">crisis</span>
                <span class="badge bg-danger me-1 mb-1">inflation</span>
                <span class="badge bg-danger me-1 mb-1">delay</span>
                <span class="badge bg-danger me-1 mb-1">disaster</span>
                <hr>
                <button class="btn btn-sm btn-outline-danger">+ Tambah Kata</button>
            </div>
        </div>
    </div>
</div>
@endsection

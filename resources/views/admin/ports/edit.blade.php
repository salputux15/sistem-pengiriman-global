@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2>Edit Pelabuhan</h2>
    <a href="{{ route('admin.ports.index') }}" class="text-decoration-none">← Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.ports.update', $port) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pelabuhan</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $port->name) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Negara (2 huruf, misal ID)</label>
                    <input type="text" name="country_code" class="form-control" required value="{{ old('country_code', $port->country_code) }}" maxlength="2">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kota</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $port->city) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe Pelabuhan</label>
                    <select name="type" class="form-select">
                        <option value="Laut" {{ old('type', $port->type) == 'Laut' ? 'selected' : '' }}>Laut</option>
                        <option value="Udara" {{ old('type', $port->type) == 'Udara' ? 'selected' : '' }}>Udara</option>
                        <option value="Darat" {{ old('type', $port->type) == 'Darat' ? 'selected' : '' }}>Darat</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $port->latitude) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $port->longitude) }}">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary mt-3">Update Data</button>
        </form>
    </div>
</div>
@endsection

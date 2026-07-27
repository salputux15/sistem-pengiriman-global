@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Pelabuhan</h2>
    <a href="{{ route('admin.ports.create') }}" class="btn btn-primary">Tambah Pelabuhan</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-4">
            <div class="input-group" style="max-width: 400px;">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau kota..." value="{{ $search }}">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </div>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Nama Pelabuhan</th>
                    <th>Kode Negara</th>
                    <th>Kota</th>
                    <th>Tipe</th>
                    <th>Koordinat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ports as $port)
                <tr>
                    <td>{{ $port->name }}</td>
                    <td>{{ $port->country_code }}</td>
                    <td>{{ $port->city ?: '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $port->type }}</span></td>
                    <td><small>{{ $port->latitude ?? '-' }}, {{ $port->longitude ?? '-' }}</small></td>
                    <td>
                        <a href="{{ route('admin.ports.edit', $port) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.ports.destroy', $port) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pelabuhan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data pelabuhan.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $ports->links() }}
    </div>
</div>
@endsection

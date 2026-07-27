@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: #1f2937;">Daftar Pantauan</h2>
        <p class="text-muted mb-0">Pantau negara-negara tertentu beserta ringkasan khusus Anda.</p>
    </div>
    <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addWatchlistModal" style="border-radius: 10px; font-weight: 600;">
        + Tambah Negara
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger" style="border-radius: 12px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    @forelse($watchlists as $item)
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px; transition: transform 0.2s ease;">
            <div class="card-body position-relative">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">
                            <a href="/?country={{ $item->country_code }}" class="text-dark text-decoration-none" title="Lihat di Dashboard">
                                {{ $item->country->name ?? 'Unknown' }} ↗
                            </a>
                        </h5>
                        <small class="text-muted fw-medium">{{ $item->country_code }}</small>
                    </div>
                    
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 8px;">
                            ⋮
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px;">
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editWatchlistModal{{ $item->id }}">✏️ Edit Ringkasan</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('watchlist.destroy', $item) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin hapus dari pantauan?')">🗑️ Hapus Pantauan</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="p-3 mb-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; min-height: 100px;">
                    <h6 class="text-muted fw-bold mb-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Ringkasan Pantauan</h6>
                    <p class="mb-0 text-dark" style="font-size: 0.9rem; line-height: 1.5;">
                        {{ $item->notes ?: 'Belum ada ringkasan yang ditambahkan.' }}
                    </p>
                </div>
                
                <small class="text-muted">Ditambahkan pada: {{ $item->created_at->format('d M Y') }}</small>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editWatchlistModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 16px; border: none;">
                    <form action="{{ route('watchlist.update', $item) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-header border-bottom-0 pb-0">
                            <h5 class="modal-title fw-bold">Edit Ringkasan - {{ $item->country->name ?? $item->country_code }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label text-muted fw-medium">Ringkasan Pantauan</label>
                                <textarea name="notes" class="form-control" rows="5" style="border-radius: 10px;" placeholder="Tuliskan catatan khusus terkait negara ini...">{{ $item->notes }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                            <button type="submit" class="btn btn-primary" style="border-radius: 10px;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <div style="font-size:4rem; margin-bottom:1rem; opacity:0.2;">👁️</div>
            <h4 class="text-muted mb-3">Daftar Pantauan Kosong</h4>
            <p class="text-muted">Mulai pantau risiko negara-negara dengan menambahkannya ke daftar ini.</p>
            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addWatchlistModal" style="border-radius: 10px;">Tambah Negara Pertama</button>
        </div>
    </div>
    @endforelse
</div>

<!-- Add Modal -->
<div class="modal fade" id="addWatchlistModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <form action="{{ route('watchlist.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Pantauan Negara</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-medium">Pilih Negara</label>
                        <select name="country_code" class="form-select" required style="border-radius: 10px;">
                            <option value="">-- Pilih Negara --</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->code }}">{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-medium">Ringkasan / Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="4" style="border-radius: 10px;" placeholder="Contoh: Perhatikan risiko inflasi tinggi di kuartal depan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">Tambah Pantauan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

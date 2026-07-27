@extends('layouts.app')

@section('content')
<style>
    /* Premium Data Grid */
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

    .btn-primary-custom {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #fff; border: none;
        border-radius: 12px; padding: 10px 20px;
        font-weight: 700; font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-primary-custom:hover {
        transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4); color: #fff;
    }

    /* Form Inputs */
    .form-control, .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 16px;
        font-size: 0.95rem;
        color: #0f172a;
        background: #f8fafc;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        outline: none;
    }

    /* Table */
    .table { margin: 0; }
    .table thead th {
        background: #f8fafc; color: #64748b;
        font-weight: 700; font-size: 0.75rem;
        letter-spacing: 1px; text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 24px; white-space: nowrap;
    }
    .table tbody td {
        padding: 16px 24px; vertical-align: middle;
        color: #1e293b; font-size: 0.95rem;
        border-bottom: 1px solid #f1f5f9; font-weight: 500;
    }
    .table tbody tr { transition: background 0.2s; }
    .table tbody tr:hover { background: #f8fafc; }
    .table tbody tr:last-child td { border-bottom: none; }
    
    .article-title { font-weight: 800; color: #0f172a; display: block; margin-bottom: 4px; }
    .article-meta { font-size: 0.8rem; color: #64748b; }

    /* Badges */
    .badge-category { background: #eef2ff; color: #4f46e5; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem; font-weight: 800; border: 1px solid #c7d2fe; }
    .badge-published { background: #ecfdf5; color: #059669; border-radius: 99px; padding: 6px 14px; font-size: 0.75rem; font-weight: 800; }
    .badge-draft { background: #f1f5f9; color: #64748b; border-radius: 99px; padding: 6px 14px; font-size: 0.75rem; font-weight: 800; }

    /* Action buttons */
    .btn-action-icon {
        width: 34px; height: 34px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        border: none; transition: all 0.2s ease;
        background: #f1f5f9; color: #64748b;
    }
    .btn-action-icon:hover { background: #e2e8f0; color: #0f172a; transform: translateY(-2px); }
    .btn-action-edit:hover { background: #eef2ff; color: #4f46e5; }
    .btn-action-delete:hover { background: #fef2f2; color: #dc2626; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Manajemen Artikel</h1>
        <p class="text-muted mb-0">Kelola dan terbitkan intelijen berita logistik rantai pasok.</p>
    </div>
    <div>
        <a href="{{ route('admin.articles.create') }}" class="btn-primary-custom text-decoration-none">
            <i class="ph-bold ph-pencil-line"></i> Tulis Artikel Baru
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success d-flex align-items-center gap-2 mb-4" style="border-radius: 16px; border: 1px solid #34d399; background: #ecfdf5; color: #065f46;">
    <i class="ph-fill ph-check-circle" style="font-size: 1.2rem;"></i> <strong>Berhasil!</strong> {{ session('success') }}
</div>
@endif

<div class="glass-panel mb-5">
    <div class="panel-header-custom d-flex align-items-center justify-content-between flex-wrap gap-3">
        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
            <i class="ph-fill ph-newspaper text-primary"></i> Daftar Artikel
        </h5>
        
        <form method="GET" action="{{ route('admin.articles.index') }}" class="d-flex gap-2">
            <div class="position-relative">
                <i class="ph-bold ph-magnifying-glass text-muted" style="position: absolute; left: 14px; top: 12px;"></i>
                <input type="text" name="search" class="form-control ps-5" placeholder="Cari judul..." value="{{ $search ?? '' }}">
            </div>
            <select name="status" class="form-select" style="width: 140px; cursor: pointer;">
                <option value="">Semua Status</option>
                <option value="published" {{ ($status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ ($status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="btn btn-primary-custom" style="padding: 10px 16px; box-shadow: none;">Filter</button>
            @if(($search ?? '') || ($status ?? ''))
            <a href="{{ route('admin.articles.index') }}" class="btn btn-light fw-bold" style="border-radius: 12px; padding: 10px 16px; border: 1px solid #cbd5e1;">Reset</a>
            @endif
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-borderless">
            <thead>
                <tr>
                    <th class="ps-4">Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td class="ps-4">
                        <span class="article-title">{{ $article->title }}</span>
                        <span class="article-meta"><i class="ph-bold ph-user me-1"></i> {{ $article->author_name ?? 'Unknown' }}</span>
                    </td>
                    <td><span class="badge-category">{{ $article->category }}</span></td>
                    <td>
                        @if($article->status == 'published')
                            <span class="badge-published"><span style="color:#10b981;">●</span> Published</span>
                        @else
                            <span class="badge-draft"><span style="color:#94a3b8;">●</span> Draft</span>
                        @endif
                    </td>
                    <td class="text-muted"><i class="ph-bold ph-calendar-blank me-1"></i> {{ $article->created_at->format('d M Y') }}</td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn-action-icon btn-action-edit" title="Edit Artikel">
                                <i class="ph-bold ph-pencil-simple"></i>
                            </a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus artikel ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action-icon btn-action-delete" title="Hapus Artikel">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="mb-3 text-muted"><i class="ph-thin ph-article" style="font-size: 3rem;"></i></div>
                        <h6 class="fw-bold text-dark">Belum Ada Artikel</h6>
                        <p class="text-muted small">Tidak ada artikel yang ditemukan dengan kata kunci pencarian Anda.</p>
                        <a href="{{ route('admin.articles.create') }}" class="btn-primary-custom mt-2"><i class="ph-bold ph-plus"></i> Buat Artikel</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($articles->hasPages())
    <div class="card-footer bg-transparent" style="border-top:1px solid #f1f5f9; padding:20px 24px;">
        {{ $articles->appends(['search' => $search ?? '', 'status' => $status ?? ''])->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

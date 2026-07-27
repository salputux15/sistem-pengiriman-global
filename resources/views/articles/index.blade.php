@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Berita Rantai Pasok</h1>
        <p class="text-muted mb-0">Intelijen risiko, tren logistik global, dan pembaruan terkini.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-9">
        @if($articles->count() > 0)
            <div class="row g-4">
                @foreach($articles as $article)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; transition: all 0.3s ease;">
                        <!-- Minimalist Image Header -->
                        <div style="height: 160px; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); display:flex; align-items:center; justify-content:center; color: #94a3b8; position: relative;">
                            <i class="ph-fill ph-article" style="font-size: 4rem; opacity: 0.5;"></i>
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 50%; background: linear-gradient(to top, rgba(255,255,255,1), transparent);"></div>
                        </div>
                        
                        <div class="card-body pt-1 px-4">
                            <span class="badge mb-3 px-2 py-1" style="background: #eef2ff; color: #6366f1; border: 1px solid #c7d2fe; border-radius: 6px; font-weight: 600;">
                                {{ $article->category }}
                            </span>
                            <h5 class="card-title fw-bold mb-3" style="font-size: 1.1rem; line-height: 1.4;">
                                <a href="{{ route('articles.show', $article->slug) }}" class="text-dark text-decoration-none hover-primary" style="transition: color 0.2s;">
                                    {{ $article->title }}
                                </a>
                            </h5>
                            <p class="card-text text-muted" style="font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $article->excerpt }}
                            </p>
                        </div>
                        
                        <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                            <div class="d-flex justify-content-between align-items-center mt-2 border-top pt-3">
                                <small class="text-muted fw-bold d-flex align-items-center gap-1">
                                    <i class="ph-fill ph-user-circle text-primary"></i> {{ $article->author_name }}
                                </small>
                                <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.8rem;">
                                    <i class="ph ph-calendar-blank"></i> {{ $article->published_at->format('d M Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-5 d-flex justify-content-center">
                {{ $articles->links() }}
            </div>
        @else
            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 20px;">
                <div class="card-body">
                    <i class="ph-fill ph-folder-open text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                    <h5 class="fw-bold text-dark mb-1">Tidak Ada Artikel</h5>
                    <p class="text-muted">Belum ada berita atau artikel yang dipublikasikan dengan kata kunci tersebut.</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-3">
        <!-- Search Box -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-dark"><i class="ph-fill ph-magnifying-glass text-primary me-2"></i> Cari Artikel</h6>
                <form method="GET" action="{{ route('articles.index') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Kata kunci..." value="{{ $search }}" style="border-radius: 10px 0 0 10px;">
                        <button class="btn btn-primary px-3" type="submit" style="border-radius: 0 10px 10px 0;">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Categories -->
        <div class="card border-0 shadow-sm" style="border-radius: 20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-dark"><i class="ph-fill ph-tag text-primary me-2"></i> Kategori</h6>
                <div class="list-group list-group-flush gap-2">
                    <a href="{{ route('articles.index') }}" class="list-group-item list-group-item-action border-0 px-3 py-2 rounded {{ !$category ? 'fw-bold text-primary bg-primary bg-opacity-10' : 'text-muted bg-light hover-gray' }}" style="transition: all 0.2s;">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                    <a href="{{ route('articles.index', ['category' => $cat]) }}" class="list-group-item list-group-item-action border-0 px-3 py-2 rounded {{ $category == $cat ? 'fw-bold text-primary bg-primary bg-opacity-10' : 'text-muted bg-light hover-gray' }}" style="transition: all 0.2s;">
                        {{ $cat }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-primary:hover {
        color: #6366f1 !important;
    }
    .hover-gray:hover {
        background-color: #e2e8f0 !important;
    }
    .card:hover {
        border-color: #cbd5e1;
    }
    
    /* Pagination Tweaks */
    .pagination {
        gap: 5px;
    }
    .page-item .page-link {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 8px 16px;
        transition: all 0.2s;
    }
    .page-item.active .page-link {
        background-color: #6366f1;
        border-color: #6366f1;
        color: white;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
    }
    .page-item .page-link:hover:not(.active) {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
    }
</style>
@endsection

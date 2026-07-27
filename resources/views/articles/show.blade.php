@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('articles.index') }}" class="btn btn-light rounded-pill px-4 py-2 border-0 shadow-sm text-muted fw-bold hover-dark" style="transition: all 0.2s;">
        <i class="ph-bold ph-arrow-left me-2"></i> Kembali ke Berita
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-sm" style="border-radius: 24px; overflow: hidden;">
            <!-- Hero Header -->
            <div style="height: 320px; background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); display:flex; align-items:center; justify-content:center; color: #ffffff; position: relative; overflow: hidden;">
                <!-- Decorative background elements -->
                <div style="position: absolute; top: -50%; left: -20%; width: 60%; height: 200%; background: radial-gradient(circle, rgba(99,102,241,0.3) 0%, transparent 60%); filter: blur(40px);"></div>
                <div style="position: absolute; bottom: -50%; right: -20%; width: 60%; height: 200%; background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 60%); filter: blur(40px);"></div>
                
                <i class="ph-fill ph-article" style="font-size: 6rem; z-index: 2; text-shadow: 0 10px 30px rgba(0,0,0,0.5); opacity: 0.9;"></i>
                
                <!-- Bottom fade -->
                <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 100px; background: linear-gradient(to top, #ffffff, transparent); z-index: 3;"></div>
            </div>
            
            <div class="card-body px-4 px-md-5 pt-0 pb-5" style="position: relative; z-index: 4; margin-top: -30px;">
                <div class="mb-5 text-center">
                    <span class="badge mb-4 px-3 py-2" style="background: #eef2ff; color: #6366f1; border: 1px solid #c7d2fe; border-radius: 99px; font-weight: 700; font-size: 0.85rem; box-shadow: 0 4px 12px rgba(255,255,255,1);">
                        {{ $article->category }}
                    </span>
                    <h1 class="fw-800 text-dark mb-4" style="font-size: 2.5rem; line-height: 1.3; letter-spacing: -0.5px;">{{ $article->title }}</h1>
                    
                    <div class="d-flex align-items-center justify-content-center gap-4">
                        <div class="d-flex align-items-center gap-2 text-muted fw-bold">
                            <div style="width: 36px; height: 36px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6366f1;">
                                <i class="ph-fill ph-user" style="font-size: 1.2rem;"></i>
                            </div>
                            {{ $article->author_name }}
                        </div>
                        <div style="width: 4px; height: 4px; border-radius: 50%; background: #cbd5e1;"></div>
                        <div class="text-muted d-flex align-items-center gap-2 fw-medium">
                            <i class="ph ph-calendar-blank" style="font-size: 1.2rem;"></i>
                            {{ $article->published_at->format('d F Y') }}
                        </div>
                    </div>
                </div>

                <div class="article-content" style="font-size: 1.15rem; line-height: 1.9; color: #334155;">
                    {!! nl2br(e($article->content)) !!}
                </div>
                
                <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        <button class="btn btn-light rounded-circle" style="width: 45px; height: 45px;" title="Bagikan ke Twitter">
                            <i class="ph-fill ph-twitter-logo text-primary" style="font-size: 1.3rem;"></i>
                        </button>
                        <button class="btn btn-light rounded-circle" style="width: 45px; height: 45px;" title="Bagikan ke LinkedIn">
                            <i class="ph-fill ph-linkedin-logo text-primary" style="font-size: 1.3rem;"></i>
                        </button>
                        <button class="btn btn-light rounded-circle" style="width: 45px; height: 45px;" title="Salin Tautan">
                            <i class="ph-fill ph-link text-muted" style="font-size: 1.3rem;"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if($related->count() > 0)
        <div class="mt-5 pt-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <h4 class="fw-bold mb-0">Baca Juga</h4>
                <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
            </div>
            
            <div class="row g-4">
                @foreach($related as $rel)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px; transition: transform 0.2s ease;">
                        <div class="card-body p-4">
                            <span class="badge bg-light text-muted border mb-2">{{ $rel->category }}</span>
                            <h6 class="fw-bold mb-3" style="line-height: 1.5;">
                                <a href="{{ route('articles.show', $rel->slug) }}" class="text-dark text-decoration-none hover-primary" style="transition: color 0.2s;">{{ $rel->title }}</a>
                            </h6>
                            <small class="text-muted d-flex align-items-center gap-1">
                                <i class="ph ph-calendar-blank"></i> {{ $rel->published_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .hover-dark:hover {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }
    .hover-primary:hover {
        color: #6366f1 !important;
    }
    .article-content p {
        margin-bottom: 1.5rem;
    }
    .article-content blockquote {
        border-left: 4px solid #6366f1;
        padding-left: 20px;
        font-style: italic;
        color: #475569;
        background: #f8fafc;
        padding: 20px;
        border-radius: 0 12px 12px 0;
        margin: 2rem 0;
    }
</style>
@endsection

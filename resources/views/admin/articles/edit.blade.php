@extends('layouts.app')

@section('content')
<style>
    .editor-card { 
        max-width: 800px; 
        margin: 0 auto; 
    }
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

    .form-label { font-weight: 700; font-size: 0.85rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-control, .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        outline: none;
    }
    textarea.form-control { resize: vertical; line-height: 1.6; }

    .btn-primary-custom {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #fff; border: none;
        border-radius: 12px; padding: 14px 32px;
        font-weight: 800; font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4); color: #fff; }

    .btn-light-custom {
        background: #f1f5f9; color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 12px; padding: 10px 20px;
        font-weight: 700; font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-light-custom:hover { background: #e2e8f0; color: #0f172a; }

    .section-title {
        font-size: 1.1rem; font-weight: 800;
        color: #0f172a; margin-bottom: 20px;
        display: flex; align-items: center; gap: 10px;
    }
</style>

<div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
    <a href="{{ route('admin.articles.index') }}" class="btn btn-light-custom" style="padding: 8px 14px; font-size: 0.85rem;">
        <i class="ph-bold ph-arrow-left"></i> Kembali
    </a>
    <div>
        <h1 class="h3 fw-800 mb-0" style="color: #0f172a;">Edit Artikel</h1>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger d-flex align-items-center gap-3 mb-4" style="border-radius: 16px; border: 1px solid #fca5a5; background: #fef2f2; color: #991b1b;">
    <i class="ph-fill ph-warning-circle" style="font-size: 1.5rem;"></i>
    <div>
        <strong class="d-block mb-1">Terdapat Kesalahan!</strong>
        <ul class="mb-0 ps-3" style="font-size: 0.85rem;">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    </div>
</div>
@endif

<div class="editor-card mb-5">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST">
        @csrf @method('PUT')
        
        <div class="glass-panel">
            <div class="panel-header-custom d-flex justify-content-between align-items-center">
                <div class="section-title mb-0">
                    <i class="ph-fill ph-pen-nib text-primary"></i> Editor Artikel
                </div>
                
                <span class="badge" style="background:#eef2ff; color:#4f46e5; border:1px solid #c7d2fe; font-size:0.75rem;">
                    Dibuat: {{ $article->created_at->format('d M Y') }}
                </span>
            </div>
            
            <div class="card-body p-4 p-xl-5">
                <div class="mb-4">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text" name="title" class="form-control fw-bold" style="font-size: 1.2rem; padding: 16px 20px;" required value="{{ old('title', $article->title) }}">
                </div>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <div class="position-relative">
                            <i class="ph-bold ph-tag text-muted" style="position: absolute; left: 16px; top: 16px;"></i>
                            <input type="text" name="category" class="form-control ps-5" required value="{{ old('category', $article->category) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Terbit</label>
                        <select name="status" class="form-select" style="cursor: pointer;">
                            <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Simpan sebagai Draft</option>
                            <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published 🚀</option>
                        </select>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label d-flex justify-content-between">
                        Konten Artikel
                        <span class="text-muted text-lowercase" style="font-size:0.75rem; font-weight:500;">Format teks standar didukung</span>
                    </label>
                    <textarea name="content" class="form-control" rows="14" required>{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-3 pt-3 border-top" style="border-color: #f1f5f9 !important;">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-light-custom" style="padding: 14px 24px;">Batal Edit</a>
                    <button type="submit" class="btn-primary-custom"><i class="ph-bold ph-floppy-disk"></i> Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

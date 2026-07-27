@extends('layouts.app')

@section('content')
<style>
    .edit-card { 
        max-width: 680px; 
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
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        outline: none;
    }
    .form-control.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: 0.8rem; color: #dc2626; font-weight: 500; }

    .btn-primary-custom {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #fff; border: none;
        border-radius: 12px; padding: 12px 28px;
        font-weight: 800; font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4); color: #fff; }

    .btn-light-custom {
        background: #f1f5f9; color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 12px; padding: 12px 20px;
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

    .user-profile-header {
        display: flex; align-items: center; gap: 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 28px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
    }
    .user-avatar-lg {
        width: 72px; height: 72px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ffffff;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.1);
    }
    .hint-text { font-size: 0.8rem; color: #64748b; margin-top: 6px; font-weight: 500; }
    
    .badge-role { padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; }
    .badge-admin { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
    .badge-user { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }
    .badge-status { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 800; margin-left: 8px; }
    .badge-active { background: #ecfdf5; color: #059669; }
    .badge-inactive { background: #fef2f2; color: #dc2626; }
</style>

<div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
    <a href="{{ route('admin.users.index') }}" class="btn btn-light-custom" style="padding: 8px 14px; font-size: 0.85rem;">
        <i class="ph-bold ph-arrow-left"></i> Kembali
    </a>
    <div>
        <h1 class="h3 fw-800 mb-0" style="color: #0f172a;">Edit Profil Pengguna</h1>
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

<div class="edit-card">
    {{-- User Profile Header --}}
    <div class="user-profile-header">
        <img src="{{ $user->avatar_url }}" class="user-avatar-lg" alt="{{ $user->name }}">
        <div>
            <div style="font-weight:900; font-size:1.3rem; color:#0f172a;">{{ $user->name }}</div>
            <div style="font-size:0.9rem; color:#64748b; font-weight:500;" class="mb-2">{{ $user->email }}</div>
            <div class="d-flex align-items-center">
                @if($user->role === 'admin')
                    <span class="badge-role badge-admin"><i class="ph-bold ph-shield-star me-1"></i> Admin</span>
                @else
                    <span class="badge-role badge-user"><i class="ph-bold ph-user me-1"></i> User</span>
                @endif
                
                @if($user->is_active)
                    <span class="badge-status badge-active"><span style="color:#10b981;">●</span> Aktif</span>
                @else
                    <span class="badge-status badge-inactive"><span style="color:#ef4444;">●</span> Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="glass-panel mb-4">
            <div class="panel-header-custom">
                <div class="section-title mb-0">
                    <i class="ph-fill ph-identification-card text-primary"></i> Informasi Dasar
                </div>
            </div>
            <div class="card-body p-4 p-xl-5">
                <div class="mb-4">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Hak Akses (Role)</label>
                        <select name="role" class="form-select" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                            <option value="user"  {{ old('role', $user->role) === 'user'  ? 'selected' : '' }}>👤 User Biasa</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>👑 Administrator</option>
                        </select>
                        @if($user->id === auth()->id())
                        <div class="hint-text text-danger mt-2"><i class="ph-bold ph-warning"></i> Tidak bisa mengubah role akun sendiri</div>
                        <input type="hidden" name="role" value="{{ $user->role }}">
                        @endif
                    </div>
                    <div class="col-md-6 d-flex flex-column justify-content-center">
                        <label class="form-label mb-3">Status Akun</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="editIsActive"
                                   style="width: 46px; height: 24px;"
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                   {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                            <label class="form-check-label ms-2 fw-bold text-dark mt-1" for="editIsActive">Akun Aktif (Bisa Login)</label>
                            @if($user->id === auth()->id())
                            <input type="hidden" name="is_active" value="1">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-panel mb-5">
            <div class="panel-header-custom">
                <div class="section-title mb-0">
                    <i class="ph-fill ph-lock-key text-primary"></i> Ganti Password
                </div>
            </div>
            <div class="card-body p-4 p-xl-5">
                <div class="alert alert-info d-flex gap-2" style="border-radius: 12px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;">
                    <i class="ph-fill ph-info" style="font-size: 1.2rem;"></i>
                    <span style="font-size: 0.85rem; font-weight: 500;">Kosongkan kolom di bawah ini jika Anda tidak ingin mengubah password saat ini.</span>
                </div>
                
                <div class="row g-4 mt-1">
                    <div class="col-md-6">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 mb-5">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light-custom">Batal</a>
            <button type="submit" class="btn-primary-custom"><i class="ph-bold ph-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<style>
    /* Premium Data Grid (SaaS Style) */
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
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        color: #fff;
    }

    /* Search bar */
    .search-form .form-control {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 16px;
        font-size: 0.95rem;
        color: #0f172a;
        min-width: 280px;
        background: #f8fafc;
        transition: all 0.3s ease;
    }
    .search-form .form-control:focus {
        border-color: #6366f1;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
        outline: none;
    }

    /* Table */
    .table { margin: 0; }
    .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 24px;
        white-space: nowrap;
    }
    .table tbody td {
        padding: 16px 24px;
        vertical-align: middle;
        color: #1e293b;
        font-size: 0.95rem;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
    }
    .table tbody tr { transition: background 0.2s; }
    .table tbody tr:hover { background: #f8fafc; }
    .table tbody tr:last-child td { border-bottom: none; }

    /* Avatar */
    .user-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .user-info { display: flex; align-items: center; gap: 14px; }
    .user-name { font-weight: 800; color: #0f172a; font-size: 1rem; }
    .user-email { font-size: 0.8rem; color: #64748b; font-weight: 500; }

    /* Badges */
    .badge-role-admin {
        background: #eef2ff; color: #4f46e5;
        border-radius: 8px; padding: 6px 12px;
        font-size: 0.75rem; font-weight: 800;
        border: 1px solid #c7d2fe;
    }
    .badge-role-user {
        background: #f8fafc; color: #64748b;
        border-radius: 8px; padding: 6px 12px;
        font-size: 0.75rem; font-weight: 700;
        border: 1px solid #e2e8f0;
    }
    .badge-status-active {
        background: #ecfdf5; color: #059669;
        border-radius: 99px; padding: 6px 14px;
        font-size: 0.75rem; font-weight: 800;
    }
    .badge-status-inactive {
        background: #fef2f2; color: #dc2626;
        border-radius: 99px; padding: 6px 14px;
        font-size: 0.75rem; font-weight: 800;
    }

    /* Action buttons */
    .btn-action-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        border: none;
        transition: all 0.2s ease;
        background: #f1f5f9;
        color: #64748b;
    }
    .btn-action-icon:hover { background: #e2e8f0; color: #0f172a; transform: translateY(-2px); }
    
    .btn-action-edit:hover { background: #eef2ff; color: #4f46e5; }
    .btn-action-toggle:hover { background: #fef3c7; color: #d97706; }
    .btn-action-delete:hover { background: #fef2f2; color: #dc2626; }

    /* Modal */
    .modal-content {
        border: none;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .modal-header {
        border-bottom: 1px solid #f1f5f9;
        padding: 24px 30px;
        background: #f8fafc;
    }
    .modal-header .modal-title { font-weight: 800; color: #0f172a; font-size: 1.2rem; }
    .modal-body { padding: 30px; }
    .modal-footer { border-top: 1px solid #f1f5f9; padding: 20px 30px; background: #f8fafc; }
    
    .form-label { font-weight: 700; font-size: 0.85rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-control, .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
    }

    /* Stats bar */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25); }
    .stat-icon {
        width: 50px; height: 50px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
    }
    .stat-value { font-size: 1.8rem; font-weight: 900; color: #ffffff; line-height: 1.2; }
    .stat-label { font-size: 0.8rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-800" style="color: #0f172a;">Manajemen User</h1>
        <p class="text-muted mb-0">Kelola akses, wewenang, dan profil pengguna sistem Anda.</p>
    </div>
    <div>
        <button class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="ph-bold ph-plus"></i> Tambah User
        </button>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
<div class="alert alert-success d-flex align-items-center gap-2 mb-4" style="border-radius: 16px; border: 1px solid #34d399; background: #ecfdf5; color: #065f46;">
    <i class="ph-fill ph-check-circle" style="font-size: 1.2rem;"></i> <strong>Berhasil!</strong> {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div class="stats-bar">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255,255,255,0.1); color: #cbd5e1;"><i class="ph-fill ph-users"></i></div>
        <div>
            <div class="stat-value">{{ \App\Models\User::count() }}</div>
            <div class="stat-label">Total User</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(99,102,241,0.2); color: #818cf8;"><i class="ph-fill ph-shield-check"></i></div>
        <div>
            <div class="stat-value" style="color: #818cf8;">{{ \App\Models\User::where('role','admin')->count() }}</div>
            <div class="stat-label">Admin</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.2); color: #34d399;"><i class="ph-fill ph-user-check"></i></div>
        <div>
            <div class="stat-value" style="color: #34d399;">{{ \App\Models\User::where('is_active',true)->count() }}</div>
            <div class="stat-label">Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239,68,68,0.2); color: #f87171;"><i class="ph-fill ph-user-minus"></i></div>
        <div>
            <div class="stat-value" style="color: #f87171;">{{ \App\Models\User::where('is_active',false)->count() }}</div>
            <div class="stat-label">Nonaktif</div>
        </div>
    </div>
</div>

{{-- Main Data Grid --}}
<div class="glass-panel mb-5">
    <div class="panel-header-custom d-flex align-items-center justify-content-between flex-wrap gap-3">
        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
            <i class="ph-fill ph-table text-primary"></i> Daftar Pengguna
        </h5>
        
        <form method="GET" action="{{ route('admin.users.index') }}" class="search-form d-flex gap-2">
            <div class="position-relative">
                <i class="ph-bold ph-magnifying-glass text-muted" style="position: absolute; left: 14px; top: 12px;"></i>
                <input type="text" name="search" class="form-control ps-5" placeholder="Cari nama / email..." value="{{ $search ?? '' }}">
            </div>
            <button type="submit" class="btn btn-primary-custom" style="padding: 10px 16px;">Cari</button>
            @if($search)
            <a href="{{ route('admin.users.index') }}" class="btn btn-light fw-bold" style="border-radius: 12px; padding: 10px 16px; border: 1px solid #cbd5e1;">Reset</a>
            @endif
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-borderless">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>User / Pengguna</th>
                    <th>Hak Akses</th>
                    <th>Status</th>
                    <th>Tgl Bergabung</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td class="ps-4 text-muted fw-bold">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div class="user-info">
                            <img src="{{ $user->avatar_url }}" class="user-avatar" alt="{{ $user->name }}">
                            <div>
                                <div class="user-name">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                    <span class="badge bg-indigo text-white ms-2" style="font-size:0.65rem; padding: 3px 8px; border-radius: 10px; background: #4f46e5;">Anda</span>
                                    @endif
                                </div>
                                <div class="user-email">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge-role-admin"><i class="ph-bold ph-shield-star me-1"></i> Admin</span>
                        @else
                            <span class="badge-role-user"><i class="ph-bold ph-user me-1"></i> User</span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge-status-active"><span style="color:#10b981;">●</span> Aktif</span>
                        @else
                            <span class="badge-status-inactive"><span style="color:#ef4444;">●</span> Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-muted"><i class="ph-bold ph-calendar-blank me-1"></i> {{ $user->created_at->format('d M Y') }}</td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            {{-- Edit --}}
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-action-icon btn-action-edit" title="Edit Data">
                                <i class="ph-bold ph-pencil-simple"></i>
                            </a>

                            @if($user->id !== auth()->id())
                                {{-- Toggle aktif/nonaktif --}}
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" style="display:inline;" onsubmit="return confirm('Ubah status user ini?');">
                                    @csrf
                                    <button type="submit" class="btn-action-icon btn-action-toggle" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if($user->is_active)
                                            <i class="ph-bold ph-lock-key"></i>
                                        @else
                                            <i class="ph-bold ph-lock-key-open text-success"></i>
                                        @endif
                                    </button>
                                </form>

                                {{-- Delete --}}
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Yakin hapus permanen user {{ $user->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-icon btn-action-delete" title="Hapus Permanen">
                                        <i class="ph-bold ph-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="mb-3 text-muted"><i class="ph-thin ph-users" style="font-size: 3rem;"></i></div>
                        <h6 class="fw-bold text-dark">Belum Ada Data</h6>
                        <p class="text-muted small">Tidak ada user yang ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-transparent" style="border-top:1px solid #f1f5f9; padding:20px 24px;">
        {{ $users->appends(['search' => $search])->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- ===== MODAL: Tambah User ===== --}}
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h5 class="modal-title d-flex align-items-center gap-2"><i class="ph-fill ph-user-plus text-primary"></i> Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="border-radius: 50%;"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-body">
                    @if($errors->any())
                    <div class="alert alert-danger mb-4" style="border-radius: 12px; font-size: 0.9rem;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Cth: Jhon Doe" required value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@perusahaan.com" required value="{{ old('email') }}">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Pass</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Hak Akses (Role)</label>
                        <select name="role" class="form-select" required>
                            <option value="user" selected>User (Dashboard Biasa)</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="createIsActive" checked style="width: 40px; height: 20px;">
                        <label class="form-check-label ms-2 fw-bold text-dark mt-1" for="createIsActive">Akun Langsung Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light fw-bold px-4" style="border-radius: 12px;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom"><i class="ph-bold ph-floppy-disk"></i> Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any() && old('name'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('createUserModal')).show();
    });
</script>
@endif

@endsection

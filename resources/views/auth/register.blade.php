<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — SalsaMonitor</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        * { font-family: 'Outfit', sans-serif; }
        
        body, html {
            height: 100%;
            margin: 0;
            background: #ffffff;
            overflow-x: hidden;
        }

        .split-layout {
            display: flex;
            min-height: 100vh;
        }

        /* LEFT SIDE - BRANDING */
        .split-left {
            flex: 0 0 45%;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            position: relative;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 60px;
            overflow: hidden;
        }
        
        /* Decorative Background Elements */
        .split-left::before {
            content: '';
            position: absolute;
            top: -20%; left: -10%;
            width: 70%; height: 70%;
            background: radial-gradient(circle, rgba(99,102,241,0.4) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
        }
        .split-left::after {
            content: '';
            position: absolute;
            bottom: -10%; right: -20%;
            width: 80%; height: 80%;
            background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(80px);
        }

        .brand-logo {
            position: relative;
            z-index: 10;
            font-size: 1.8rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: 0.5px;
        }
        .brand-logo i { color: #8b5cf6; font-size: 2.2rem; }

        .brand-hero {
            position: relative;
            z-index: 10;
            margin-bottom: 40px;
        }
        .brand-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            background: linear-gradient(to right, #ffffff, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .brand-hero p {
            font-size: 1.1rem;
            color: #94a3b8;
            max-width: 400px;
            line-height: 1.6;
        }

        /* RIGHT SIDE - FORM */
        .split-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 40px;
            overflow-y: auto;
        }

        .form-container {
            width: 100%;
            max-width: 440px;
        }

        .form-header h2 {
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            font-size: 2rem;
        }
        .form-header p {
            color: #64748b;
            margin-bottom: 40px;
        }

        /* Form Inputs */
        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.2rem;
            transition: color 0.3s ease;
            z-index: 5;
        }
        .form-control {
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 14px 16px 14px 48px;
            font-size: 1rem;
            color: #334155;
            background: #f8fafc;
            transition: all 0.3s ease;
            position: relative;
        }
        .form-control:focus {
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }
        .form-control.is-invalid {
            border-color: #ef4444;
        }
        .form-control:focus ~ i, .input-group-custom:focus-within i {
            color: #6366f1;
        }
        .invalid-feedback {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 6px;
            display: block;
            margin-left: 4px;
        }

        /* Submit Button */
        .btn-submit {
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
            margin-top: 10px;
        }
        .btn-submit:hover {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
            color: #ffffff;
        }
        .btn-submit i { font-size: 1.2rem; }

        /* Helpers */
        .auth-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            font-size: 0.9rem;
        }
        .auth-links a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        .auth-links a:hover { color: #4f46e5; }

        /* Alerts */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .split-left { display: none !important; }
            .split-right { padding: 24px; }
        }
    </style>
</head>
<body>

<div class="split-layout">
    <!-- LEFT SIDE - Branding -->
    <div class="split-left d-none d-lg-flex">
        <div class="brand-logo">
            <i class="ph-fill ph-waves"></i>
            SalsaMonitor
        </div>
        
        <div class="brand-hero">
            <h1>Bergabung<br>Bersama<br>Kami.</h1>
            <p>Daftar sekarang dan dapatkan akses penuh untuk memantau metrik global, tren pelabuhan, dan simulasi rantai pasok secara real-time.</p>
        </div>
        
        <div class="brand-footer" style="position:relative; z-index:10; font-size:0.85rem; color:rgba(255,255,255,0.5);">
            &copy; {{ date('Y') }} SalsaMonitor. Hak Cipta Dilindungi.
        </div>
    </div>

    <!-- RIGHT SIDE - Form -->
    <div class="split-right">
        <div class="form-container">
            <div class="form-header">
                <h2>Buat Akun Baru</h2>
                <p>Isi formulir di bawah ini untuk mendaftar</p>
            </div>

            @if($errors->any())
            <div class="alert-error">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="/register">
                @csrf
                
                <div class="input-group-custom">
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
                    <i class="ph ph-user"></i>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="input-group-custom">
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Alamat Email" value="{{ old('email') }}" required>
                    <i class="ph ph-envelope-simple"></i>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="input-group-custom">
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kata Sandi (Min. 6 Karakter)" required>
                    <i class="ph ph-lock-key"></i>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="input-group-custom mb-4">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Konfirmasi Kata Sandi" required>
                    <i class="ph ph-lock-key-fill"></i>
                </div>

                <button type="submit" class="btn-submit">
                    Daftar Sekarang <i class="ph ph-arrow-right"></i>
                </button>
            </form>

            <div class="auth-links mt-5 text-center d-block">
                <span style="color:#64748b;">Sudah memiliki akun?</span> 
                <a href="/login">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

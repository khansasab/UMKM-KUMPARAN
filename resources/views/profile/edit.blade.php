<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - {{ Auth::user()->role == 'admin' ? 'Admin' : ucfirst(Auth::user()->role) }} KUMPARAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e40af;
            --accent-blue: #3b82f6;
            --light-blue: #eff6ff;
            --soft-blue: #dbeafe;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .navbar-profile {
            background: #ffffff;
            padding: 0.8rem 2rem;
            border-bottom: 3px solid var(--primary-blue);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .brand-logo {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: var(--primary-blue);
            text-decoration: none;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-blue);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .form-section {
            padding: 2rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .form-section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label-custom {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control-custom {
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--success-green) 0%, #059669 100%);
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .btn-back {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }

        .alert-custom {
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        @if(Auth::user()->role == 'admin')
        :root {
            --success-green: #10b981;
        }
        @endif
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-profile sticky-top">
        <div class="container-fluid">
            <a class="brand-logo" href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : (Auth::user()->role == 'mitra' ? route('mitra.dashboard') : route('umkm.dashboard')) }}">
                KUMPARAN<span class="text-primary">.</span>
                @if(Auth::user()->role == 'admin')
                    <span class="text-muted"> Admin</span>
                @endif
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : (Auth::user()->role == 'mitra' ? route('mitra.dashboard') : route('umkm.dashboard')) }}">
                    <i class="bi bi-house me-1"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : (Auth::user()->role == 'mitra' ? route('mitra.dashboard') : route('umkm.dashboard')) }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <h3 class="fw-bold mb-2">{{ Auth::user()->name }}</h3>
                        <p class="mb-0 opacity-75">
                            <i class="bi bi-envelope me-2"></i>{{ Auth::user()->email }}
                        </p>
                        <span class="badge bg-white text-primary mt-2 px-3 py-1">
                            {{ strtoupper(Auth::user()->role) }}
                        </span>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="bi bi-person-circle"></i>
                            Informasi Profil
                        </div>

                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success alert-custom mb-4">
                                <i class="bi bi-check-circle me-2"></i>Profil berhasil diperbarui!
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('patch')

                            <div class="mb-3">
                                <label class="form-label-custom">Nama</label>
                                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" 
                                       class="form-control form-control-custom" required autofocus>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Email</label>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                                       class="form-control form-control-custom" required>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-save">
                                    <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="bi bi-key"></i>
                            Ubah Password
                        </div>

                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success alert-custom mb-4">
                                <i class="bi bi-check-circle me-2"></i>Password berhasil diperbarui!
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label-custom">Password Saat Ini</label>
                                <input type="password" name="current_password" 
                                       class="form-control form-control-custom" required>
                                @error('current_password', 'updatePassword')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Password Baru</label>
                                <input type="password" name="password" 
                                       class="form-control form-control-custom" required>
                                @error('password', 'updatePassword')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" 
                                       class="form-control form-control-custom" required>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-save">
                                    <i class="bi bi-key me-2"></i>Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

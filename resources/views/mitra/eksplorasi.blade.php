<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Saya - Kumparan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --dark-navy: #1a365d;
            --bg-light: #f4f7fa;
            --success-green: #10b981;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-light); 
            color: #2d3748; 
        }

        .navbar-mitra { 
            background: #ffffff; 
            padding: 0.8rem 2rem; 
            border-bottom: 3px solid var(--primary-blue); 
            z-index: 1060;
        }
        .brand-logo { 
            font-size: 1.25rem; 
            font-weight: 800; 
            letter-spacing: 1px; 
            color: var(--dark-navy); 
            text-decoration: none; 
        }
        .navbar-mitra .nav-link { 
            color: #4a5568 !important; 
            font-weight: 600; 
            transition: 0.2s; 
            font-size: 0.9rem;
        }
        .navbar-mitra .nav-link:hover, .navbar-mitra .nav-link.active { 
            color: var(--primary-blue) !important; 
        }

        /* Partner Card Styling */
        .partner-card { 
            border: none; 
            border-radius: 20px; 
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); 
            transition: all 0.3s ease; 
            border: 1px solid rgba(0,0,0,0.03);
            overflow: hidden;
        }
        .partner-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        .partner-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .partner-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            font-weight: 700;
            font-size: 0.65rem;
            border-radius: 20px;
            padding: 4px 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .partner-date {
            color: #64748b;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-partner {
            border-radius: 12px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .btn-partner-primary {
            background: var(--primary-blue);
            color: white;
            border: none;
        }

        .btn-partner-primary:hover {
            background: #0b5ed7;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .btn-partner-outline {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            background: transparent;
        }

        .btn-partner-outline:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
        }

        .empty-state {
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            font-size: 3rem;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .page-header p {
            opacity: 0.9;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-mitra sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="brand-logo" href="/mitra/dashboard">
                KUMPARAN<span class="text-primary">.</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-2">
                        <a class="nav-link" href="{{ route('mitra.dashboard') }}">
                            <i class="bi bi-house me-1"></i> Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item me-2">
                        <a class="nav-link active" href="{{ route('mitra.eksplorasi') }}">
                            <i class="bi bi-people me-1"></i> Partner Saya
                        </a>
                    </li>

                    <li class="nav-item dropdown me-2">
                        <a class="nav-link dropdown-toggle" href="#" id="eventDrop" data-bs-toggle="dropdown">
                            <i class="bi bi-calendar-event me-1"></i> Event Saya
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li>
                                <a class="dropdown-item" href="{{ route('mitra.events.create') }}">
                                    <i class="bi bi-plus-circle me-2"></i>Buat Event Baru
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('mitra.events.index') }}">
                                    <i class="bi bi-card-list me-2"></i>Daftar Event
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" id="userDrop" data-bs-toggle="dropdown">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-weight: 700; font-size: 0.8rem;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="fw-bold d-none d-md-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="page-header text-center">
            <h2><i class="bi bi-handshake me-2"></i>Partner Bisnis Saya</h2>
            <p>Daftar UMKM yang telah menyetujui kolaborasi dengan Anda</p>
        </div>

        <div class="row g-4">
            @forelse($umkmsJoined as $umkm)
            <div class="col-md-6 col-lg-4">
                <div class="partner-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-4">
                            <div class="partner-icon me-3">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2 text-dark">{{ $umkm->nama_usaha ?? $umkm->nama_umkm ?? 'Nama Usaha' }}</h5>
                                <span class="partner-badge">
                                    <i class="bi bi-check-circle me-1"></i>Partner Aktif
                                </span>
                            </div>
                        </div>

                        <div class="partner-date mb-4">
                            <i class="bi bi-calendar-check"></i>
                            <span>Terjalin sejak: {{ \Carbon\Carbon::parse($umkm->pivot->created_at)->format('d M Y') }}</span>
                        </div>

                        @if($umkm->kategori)
                        <div class="mb-3">
                            <span class="badge bg-info text-dark">
                                <i class="bi bi-tag me-1"></i>{{ ucfirst($umkm->kategori) }}
                            </span>
                        </div>
                        @endif

                        <div class="d-grid gap-2">
                            <a href="{{ route('mitra.umkm.show', $umkm->id) }}" class="btn btn-partner btn-partner-outline">
                                <i class="bi bi-eye me-1"></i> Lihat Detail
                            </a>
                            @if($umkm->no_whatsapp)
                            <a href="https://wa.me/{{ $umkm->no_whatsapp }}" target="_blank" class="btn btn-partner btn-partner-primary">
                                <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state text-center">
                    <div class="empty-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-3">Belum Ada Partner</h4>
                    <p class="text-muted mb-4">Anda belum memiliki kerjasama yang disetujui oleh UMKM. Mulai ajukan kolaborasi dengan UMKM terverifikasi!</p>
                    <a href="{{ route('mitra.dashboard') }}" class="btn btn-partner-primary btn-lg px-5">
                        <i class="bi bi-search me-2"></i> Cari UMKM Sekarang
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

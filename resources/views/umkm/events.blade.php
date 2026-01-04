<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Tersedia - Kumparan</title>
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
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #2d3748; 
        }

        .navbar-umkm {
            background: #ffffff; 
            padding: 0.8rem 2rem; 
            border-bottom: 3px solid var(--primary-blue); 
            z-index: 1060;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .brand-logo { 
            font-size: 1.25rem; 
            font-weight: 800; 
            letter-spacing: 1px; 
            color: var(--dark-navy); 
            text-decoration: none; 
        }
        .navbar-umkm .nav-link { 
            color: #4a5568 !important; 
            font-weight: 600; 
            transition: 0.2s; 
            font-size: 0.9rem;
        }
        .navbar-umkm .nav-link:hover, .navbar-umkm .nav-link.active { 
            color: var(--primary-blue) !important; 
        }

        /* Event Card Styling */
        .event-card { 
            border: none; 
            border-radius: 20px; 
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            transition: all 0.3s ease; 
            border: 1px solid rgba(0,0,0,0.03);
            overflow: hidden;
        }
        .event-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .event-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0d6efd 0%, #4f9bff 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .event-badge {
            font-weight: 700;
            font-size: 0.65rem;
            border-radius: 20px;
            padding: 4px 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .event-info {
            color: #64748b;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
        }

        .event-info a {
            color: var(--primary-blue);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .event-info a:hover {
            color: #0b5ed7;
            text-decoration: underline;
        }

        .btn-event {
            border-radius: 12px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .btn-event-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #4f9bff 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .btn-event-primary:hover {
            background: linear-gradient(135deg, #0b5ed7 0%, #3b82f6 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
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
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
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

        .progress-custom {
            height: 8px;
            border-radius: 10px;
            background: #edf2f7;
            overflow: hidden;
        }

        .location-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .location-link:hover {
            color: #0b5ed7;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-umkm sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="brand-logo" href="{{ route('umkm.dashboard') }}">
                KUMPARAN<span class="text-primary">.</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-2">
                        <a class="nav-link" href="{{ route('umkm.dashboard') }}">
                            <i class="bi bi-house me-1"></i> Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item me-2">
                        <a class="nav-link active" href="{{ route('umkm.events') }}">
                            <i class="bi bi-calendar-event me-1"></i> Event Tersedia
                        </a>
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
            <h2><i class="bi bi-calendar-event me-2"></i>Event Tersedia</h2>
            <p>Ikuti event kolaborasi yang dipublikasikan oleh mitra</p>
        </div>

        <a href="{{ route('umkm.dashboard') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="row g-4">
            @forelse($events as $event)
            <div class="col-md-6 col-lg-4">
                <div class="event-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-4">
                            <div class="event-icon me-3">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2 text-dark">{{ $event->nama_event }}</h5>
                                @if($event->sudah_daftar)
                                <span class="event-badge bg-success text-white">
                                    <i class="bi bi-check-circle me-1"></i>Terdaftar
                                </span>
                                @else
                                <span class="event-badge bg-info text-white">
                                    <i class="bi bi-clock me-1"></i>Tersedia
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="event-info">
                                <i class="bi bi-calendar3"></i>
                                <span>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</span>
                            </div>
                            <div class="event-info">
                                <i class="bi bi-geo-alt"></i>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->lokasi_id) }}" 
                                   target="_blank" class="location-link">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>{{ $event->lokasi_id }}
                                </a>
                            </div>
                            <div class="event-info">
                                <i class="bi bi-people"></i>
                                <span>{{ $event->jumlah_pendaftar }} / {{ $event->kuota }} peserta</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="progress-custom">
                                @php
                                    $persentase = ($event->jumlah_pendaftar / $event->kuota) * 100;
                                @endphp
                                <div class="progress-bar {{ $persentase >= 80 ? 'bg-danger' : ($persentase >= 50 ? 'bg-warning' : 'bg-success') }}" 
                                     style="width: {{ $persentase }}%; height: 100%;"></div>
                            </div>
                            <small class="text-muted">Sisa kuota: <strong>{{ $event->sisa_kuota }}</strong> slot</small>
                        </div>

                        @if($event->mitra)
                        <div class="mb-3">
                            <small class="text-muted">Oleh: <strong>{{ $event->mitra->name }}</strong></small>
                        </div>
                        @endif

                        <div class="d-grid">
                            @if($event->sudah_daftar)
                            <button class="btn btn-event btn-success" disabled>
                                <i class="bi bi-check-circle me-1"></i> Sudah Terdaftar
                            </button>
                            @elseif($event->tersedia)
                            <form action="{{ route('umkm.daftar.event', $event->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-event btn-event-primary w-100">
                                    <i class="bi bi-plus-circle me-1"></i> Daftar Event
                                </button>
                            </form>
                            @else
                            <button class="btn btn-event btn-secondary" disabled>
                                <i class="bi bi-x-circle me-1"></i> Kuota Penuh
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 20px;">
                    <div class="card-body">
                        <div class="mb-4">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 5rem; opacity: 0.3;"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-3">Belum Ada Event</h4>
                        <p class="text-muted mb-4">Saat ini belum ada event yang tersedia. Cek kembali nanti!</p>
                        <a href="{{ route('umkm.dashboard') }}" class="btn btn-primary px-4">
                            <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

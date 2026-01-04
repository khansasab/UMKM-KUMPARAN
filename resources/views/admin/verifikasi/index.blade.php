<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi UMKM - Admin KUMPARAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e40af;
            --accent-blue: #3b82f6;
            --light-blue: #eff6ff;
            --soft-blue: #dbeafe;
            --success-green: #10b981;
            --danger-red: #ef4444;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .navbar-admin {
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

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .verification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .verification-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .table-custom {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-custom thead {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            color: white;
        }

        .table-custom thead th {
            padding: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border: none;
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background-color: var(--light-blue);
            transform: scale(1.01);
        }

        .table-custom tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e5e7eb;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
        }

        .status-aktif {
            background: linear-gradient(135deg, var(--success-green) 0%, #059669 100%);
            color: white;
        }

        .status-ditolak {
            background: linear-gradient(135deg, var(--danger-red) 0%, #dc2626 100%);
            color: white;
        }

        .btn-verify {
            background: linear-gradient(135deg, var(--success-green) 0%, #059669 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-verify:hover {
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

        .alert-success-custom {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 2px solid var(--success-green);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            color: #065f46;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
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
            color: var(--accent-blue);
            font-size: 3rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-admin sticky-top">
        <div class="container-fluid">
            <a class="brand-logo" href="{{ route('admin.dashboard') }}">
                KUMPARAN<span class="text-primary">.</span> Admin
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-house me-1"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="page-header text-center">
            <h2><i class="bi bi-shield-check me-2"></i>Verifikasi UMKM</h2>
            <p class="mb-0">Kelola dan verifikasi pendaftaran UMKM yang menunggu persetujuan</p>
        </div>

        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="verification-card">
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert-success-custom m-4">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if($daftarUmkm->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Nama Usaha</th>
                                <th class="text-center">Pemilik</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftarUmkm as $umkm)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $umkm->nama_usaha }}</div>
                                    @if($umkm->kategori)
                                    <small class="text-muted">
                                        <i class="bi bi-tag me-1"></i>{{ ucfirst($umkm->kategori) }}
                                    </small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $umkm->pengguna->name ?? 'N/A' }}
                                </td>
                                <td class="text-center">
                                    <span class="status-badge {{ $umkm->status == 'aktif' ? 'status-aktif' : ($umkm->status == 'ditolak' ? 'status-ditolak' : 'status-pending') }}">
                                        {{ strtoupper($umkm->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($umkm->status !== 'aktif')
                                    <form action="{{ route('admin.verifikasi.update', $umkm->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="aktif">
                                        <button type="submit" class="btn-verify">
                                            <i class="bi bi-check-circle me-1"></i> Verifikasi
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted fw-bold">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>Sudah Diverifikasi
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top bg-light">
                    {{ $daftarUmkm->links() }}
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-3">Tidak Ada UMKM yang Perlu Diverifikasi</h5>
                    <p class="text-muted">Semua UMKM sudah terverifikasi atau belum ada pendaftaran baru.</p>
                    <a href="{{ route('admin.dashboard') }}" class="btn-back mt-3">
                        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
